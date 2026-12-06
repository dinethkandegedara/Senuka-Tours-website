<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\Tour;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $tourMap = Tour::pluck('id', 'slug')->all();

        $items = [
            [
                'customer_name' => 'Sarah & Oliver Mitchell',
                'customer_location' => 'London, United Kingdom',
                'tour_slug' => 'complete-sri-lanka-highlights-tour',
                'rating' => 5,
                'source' => 'TripAdvisor',
                'is_featured' => true,
                'sort_order' => 1,
                'review' => 'Senuka Tours planned our 10-day Sri Lanka honeymoon flawlessly. From climbing Sigiriya at sunrise and riding the blue train into Ella to spotting two wild leopards in Yala, our chauffeur-guide made every single day effortless and unforgettable.',
            ],
            [
                'customer_name' => 'Lukas Weber',
                'customer_location' => 'Munich, Germany',
                'tour_slug' => 'ella-adventure-and-hiking-tour',
                'rating' => 5,
                'source' => 'Google Reviews',
                'is_featured' => true,
                'sort_order' => 2,
                'review' => 'Hiking Ella Rock at dawn with a local guide who knew every tea-estate shortcut was the highlight of our trip. Transparent pricing, spotless vehicle, and wonderful boutique mountain stays.',
            ],
            [
                'customer_name' => 'Priya & Arjun Nair',
                'customer_location' => 'Singapore',
                'tour_slug' => 'sri-lanka-cultural-heritage-tour',
                'rating' => 5,
                'source' => 'Google Reviews',
                'is_featured' => true,
                'sort_order' => 3,
                'review' => 'We traveled with our parents and two young kids, and Senuka Tours adjusted the entire Cultural Triangle pacing around our family. The evening ceremony at the Temple of the Tooth in Kandy was magical.',
            ],
            [
                'customer_name' => 'Claire Beaumont',
                'customer_location' => 'Lyon, France',
                'tour_slug' => 'yala-wildlife-safari-tour',
                'rating' => 5,
                'source' => 'TripAdvisor',
                'is_featured' => true,
                'sort_order' => 4,
                'review' => 'Our Yala naturalist knew how to avoid crowded jeep tracks and gave us quiet, respectful encounters with wild elephants, painted storks, and a leopard resting on a granite rock at sunrise.',
            ],
            [
                'customer_name' => 'Daniel & Hannah Brooks',
                'customer_location' => 'Melbourne, Australia',
                'tour_slug' => 'southern-beach-holiday',
                'rating' => 5,
                'source' => 'Verified Traveler',
                'is_featured' => false,
                'sort_order' => 5,
                'review' => 'Mirissa, Hiriketiya, and sunset walks along Galle Dutch Fort were pure bliss. WhatsApp support from the Colombo team was instant whenever we wanted restaurant tips or an extra surf lesson.',
            ],
            [
                'customer_name' => 'Elena Rossi',
                'customer_location' => 'Milan, Italy',
                'tour_slug' => 'sri-lankan-food-and-culture-experience',
                'rating' => 5,
                'source' => 'Google Reviews',
                'is_featured' => false,
                'sort_order' => 6,
                'review' => 'Walking through Pettah spice market and cooking five clay-pot curries with a local family in Colombo gave me a deep love for Sri Lankan food. Highly recommend Senuka Tours for authentic local experiences!',
            ],
        ];

        foreach ($items as $item) {
            Testimonial::updateOrCreate(
                ['customer_name' => $item['customer_name']],
                [
                    'tour_id' => $tourMap[$item['tour_slug']] ?? null,
                    'customer_location' => $item['customer_location'],
                    'rating' => $item['rating'],
                    'review' => $item['review'],
                    'source' => $item['source'],
                    'is_featured' => $item['is_featured'],
                    'status' => 'published',
                    'sort_order' => $item['sort_order'],
                ]
            );
        }
    }
}
