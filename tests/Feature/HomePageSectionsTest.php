<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HomePageSectionsTest extends TestCase
{
    use RefreshDatabase;

    private function createAuthor(): User
    {
        return User::create([
            'name' => 'Home Test Admin',
            'email' => 'hometest@senukatours.com',
            'password' => Hash::make('AdminPassword123!'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);
    }

    public function test_home_page_displays_top_8_destinations_by_tour_count_top_8_offers_by_discount_and_4_shortest_tours(): void
    {
        $author = $this->createAuthor();
        $cat = TourCategory::create(['name' => 'General', 'slug' => 'general', 'status' => 'active']);

        // Create 10 destinations
        $dests = [];
        for ($i = 1; $i <= 10; $i++) {
            $dests[$i] = Destination::create([
                'name' => sprintf('Location %02d', $i),
                'slug' => "location-{$i}",
                'status' => 'active',
            ]);
        }

        // Create 10 published tours with varying offers and durations
        for ($i = 1; $i <= 10; $i++) {
            $hasOffer = $i <= 9; // 9 tours have offers, 10th has no offer
            $regular = 100000;
            // Make tour #9 have highest discount (45%), tour #1 have lowest discount (5%)
            $discounted = $hasOffer ? ($regular * (100 - ($i * 5)) / 100) : null;

            $tour = Tour::create([
                'category_id' => $cat->id,
                'destination_id' => $dests[$i]->id,
                'author_id' => $author->id,
                'title' => "Tour Package {$i}",
                'slug' => "tour-package-{$i}",
                'excerpt' => "Excerpt {$i}",
                'description' => "<p>Description {$i}</p>",
                'duration_days' => $i, // 1 day .. 10 days
                'duration_nights' => max(0, $i - 1),
                'regular_price' => $regular,
                'discounted_price' => $discounted,
                'currency' => 'LKR',
                'price_label' => 'per_person',
                'status' => 'published',
                'published_at' => now()->subDay(),
            ]);

            // Attach destination #10 to ALL 10 tours so it has the MOST tours (10),
            // and destination #9 to 5 tours so it's 2nd!
            $attach = [$dests[$i]->id, $dests[10]->id];
            if ($i <= 5) {
                $attach[] = $dests[9]->id;
            }
            $tour->destinations()->sync(array_unique($attach));
        }

        $response = $this->get(route('home'));
        $response->assertStatus(200);

        // 1. Top 8 destinations sorted by most tours first
        $topDestinations = $response->viewData('topDestinations');
        $this->assertCount(8, $topDestinations);
        $this->assertSame('location-10', $topDestinations[0]->slug);
        $this->assertSame('location-9', $topDestinations[1]->slug);

        // 2. Offer tours: max 8, only discounted, highest offer % first (tour #9 = 45% off, down to tour #2 = 10% off)
        $offerTours = $response->viewData('offerTours');
        $this->assertCount(8, $offerTours);
        $this->assertSame('tour-package-9', $offerTours[0]->slug);
        $this->assertSame('tour-package-8', $offerTours[1]->slug);
        $this->assertSame('tour-package-2', $offerTours[7]->slug);

        // 3. Short tours: max 4, shortest duration_days first (1, 2, 3, 4 days)
        $shortTours = $response->viewData('shortTours');
        $this->assertCount(4, $shortTours);
        $this->assertSame([1, 2, 3, 4], $shortTours->pluck('duration_days')->all());

        // 4. destination.html serves destinations page and city-details.html redirects 301
        $this->get('/destination.html')
            ->assertStatus(200)
            ->assertSee('Location 01');

        $this->get('/city-details.html')
            ->assertRedirect(route('destinations.html'))
            ->assertStatus(301);
    }
}
