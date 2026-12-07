<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\Tour;
use App\Services\SeoManager;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [
            ['loc' => SeoManager::absoluteUrl('/'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => SeoManager::absoluteUrl('/about'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => SeoManager::absoluteUrl('/contact'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => SeoManager::absoluteUrl('/tours'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => SeoManager::absoluteUrl('/destinations'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => SeoManager::absoluteUrl('/activities'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => SeoManager::absoluteUrl('/gallery'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => SeoManager::absoluteUrl('/blog'), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => SeoManager::absoluteUrl('/faq'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => SeoManager::absoluteUrl('/privacy-policy'), 'changefreq' => 'yearly', 'priority' => '0.3'],
        ];

        // Published Tours only (excludes drafts, future scheduled, and soft-deleted)
        Tour::published()
            ->orderByDesc('updated_at')
            ->get(['slug', 'updated_at', 'published_at'])
            ->each(function (Tour $tour) use (&$urls) {
                $lastmod = $tour->updated_at ?? $tour->published_at;
                $urls[] = [
                    'loc' => SeoManager::absoluteUrl('/tours/' . $tour->slug),
                    'lastmod' => $lastmod?->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.9',
                ];
            });

        // Active Destinations only
        Destination::active()
            ->orderBy('name')
            ->get(['slug', 'updated_at'])
            ->each(function (Destination $destination) use (&$urls) {
                $urls[] = [
                    'loc' => SeoManager::absoluteUrl('/destinations/' . $destination->slug),
                    'lastmod' => $destination->updated_at?->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            });

        // Published Blog Posts only (excludes drafts, future scheduled, and soft-deleted)
        BlogPost::published()
            ->orderByDesc('updated_at')
            ->get(['slug', 'updated_at', 'published_at'])
            ->each(function (BlogPost $post) use (&$urls) {
                $lastmod = $post->updated_at ?? $post->published_at;
                $urls[] = [
                    'loc' => SeoManager::absoluteUrl('/blog/' . $post->slug),
                    'lastmod' => $lastmod?->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            });

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lines[] = '  <url>';
            $lines[] = "    <loc>{$loc}</loc>";
            if (!empty($item['lastmod'])) {
                $lastmod = htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $lines[] = "    <lastmod>{$lastmod}</lastmod>";
            }
            $lines[] = "    <changefreq>{$item['changefreq']}</changefreq>";
            $lines[] = "    <priority>{$item['priority']}</priority>";
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $sitemapUrl = SeoManager::absoluteUrl('/sitemap.xml');

        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /control-center',
            'Disallow: /control-center/',
            'Disallow: /control-center-login',
            'Disallow: /control-center-logout',
            '',
            "Sitemap: {$sitemapUrl}",
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
