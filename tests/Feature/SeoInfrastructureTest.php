<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeoInfrastructureTest extends TestCase
{
    use RefreshDatabase;

    private function createSuperAdmin(): User
    {
        return User::create([
            'name' => 'Super Admin',
            'email' => uniqid('super_') . '@senukatours.com',
            'password' => Hash::make('AdminPassword123!'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);
    }

    public function test_sitemap_is_valid_xml_includes_published_content_and_excludes_private_or_unpublished(): void
    {
        $author = $this->createSuperAdmin();
        $tourCat = TourCategory::create(['name' => 'Wildlife', 'slug' => 'wildlife', 'status' => 'active']);
        $dest = Destination::create(['name' => 'Ella', 'slug' => 'ella', 'status' => 'active']);
        $blogCat = BlogCategory::create(['name' => 'Guides', 'slug' => 'guides', 'status' => 'active']);

        // Published tour & draft tour & future-scheduled tour
        Tour::create([
            'title' => 'Published Ella Adventure',
            'slug' => 'published-ella-adventure',
            'excerpt' => 'Scenic adventure in Ella.',
            'description' => '<p>Full tour details.</p>',
            'category_id' => $tourCat->id,
            'destination_id' => $dest->id,
            'author_id' => $author->id,
            'regular_price' => 350,
            'duration_days' => 2,
            'duration_nights' => 1,
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        Tour::create([
            'title' => 'Secret Draft Tour',
            'slug' => 'secret-draft-tour',
            'excerpt' => 'Draft.',
            'description' => '<p>Draft.</p>',
            'category_id' => $tourCat->id,
            'destination_id' => $dest->id,
            'author_id' => $author->id,
            'regular_price' => 500,
            'duration_days' => 3,
            'duration_nights' => 2,
            'status' => 'draft',
        ]);

        // Published blog post & future scheduled blog post
        BlogPost::create([
            'title' => 'Published Sri Lanka Guide',
            'slug' => 'published-sri-lanka-guide',
            'excerpt' => 'Travel tips.',
            'content' => '<p>Travel guide content.</p>',
            'category_id' => $blogCat->id,
            'author_id' => $author->id,
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);

        BlogPost::create([
            'title' => 'Future Scheduled Post',
            'slug' => 'future-scheduled-post',
            'excerpt' => 'Future.',
            'content' => '<p>Future.</p>',
            'category_id' => $blogCat->id,
            'author_id' => $author->id,
            'status' => 'published',
            'published_at' => now()->addDays(5),
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'Sitemap must be valid XML');

        $body = $response->getContent();
        $this->assertStringContainsString('/about</loc>', $body);
        $this->assertStringContainsString('/contact</loc>', $body);
        $this->assertStringContainsString('/tours</loc>', $body);
        $this->assertStringContainsString('/destinations</loc>', $body);
        $this->assertStringContainsString('/blog</loc>', $body);
        $this->assertStringContainsString('/faq</loc>', $body);
        $this->assertStringContainsString('/privacy-policy</loc>', $body);
        $this->assertStringContainsString('/tours/published-ella-adventure</loc>', $body);
        $this->assertStringContainsString('/destinations/ella</loc>', $body);
        $this->assertStringContainsString('/blog/published-sri-lanka-guide</loc>', $body);

        // Excluded private & unpublished items
        $this->assertStringNotContainsString('secret-draft-tour', $body);
        $this->assertStringNotContainsString('future-scheduled-post', $body);
        $this->assertStringNotContainsString('control-center', $body);
    }

    public function test_robots_txt_allows_public_blocks_admin_and_declares_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('User-agent: *')
            ->assertSee('Allow: /')
            ->assertSee('Disallow: /control-center')
            ->assertSee('Sitemap:')
            ->assertSee('/sitemap.xml')
            ->assertDontSee('Disallow: /assets');
    }

    public function test_public_pages_have_unique_meta_canonicals_json_ld_and_no_accidental_noindex(): void
    {
        $pages = [
            '/' => 'Senuka Tours | Private Tours & Travel in Sri Lanka',
            '/about' => 'About Senuka Tours | Your Sri Lanka Travel Partner',
            '/tours' => 'Sri Lanka Tour Packages | Senuka Tours',
            '/destinations' => 'Explore Sri Lanka Destinations | Senuka Tours',
            '/blog' => 'Sri Lanka Travel Guide & Tips | Senuka Tours',
            '/contact' => 'Contact Senuka Tours | Plan Your Sri Lanka Trip',
            '/faq' => 'Frequently Asked Questions | Senuka Tours',
            '/privacy-policy' => 'Privacy Policy | Senuka Tours',
        ];

        $seenTitles = [];
        foreach ($pages as $path => $expectedTitle) {
            $res = $this->get($path);
            $res->assertStatus(200)
                ->assertSee('<title>' . e($expectedTitle) . '</title>', false)
                ->assertSee('<link rel="canonical"', false)
                ->assertSee('meta name="robots" content="index, follow"', false)
                ->assertSee('property="og:title"', false)
                ->assertSee('name="twitter:card"', false)
                ->assertSee('application/ld+json', false);

            // Validate every JSON-LD script block parses cleanly
            preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $res->getContent(), $matches);
            $this->assertNotEmpty($matches[1], "Expected JSON-LD on {$path}");
            foreach ($matches[1] as $jsonBlock) {
                $decoded = json_decode($jsonBlock, true);
                $this->assertIsArray($decoded, "Invalid JSON-LD on {$path}");
                $this->assertArrayHasKey('@context', $decoded);
                $this->assertArrayHasKey('@type', $decoded);
            }

            $this->assertNotContains($expectedTitle, $seenTitles);
            $seenTitles[] = $expectedTitle;
        }
    }

    public function test_ga4_loads_once_when_configured_and_never_on_admin_pages(): void
    {
        $superAdmin = $this->createSuperAdmin();

        // Disabled by default when GA4_MEASUREMENT_ID is empty
        config(['seo.ga4_measurement_id' => '']);
        $this->get('/')->assertDontSee('googletagmanager.com/gtag/js', false);

        // Loaded exactly once on public page when configured
        config(['seo.ga4_measurement_id' => 'G-TEST123456']);
        $homeHtml = $this->get('/')->assertStatus(200)->getContent();
        $this->assertSame(1, substr_count($homeHtml, 'googletagmanager.com/gtag/js?id=G-TEST123456'));

        // Never loaded on admin pages, and admin pages enforce noindex + X-Robots-Tag
        $loginRes = $this->get(route('admin.login'));
        $loginRes->assertStatus(200)
            ->assertSee('meta name="robots" content="noindex, nofollow"', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertDontSee('googletagmanager.com/gtag/js', false);

        $dashRes = $this->actingAs($superAdmin)->get(route('admin.dashboard'));
        $dashRes->assertStatus(200)
            ->assertSee('meta name="robots" content="noindex, nofollow"', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertDontSee('googletagmanager.com/gtag/js', false);
    }

    public function test_custom_404_and_super_admin_static_seo_editing(): void
    {
        $this->get('/this-page-does-not-exist-senuka')
            ->assertStatus(404)
            ->assertSee('noindex, follow', false);

        $superAdmin = $this->createSuperAdmin();
        $this->actingAs($superAdmin)
            ->put(route('admin.settings.seo.update'), [
                'seo' => [
                    'about' => [
                        'title' => 'Custom About Title | Senuka Tours',
                        'description' => 'Custom About meta description for Sri Lanka travel.',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.settings.seo'));

        $this->get('/about')
            ->assertStatus(200)
            ->assertSee('<title>Custom About Title | Senuka Tours</title>', false)
            ->assertSee('Custom About meta description for Sri Lanka travel.');
    }
}
