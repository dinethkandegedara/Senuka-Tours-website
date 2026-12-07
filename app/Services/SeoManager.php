<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\SiteSetting;
use App\Models\Tour;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoManager
{
    public static function baseUrl(): string
    {
        $configured = trim((string) config('seo.canonical_url', config('app.url', 'http://localhost')));

        return rtrim($configured ?: 'http://localhost', '/');
    }

    public static function absoluteUrl(string $path = '/'): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $normalized = '/' . ltrim($path, '/');

        return $normalized === '/' ? self::baseUrl() . '/' : self::baseUrl() . rtrim($normalized, '/');
    }

    public static function canonicalForCurrentRequest(?string $explicitCanonical = null): string
    {
        if ($explicitCanonical) {
            return self::normalizeCanonical($explicitCanonical);
        }

        $path = '/' . ltrim((string) request()->path(), '/');

        // Map legacy .html alias paths to their primary canonical path
        $aliasMap = [
            '/index.html' => '/',
            '/about.html' => '/about',
            '/contact.html' => '/contact',
            '/faq.html' => '/faq',
            '/privacy-policy.html' => '/privacy-policy',
            '/destination.html' => '/destinations',
            '/activities.html' => '/activities',
        ];

        $canonicalPath = $aliasMap[$path] ?? $path;
        $url = self::absoluteUrl($canonicalPath);

        // Preserve valid pagination (?page=N where N > 1) on archive pages, strip non-canonical filter/search params
        $page = (int) request()->query('page', 1);
        if ($page > 1) {
            $url .= '?page=' . $page;
        }

        return $url;
    }

    public static function normalizeCanonical(string $url): string
    {
        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            return self::absoluteUrl($url);
        }

        $parsed = parse_url($url);
        $path = $parsed['path'] ?? '/';
        $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';

        return self::absoluteUrl($path) . $query;
    }

    public static function pageMeta(string $pageKey, array $overrides = []): array
    {
        $defaults = config("seo.pages.{$pageKey}", [
            'title' => 'Senuka Tours | Private Tours & Travel in Sri Lanka',
            'description' => 'Discover Sri Lanka with Senuka Tours.',
            'og_image' => config('seo.business.default_og_image'),
        ]);

        $title = $defaults['title'];
        $description = $defaults['description'];

        if (Schema::hasTable('site_settings')) {
            $savedTitle = SiteSetting::getValue("seo_{$pageKey}_title");
            $savedDescription = SiteSetting::getValue("seo_{$pageKey}_description");
            if (filled($savedTitle)) {
                $title = $savedTitle;
            }
            if (filled($savedDescription)) {
                $description = $savedDescription;
            }
        }

        $finalTitle = $overrides['title'] ?? $title;
        $finalDescription = $overrides['description'] ?? $description;
        $ogImagePath = $overrides['og_image'] ?? ($defaults['og_image'] ?? config('seo.business.default_og_image'));
        $ogImage = str_starts_with($ogImagePath, 'http://') || str_starts_with($ogImagePath, 'https://')
            ? $ogImagePath
            : asset($ogImagePath);

        $isNoIndex = (bool) ($overrides['noindex'] ?? false);
        $robots = $overrides['robots'] ?? ($isNoIndex ? 'noindex, nofollow' : 'index, follow');

        return [
            'title' => $finalTitle,
            'description' => Str::limit(trim(strip_tags((string) $finalDescription)), 165, ''),
            'keywords' => $overrides['keywords'] ?? null,
            'canonical' => $isNoIndex ? null : self::canonicalForCurrentRequest($overrides['canonical'] ?? null),
            'robots' => $robots,
            'og_type' => $overrides['og_type'] ?? 'website',
            'og_title' => $overrides['og_title'] ?? $finalTitle,
            'og_description' => Str::limit(trim(strip_tags((string) ($overrides['og_description'] ?? $finalDescription))), 200, ''),
            'og_image' => $ogImage,
            'twitter_card' => $overrides['twitter_card'] ?? 'summary_large_image',
            'schemas' => $overrides['schemas'] ?? [],
            'ga_event' => $overrides['ga_event'] ?? null,
        ];
    }

    public static function organizationSchema(): array
    {
        $biz = config('seo.business');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => self::baseUrl() . '/#organization',
            'name' => $biz['name'],
            'url' => self::baseUrl() . '/',
            'logo' => self::absoluteUrl($biz['logo']),
            'email' => $biz['email'],
            'telephone' => $biz['telephone'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $biz['address']['streetAddress'],
                'addressLocality' => $biz['address']['addressLocality'],
                'postalCode' => $biz['address']['postalCode'],
                'addressCountry' => $biz['address']['addressCountry'],
            ],
            'sameAs' => $biz['same_as'],
        ];
    }

    public static function travelAgencySchema(): array
    {
        $biz = config('seo.business');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            '@id' => self::baseUrl() . '/#travelagency',
            'name' => $biz['name'],
            'url' => self::baseUrl() . '/',
            'image' => self::absoluteUrl($biz['default_og_image']),
            'logo' => self::absoluteUrl($biz['logo']),
            'telephone' => $biz['telephone'],
            'email' => $biz['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $biz['address']['streetAddress'],
                'addressLocality' => $biz['address']['addressLocality'],
                'postalCode' => $biz['address']['postalCode'],
                'addressCountry' => $biz['address']['addressCountry'],
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Sri Lanka',
            ],
            'sameAs' => $biz['same_as'],
        ];
    }

    public static function webSiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => self::baseUrl() . '/#website',
            'name' => config('seo.business.name'),
            'url' => self::baseUrl() . '/',
            'publisher' => [
                '@id' => self::baseUrl() . '/#organization',
            ],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => self::baseUrl() . '/tours?search={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * @param array<int, array{name: string, url?: string}> $items
     */
    public static function breadcrumbSchema(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $index => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
            ];
            if (!empty($item['url'])) {
                $entry['item'] = self::normalizeCanonical($item['url']);
            }
            $list[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    public static function touristTripSchema(Tour $tour): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => $tour->title,
            'description' => Str::limit(trim(strip_tags((string) ($tour->meta_description ?: $tour->excerpt ?: $tour->description))), 300),
            'url' => self::absoluteUrl('/tours/' . $tour->slug),
            'image' => $tour->featured_image_url,
            'provider' => [
                '@type' => 'TravelAgency',
                'name' => config('seo.business.name'),
                'url' => self::baseUrl() . '/',
            ],
        ];

        $effectivePrice = $tour->discounted_price && $tour->discounted_price < $tour->regular_price
            ? $tour->discounted_price
            : $tour->regular_price;

        if ($effectivePrice && $effectivePrice > 0) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'price' => (string) number_format((float) $effectivePrice, 2, '.', ''),
                'priceCurrency' => 'USD',
                'url' => self::absoluteUrl('/tours/' . $tour->slug),
                'availability' => 'https://schema.org/InStock',
            ];
        }

        return $schema;
    }

    public static function blogPostingSchema(BlogPost $post): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => Str::limit(trim(strip_tags((string) ($post->meta_description ?: $post->excerpt))), 260),
            'image' => $post->featured_image_url,
            'url' => self::absoluteUrl('/blog/' . $post->slug),
            'datePublished' => ($post->published_at ?? $post->created_at)?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => config('seo.business.name'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('seo.business.name'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => self::absoluteUrl(config('seo.business.logo')),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => self::absoluteUrl('/blog/' . $post->slug),
            ],
        ];
    }

    /**
     * @param array<int, array{question: string, answer: string}> $faqs
     */
    public static function faqPageSchema(array $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ], $faqs),
        ];
    }
}
