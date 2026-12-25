<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Article;
use App\Models\GalleryProject;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SitemapController extends Controller
{
    /**
     * Build the raw XML sitemap string.
     * Pure PHP string concatenation — zero Blade rendering, zero leading whitespace.
     */
    public static function buildXml(): string
    {
        $base = rtrim(config('app.url', 'https://ptborneoibanjayaperkasa.com'), '/');
        try {
            $dbUrl = Setting::get('app_url');
            if (!empty($dbUrl)) {
                $base = rtrim($dbUrl, '/');
            }
        } catch (\Throwable $e) {
            // Use config app.url as fallback
        }

        // ── Static pages with dynamic file modification date ────────────────
        $viewsPath = resource_path('views');
        $fileModDate = function (string $relPath) use ($viewsPath) {
            $full = $viewsPath . '/' . ltrim($relPath, '/');
            return file_exists($full) ? date('Y-m-d', filemtime($full)) : date('Y-m-d');
        };

        // Format: [$loc, $lastmod, $changefreq, $priority]
        $entries = [
            [$base,               $fileModDate('home/index.blade.php'),     'daily',   '1.0'],
            [$base . '/product',  $fileModDate('services/index.blade.php'), 'daily',   '0.9'],
            [$base . '/service',  $fileModDate('services/index.blade.php'), 'daily',   '0.9'],
            [$base . '/articles', $fileModDate('articles/index.blade.php'), 'daily',   '0.8'],
            [$base . '/contact',  $fileModDate('contact/index.blade.php'),  'monthly', '0.7'],
        ];

        // ── Dynamic pages from DB ────────────────────────────────────────────
        $today = date('Y-m-d');

        // 1. Categories (Produk -> /k/{slug}, Jasa -> /jasa/{slug})
        try {
            $jasaParentId = ServiceCategory::where('slug', 'jasa')->value('id');
            foreach (ServiceCategory::all(['id', 'parent_id', 'slug', 'updated_at']) as $c) {
                if (!empty($c->slug) && !in_array($c->slug, ['produk', 'jasa'], true)) {
                    $prefix = ($jasaParentId && (int) $c->parent_id === (int) $jasaParentId) || str_starts_with($c->slug, 'jasa-')
                        ? '/jasa/'
                        : '/k/';
                    $entries[] = [
                        $base . $prefix . $c->slug,
                        optional($c->updated_at)->toDateString() ?? $today,
                        'weekly',
                        '0.8',
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Sitemap categories fetch error: ' . $e->getMessage());
        }

        // 2. Products & Services (/product/{slug} or /service/{slug})
        try {
            foreach (Service::active()->with('category.parent')->ordered()->get(['id', 'service_category_id', 'slug', 'updated_at']) as $s) {
                if (!empty($s->slug)) {
                    $prefix = $s->isJasa() ? '/service/' : '/product/';
                    $entries[] = [
                        $base . $prefix . $s->slug,
                        optional($s->updated_at)->toDateString() ?? $today,
                        'weekly',
                        '0.8',
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Sitemap products fetch error: ' . $e->getMessage());
        }

        // 3. Articles (Published)
        try {
            foreach (Article::published()->latest()->get(['slug', 'updated_at', 'published_at']) as $a) {
                if (!empty($a->slug)) {
                    $lastmod = optional($a->updated_at ?? $a->published_at)->toDateString() ?? $today;
                    $entries[] = [
                        $base . '/articles/' . $a->slug,
                        $lastmod,
                        'monthly',
                        '0.7',
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Sitemap articles fetch error: ' . $e->getMessage());
        }

        // ── Build XML string ─────────────────────────────────────────────────
        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($entries as [$loc, $lastmod, $changefreq, $priority]) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . htmlspecialchars($lastmod, ENT_XML1, 'UTF-8') . "</lastmod>\n";
            $xml .= '    <changefreq>' . $changefreq . "</changefreq>\n";
            $xml .= '    <priority>' . $priority . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }

    /**
     * Serve dynamic XML sitemap with correct Content-Type header.
     */
    public function xml()
    {
        if (ob_get_level()) {
            ob_end_clean();
        }

        $xml = Cache::remember('sitemap_xml_content', 300, function () {
            return self::buildXml();
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=300, must-revalidate');
    }
}
