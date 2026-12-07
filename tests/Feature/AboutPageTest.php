<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_renders_all_eight_sections_with_verified_company_details_and_no_demo_content(): void
    {
        foreach (['/about', '/about.html'] as $url) {
            $response = $this->get($url);

            $response->assertStatus(200)
                // All 8 required headings
                ->assertSee('Discover Sri Lanka. Experience It Your Way.')
                ->assertSee('Travel with Comfort, Explore with Confidence.')
                ->assertSee('A Journey Inspired by the Beauty of Sri Lanka')
                ->assertSee('Travel Designed Around You')
                ->assertSee('Making Every Journey Easier')
                ->assertSee('The Difference Is in the Journey')
                ->assertSee('From the Mountains to the Coast')
                ->assertSee('Your Journey Matters to Us')
                ->assertSee('Ready to Discover Sri Lanka?')
                // Services & Destinations
                ->assertSee('Private Tourist Transportation')
                ->assertSee('Airport Transfers')
                ->assertSee('Customized Tour Packages')
                ->assertSee('Personalized Itinerary Planning')
                ->assertSee('Multi-Day Tours')
                ->assertSee('Ella')
                ->assertSee('Yala')
                ->assertSee('Southern Coast')
                ->assertSee('Kandy and Nuwara Eliya')
                // Verified official contact & social links
                ->assertSee('Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522')
                ->assertSee('tel:+94718075933', false)
                ->assertSee('https://wa.me/94718075933', false)
                ->assertSee('https://www.facebook.com/share/1FrLdnYYtP/', false)
                ->assertSee('https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i', false)
                ->assertSee('https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx', false)
                // No template demo content or unprovided email
                ->assertDontSee('Lorem Ipsum', false)
                ->assertDontSee('Osaka')
                ->assertDontSee('45K+')
                ->assertDontSee('235+')
                ->assertDontSee('Award Winning')
                ->assertDontSee('William Scott')
                ->assertSee('mailto:info@senukatours.lk', false)
                ->assertSee('Plan a Trip')
                ->assertDontSee('Themepure')
                ->assertDontSee('Established 2025')
                ->assertDontSee('Founded in 2025')
                ->assertDontSee('2025');
        }
    }
}
