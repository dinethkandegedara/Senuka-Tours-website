<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TourSeeder extends Seeder
{
    /**
     * Development sample seeder: seeds tour categories, Sri Lanka destinations,
     * and 12 realistic published tours with itineraries, galleries, inclusions,
     * exclusions, highlights, and FAQs. Idempotent (safe to run multiple times).
     */
    public function run(): void
    {
        $author = User::where('status', 'active')->orderBy('id')->first();
        if (!$author) {
            $author = User::firstOrCreate(
                ['email' => 'editorial@senukatours.local'],
                [
                    'name' => 'Senuka Tours Editorial',
                    'password' => Hash::make(Str::random(40)),
                    'role' => 'super_admin',
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
        }

        $categories = [
            ['name' => 'Cultural Tours', 'slug' => 'cultural-tours', 'description' => 'UNESCO heritage kingdoms, sacred temples, and authentic Sri Lankan traditions.'],
            ['name' => 'Adventure Tours', 'slug' => 'adventure-tours', 'description' => 'Mountain trekking, ridge hikes, waterfalls, and active highland expeditions.'],
            ['name' => 'Wildlife Safaris', 'slug' => 'wildlife-safaris', 'description' => 'Ethical 4x4 national park safaris for leopards, elephants, and endemic wildlife.'],
            ['name' => 'Beach Holidays', 'slug' => 'beach-holidays', 'description' => 'Golden southern bays, east coast coral reefs, and tropical coastal escapes.'],
            ['name' => 'Nature Tours', 'slug' => 'nature-tours', 'description' => 'Primary rainforests, scenic tea valleys, and biodiversity reserves.'],
            ['name' => 'City Tours', 'slug' => 'city-tours', 'description' => 'Curated urban walks, culinary experiences, and colonial heritage districts.'],
            ['name' => 'Multi-Day Tours', 'slug' => 'multi-day-tours', 'description' => 'Comprehensive island-wide Sri Lanka circuits combining culture, hills, and coast.'],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $model = TourCategory::updateOrCreate(['slug' => $cat['slug']], array_merge($cat, ['status' => 'active']));
            $catMap[$cat['slug']] = $model->id;
        }

        $destinations = [
            ['name' => 'Kandy', 'slug' => 'kandy', 'description' => 'Sri Lanka\'s sacred hill capital and UNESCO heritage city.', 'image' => 'assets/img/tour/01.jpg'],
            ['name' => 'Ella', 'slug' => 'ella', 'description' => 'Misty tea highlands famous for Ella Rock, Nine Arch Bridge, and panoramic hikes.', 'image' => 'assets/img/tour/02.jpg'],
            ['name' => 'Yala', 'slug' => 'yala', 'description' => 'Premier southeastern wildlife park renowned for wild Sri Lankan leopards.', 'image' => 'assets/img/tour/03.jpg'],
            ['name' => 'Mirissa & Galle', 'slug' => 'mirissa-galle', 'description' => 'Golden southern beaches paired with 17th-century Galle Dutch Fort.', 'image' => 'assets/img/tour/04.jpg'],
            ['name' => 'Nuwara Eliya', 'slug' => 'nuwara-eliya', 'description' => 'Cool mountain tea country, waterfalls, and colonial bungalows.', 'image' => 'assets/img/tour/05.jpg'],
            ['name' => 'Knuckles Range', 'slug' => 'knuckles-range', 'description' => 'UNESCO cloud-forest wilderness and dramatic trekking peaks.', 'image' => 'assets/img/tour/06.jpg'],
            ['name' => 'Sigiriya & Dambulla', 'slug' => 'sigiriya-dambulla', 'description' => 'Ancient Lion Rock sky fortress and painted royal cave shrines.', 'image' => 'assets/img/tour/07.jpg'],
            ['name' => 'Trincomalee', 'slug' => 'trincomalee', 'description' => 'Sun-drenched east coast beaches and Pigeon Island coral sanctuary.', 'image' => 'assets/img/tour/08.jpg'],
            ['name' => 'Sinharaja', 'slug' => 'sinharaja', 'description' => 'UNESCO biosphere lowland rainforest teeming with endemic birds.', 'image' => 'assets/img/tour/09.jpg'],
            ['name' => 'Colombo', 'slug' => 'colombo', 'description' => 'Vibrant coastal capital blending heritage architecture, temples, and street food.', 'image' => 'assets/img/tour/11.jpg'],
        ];

        $destMap = [];
        foreach ($destinations as $dest) {
            $model = Destination::updateOrCreate(['slug' => $dest['slug']], array_merge($dest, ['status' => 'active']));
            $destMap[$dest['slug']] = $model->id;
        }

        $activities = [
            ['name' => 'Wildlife Safaris', 'slug' => 'wildlife-safaris', 'description' => 'Ethical 4x4 jeep game drives to spot wild Sri Lankan leopards, elephants, and sloth bears.', 'image' => 'assets/img/tour/03.jpg'],
            ['name' => 'Scenic Train Rides', 'slug' => 'scenic-train-rides', 'description' => 'Iconic hill-country rail journeys crossing Nine Arch Bridge and emerald tea estates.', 'image' => 'assets/img/tour/02.jpg'],
            ['name' => 'Mountain Trekking', 'slug' => 'mountain-trekking', 'description' => 'Guided ridge hikes across Ella Rock, Little Adam\'s Peak, and the Knuckles cloud forests.', 'image' => 'assets/img/tour/06.jpg'],
            ['name' => 'Cultural & Temple Visits', 'slug' => 'cultural-temple-visits', 'description' => 'Explore UNESCO heritage fortresses, sacred Buddhist temples, and ancient royal capitals.', 'image' => 'assets/img/tour/01.jpg'],
            ['name' => 'Beach & Snorkeling', 'slug' => 'beach-snorkeling', 'description' => 'Sun-drenched golden bays, surfing lessons, and Pigeon Island coral reef snorkeling.', 'image' => 'assets/img/tour/04.jpg'],
            ['name' => 'Tea Plantation Tours', 'slug' => 'tea-plantation-tours', 'description' => 'Walk lush highland estates, tour working Ceylon tea factories, and enjoy fresh tastings.', 'image' => 'assets/img/tour/05.jpg'],
            ['name' => 'Rainforest Birdwatching', 'slug' => 'rainforest-birdwatching', 'description' => 'Guided naturalist walks through Sinharaja biosphere trails to spot endemic Sri Lankan birds.', 'image' => 'assets/img/tour/09.jpg'],
            ['name' => 'Cooking & Street Food', 'slug' => 'cooking-street-food', 'description' => 'Spice market walks, hands-on clay-pot curry classes, and Colombo sunset street snacks.', 'image' => 'assets/img/tour/10.jpg'],
        ];

        $actMap = [];
        foreach ($activities as $act) {
            $model = Activity::updateOrCreate(['slug' => $act['slug']], array_merge($act, ['status' => 'active']));
            $actMap[$act['slug']] = $model->id;
        }

        $toursData = [
            [
                'title' => 'Sri Lanka Cultural Heritage Tour',
                'slug' => 'sri-lanka-cultural-heritage-tour',
                'category' => 'cultural-tours',
                'destination' => 'kandy',
                'days' => 5, 'nights' => 4,
                'regular_price' => 185000, 'discounted_price' => 159000, 'price_label' => 'per_person',
                'difficulty' => 'easy', 'min_group' => 2, 'max_group' => 12, 'featured' => true,
                'image' => 'assets/img/tour/01.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb.jpg', 'assets/img/tour/details-2/slider/thumb-2.jpg', 'assets/img/tour/13.jpg'],
                'excerpt' => 'Journey through Sri Lanka\'s ancient royal capitals, UNESCO cave temples, and the sacred hill city of Kandy with a licensed heritage guide.',
                'description' => '<p>Immerse yourself in over two thousand years of island civilization across Sri Lanka\'s famed <strong>Cultural Triangle</strong> and royal Kandy. Travel comfortably in a private air-conditioned vehicle with curated boutique stays.</p><h3>Why Travelers Love This Route</h3><p>Balanced pacing lets you explore monumental stupas and rock fortresses during cool early mornings while enjoying spice gardens, traditional Kandyan dance, and lakeside sunsets each afternoon.</p>',
                'accommodation' => '4-Star Boutique Hotels', 'transportation' => 'Private A/C Vehicle', 'languages' => 'English',
                'highlights' => ['Sacred Temple of the Tooth Relic evening ceremony', 'Climb Sigiriya Lion Rock at sunrise', 'Explore Dambulla Royal Cave Temple murals', 'Peradeniya Royal Botanic Gardens walk'],
                'inclusions' => ['4 nights boutique hotel accommodation with breakfast', 'Private air-conditioned transport with English-speaking chauffeur-guide', 'Kandyan cultural dance performance tickets', 'Bottled drinking water during transfers'],
                'exclusions' => ['International flights and Sri Lanka ETA visa', 'Monument entrance tickets (optional add-on)', 'Lunches, dinners, and personal expenses'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival & Transfer to Sigiriya', 'desc' => 'Meet your chauffeur-guide at Colombo Airport and journey into the Cultural Triangle with a stop at Pinnawala.'],
                    ['day' => 2, 'title' => 'Sigiriya Lion Rock & Polonnaruwa', 'desc' => 'Climb the iconic 5th-century rock fortress at dawn followed by a guided cycling or vehicle tour of Polonnaruwa.'],
                    ['day' => 3, 'title' => 'Dambulla Caves to Royal Kandy', 'desc' => 'Visit Dambulla\'s painted cave shrines and a Matale spice garden before arriving in Kandy for the evening Temple puja.'],
                    ['day' => 4, 'title' => 'Kandy Heritage & Peradeniya Gardens', 'desc' => 'Explore Peradeniya Botanical Gardens, Kandy Lake, local artisan workshops, and a classical Kandyan dance show.'],
                    ['day' => 5, 'title' => 'Return to Colombo / Airport', 'desc' => 'Enjoy a relaxed highland breakfast before your scenic transfer back to Colombo or Bandaranaike International Airport.'],
                ],
                'faqs' => [
                    ['q' => 'What dress code is required at temples?', 'a' => 'Shoulders and knees should be covered at all sacred sites; light cotton shawls or sarongs work well.'],
                    ['q' => 'Can this tour be customized for families?', 'a' => 'Yes, pacing and hotel room configurations are easily tailored for families with children or seniors.'],
                ],
            ],
            [
                'title' => 'Ella Adventure and Hiking Tour',
                'slug' => 'ella-adventure-and-hiking-tour',
                'category' => 'adventure-tours',
                'destination' => 'ella',
                'days' => 3, 'nights' => 2,
                'regular_price' => 98000, 'discounted_price' => 86000, 'price_label' => 'per_person',
                'difficulty' => 'moderate', 'min_group' => 1, 'max_group' => 8, 'featured' => true,
                'image' => 'assets/img/tour/02.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb-2.jpg', 'assets/img/tour/details-2/slider/thumb-3.jpg'],
                'excerpt' => 'Trek Ella Rock at sunrise, photograph the iconic Nine Arch Bridge, hike Little Adam\'s Peak, and swim beneath hidden hill-country waterfalls.',
                'description' => '<p>Designed for active travelers who want the best of Sri Lanka\'s misty highlands, this <strong>3-day Ella Adventure</strong> pairs invigorating ridge treks with boutique tea-country hospitality.</p>',
                'accommodation' => 'Scenic Mountain Eco-Lodge', 'transportation' => 'Private Vehicle + Local Guide', 'languages' => 'English',
                'highlights' => ['Guided sunrise hike to Ella Rock summit', 'Nine Arch Bridge train crossing viewpoint', 'Little Adam\'s Peak sunset walk', 'Diyaluma or Ravana Falls visit'],
                'inclusions' => ['2 nights mountain-view stay with breakfast', 'Certified local trekking guide in Ella', 'Private transfers & trail refreshments'],
                'exclusions' => ['Train tickets (arranged on request)', 'Personal trekking gear and travel insurance'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrive in Ella & Little Adam\'s Peak', 'desc' => 'Check into your hillside lodge and hike Little Adam\'s Peak for golden-hour views through Ella Gap.'],
                    ['day' => 2, 'title' => 'Ella Rock Trek & Nine Arch Bridge', 'desc' => 'Early morning ascent through tea plantations to Ella Rock, followed by Nine Arch Bridge and a local Ceylon tea tasting.'],
                    ['day' => 3, 'title' => 'Waterfall Excursion & Departure', 'desc' => 'Visit Ravana Falls and secret mountain pools before onward transfer.'],
                ],
                'faqs' => [['q' => 'How strenuous is the Ella Rock hike?', 'a' => 'Moderate fitness is recommended; the round trip takes 3.5 to 4 hours at an unhurried pace.']],
            ],
            [
                'title' => 'Yala Wildlife Safari Tour',
                'slug' => 'yala-wildlife-safari-tour',
                'category' => 'wildlife-safaris',
                'destination' => 'yala',
                'days' => 2, 'nights' => 1,
                'regular_price' => 115000, 'discounted_price' => null, 'price_label' => 'per_couple',
                'difficulty' => 'easy', 'min_group' => 2, 'max_group' => 6, 'featured' => true,
                'image' => 'assets/img/tour/03.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb-3.jpg', 'assets/img/tour/details-2/slider/thumb-4.jpg'],
                'excerpt' => 'Track wild Sri Lankan leopards, elephant herds, sloth bears, and coastal birdlife on private ethical 4x4 game drives in Yala National Park.',
                'description' => '<p>Experience Sri Lanka\'s premier dry-zone wilderness with experienced wildlife trackers who prioritize ethical viewing distances and quieter park trails.</p>',
                'accommodation' => 'Safari Tented Camp / Eco-Resort', 'transportation' => 'Private 4x4 Safari Jeep', 'languages' => 'English',
                'highlights' => ['Private dawn & afternoon 4x4 jeep game drives', 'Expert wildlife naturalist tracker', 'Picnic breakfast inside the national park'],
                'inclusions' => ['1 night safari lodge stay (half board)', 'Private 4x4 safari jeep with experienced tracker', 'Park entry permits and picnic breakfast'],
                'exclusions' => ['Camera fees if applicable', 'Driver/tracker gratuities'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Tissamaharama Arrival & Afternoon Safari', 'desc' => 'Arrive near Yala, check into your safari camp, and embark on a 3-hour golden-hour game drive.'],
                    ['day' => 2, 'title' => 'Dawn Leopard Track & Departure', 'desc' => 'Enter Yala at 6:00 AM for peak leopard and elephant activity before returning for lunch and checkout.'],
                ],
                'faqs' => [['q' => 'When is Yala open?', 'a' => 'Yala Block 1 typically closes for maintenance in September; Blocks 3 & 5 remain open year-round.']],
            ],
            [
                'title' => 'Southern Beach Holiday',
                'slug' => 'southern-beach-holiday',
                'category' => 'beach-holidays',
                'destination' => 'mirissa-galle',
                'days' => 4, 'nights' => 3,
                'regular_price' => 148000, 'discounted_price' => 129000, 'price_label' => 'per_person',
                'difficulty' => 'easy', 'min_group' => 2, 'max_group' => 10, 'featured' => true,
                'image' => 'assets/img/tour/04.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb-4.jpg', 'assets/img/tour/details-2/slider/thumb-5.jpg'],
                'excerpt' => 'Unwind across Mirissa, Weligama, and Hiriketiya beaches with a sunset walk along UNESCO-listed Galle Dutch Fort.',
                'description' => '<p>Soak up golden southern sunshine on palm-fringed bays, try optional surf lessons in Weligama, and enjoy fresh oceanfront seafood dinners.</p>',
                'accommodation' => 'Beachfront Boutique Hotel', 'transportation' => 'Private A/C Transfers', 'languages' => 'English',
                'highlights' => ['Galle Dutch Fort heritage sunset walk', 'Coconut Tree Hill & Mirissa Bay relaxation', 'Turtle hatchery & coastal lagoon boat safari'],
                'inclusions' => ['3 nights beachfront hotel with breakfast', 'Private airport/city return transfers', 'Guided Galle Fort walking tour'],
                'exclusions' => ['Optional whale watching or surf lessons', 'Meals not listed'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Galle Fort & Check-In at Mirissa', 'desc' => 'Explore Galle\'s cobblestone ramparts before checking into your beachfront retreat.'],
                    ['day' => 2, 'title' => 'Mirissa & Weligama Coastal Leisure', 'desc' => 'Relax on Mirissa Bay, visit Coconut Tree Hill, or take an optional morning marine excursion.'],
                    ['day' => 3, 'title' => 'Hiriketiya Cove & Unawatuna', 'desc' => 'Beach-hop along scenic southern coves with free afternoon swim time.'],
                    ['day' => 4, 'title' => 'Departure via Southern Expressway', 'desc' => 'Leisurely seaside breakfast followed by smooth expressway transfer to Colombo.'],
                ],
                'faqs' => [],
            ],
            [
                'title' => 'Kandy and Nuwara Eliya Scenic Tour',
                'slug' => 'kandy-and-nuwara-eliya-scenic-tour',
                'category' => 'nature-tours',
                'destination' => 'nuwara-eliya',
                'days' => 4, 'nights' => 3,
                'regular_price' => 132000, 'discounted_price' => null, 'price_label' => 'per_person',
                'difficulty' => 'easy', 'min_group' => 2, 'max_group' => 12, 'featured' => false,
                'image' => 'assets/img/tour/05.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb.jpg', 'assets/img/tour/14.jpg'],
                'excerpt' => 'Wind past cascading Ramboda Falls, working Ceylon tea factories, Gregory Lake, and misty Horton Plains cloud forests.',
                'description' => '<p>Experience Sri Lanka\'s cool central highlands, pairing Kandy\'s royal heritage with Nuwara Eliya\'s colonial tea-country charm.</p>',
                'accommodation' => 'Heritage Tea Bungalow / 4-Star Hotel', 'transportation' => 'Private A/C Vehicle', 'languages' => 'English',
                'highlights' => ['Working Ceylon tea factory & tasting tour', 'Ramboda Falls & Gregory Lake promenade', 'Horton Plains & World\'s End excursion'],
                'inclusions' => ['3 nights highland hotel stay with breakfast', 'Private chauffeur-guide & vehicle', 'Tea plantation guided tasting'],
                'exclusions' => ['Horton Plains park entrance ticket', 'Personal expenses'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Colombo to Kandy', 'desc' => 'Scenic ascent into Kandy with evening Temple of the Tooth visit.'],
                    ['day' => 2, 'title' => 'Ramboda Falls & Ceylon Tea Estates', 'desc' => 'Stop at a highland tea factory en route to Nuwara Eliya.'],
                    ['day' => 3, 'title' => 'Horton Plains & Gregory Lake', 'desc' => 'Early morning walk to World\'s End escarpment and Baker\'s Falls.'],
                    ['day' => 4, 'title' => 'Return Transfer', 'desc' => 'Morning stroll through Victoria Park before departing for Colombo.'],
                ],
                'faqs' => [],
            ],
            [
                'title' => 'Knuckles Mountain Trekking Tour',
                'slug' => 'knuckles-mountain-trekking-tour',
                'category' => 'adventure-tours',
                'destination' => 'knuckles-range',
                'days' => 2, 'nights' => 1,
                'regular_price' => 78000, 'discounted_price' => 69000, 'price_label' => 'per_person',
                'difficulty' => 'challenging', 'min_group' => 2, 'max_group' => 8, 'featured' => false,
                'image' => 'assets/img/tour/06.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb-5.jpg'],
                'excerpt' => 'Trek off-the-beaten-path cloud forests, terraced remote villages, and Mini World\'s End escarpments in the UNESCO Knuckles Reserve.',
                'description' => '<p>Built for passionate trekkers, this guided wilderness route crosses cardamom forests, highland streams, and panoramic ridges far from crowded tourist hubs.</p>',
                'accommodation' => 'Mountain Eco-Camp / Village Homestay', 'transportation' => '4x4 Transfer + Naturalist Guide', 'languages' => 'English',
                'highlights' => ['Pitawala Pathana (Mini World\'s End) viewpoint', 'Hidden waterfall swims', 'Traditional Sri Lankan village lunch'],
                'inclusions' => ['1 night eco-camp with all meals', 'Certified Knuckles trekking naturalist', 'Conservation permits & leech socks'],
                'exclusions' => ['Personal hiking boots & rain gear'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Kandy to Knuckles & Mini World\'s End', 'desc' => 'Drive through winding mountain passes and hike across cloud-forest ridges to camp.'],
                    ['day' => 2, 'title' => 'Waterfall Trail & Village Lunch', 'desc' => 'Trek down to secluded waterfalls and enjoy an authentic home-cooked rice and curry lunch.'],
                ],
                'faqs' => [],
            ],
            [
                'title' => 'Sigiriya and Dambulla Heritage Tour',
                'slug' => 'sigiriya-and-dambulla-heritage-tour',
                'category' => 'cultural-tours',
                'destination' => 'sigiriya-dambulla',
                'days' => 2, 'nights' => 1,
                'regular_price' => 84000, 'discounted_price' => null, 'price_label' => 'per_person',
                'difficulty' => 'moderate', 'min_group' => 1, 'max_group' => 10, 'featured' => false,
                'image' => 'assets/img/tour/07.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb.jpg'],
                'excerpt' => 'Scale King Kashyapa\'s 5th-century sky palace at Sigiriya, explore Pidurangala views, and step inside Dambulla\'s golden cave shrines.',
                'description' => '<p>A focused 2-day Cultural Triangle getaway highlighting Sri Lanka\'s most iconic UNESCO rock monuments and rural village traditions.</p>',
                'accommodation' => '4-Star Jungle Resort', 'transportation' => 'Private A/C Vehicle', 'languages' => 'English',
                'highlights' => ['Sigiriya Lion Rock water gardens & frescoes', 'Dambulla Royal Cave Temple', 'Optional Minneriya elephant safari'],
                'inclusions' => ['1 night jungle resort with breakfast', 'Private air-conditioned transport & guide'],
                'exclusions' => ['UNESCO monument tickets'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Dambulla Cave Temple & Village Experience', 'desc' => 'Visit Dambulla\'s five rock sanctuaries before a relaxing lakefront sunset near Sigiriya.'],
                    ['day' => 2, 'title' => 'Sunrise at Sigiriya & Departure', 'desc' => 'Beat the midday heat on a guided climb of Lion Rock before returning to Colombo or Kandy.'],
                ],
                'faqs' => [],
            ],
            [
                'title' => 'Trincomalee Coastal Escape',
                'slug' => 'trincomalee-coastal-escape',
                'category' => 'beach-holidays',
                'destination' => 'trincomalee',
                'days' => 4, 'nights' => 3,
                'regular_price' => 142000, 'discounted_price' => 128000, 'price_label' => 'per_person',
                'difficulty' => 'easy', 'min_group' => 2, 'max_group' => 10, 'featured' => false,
                'image' => 'assets/img/tour/08.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb-4.jpg'],
                'excerpt' => 'Enjoy calm east-coast waters at Nilaveli and Uppuveli, snorkel coral reefs at Pigeon Island, and visit cliffside Koneswaram Kovil.',
                'description' => '<p>Ideal from May to September, Trincomalee offers powdery white beaches, vibrant marine life, and serene Bay of Bengal sunsets.</p>',
                'accommodation' => 'Nilaveli Beach Resort', 'transportation' => 'Private A/C Transfers', 'languages' => 'English',
                'highlights' => ['Pigeon Island Marine National Park snorkeling', 'Fort Frederick & Koneswaram Temple cliffs', 'Nilaveli & Uppuveli beach relaxation'],
                'inclusions' => ['3 nights beach resort with breakfast', 'Private transfers & boat to Pigeon Island'],
                'exclusions' => ['Snorkeling gear rental & marine park ticket'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival in Trincomalee', 'desc' => 'Settle into your oceanfront resort along Nilaveli Beach.'],
                    ['day' => 2, 'title' => 'Pigeon Island Snorkeling', 'desc' => 'Boat excursion to spot sea turtles and coral reefs around Pigeon Island.'],
                    ['day' => 3, 'title' => 'Koneswaram Temple & Uppuveli', 'desc' => 'Morning coastal temple visit followed by a free beach afternoon.'],
                    ['day' => 4, 'title' => 'Departure', 'desc' => 'Enjoy a relaxed breakfast before your private transfer.'],
                ],
                'faqs' => [],
            ],
            [
                'title' => 'Sinharaja Rainforest Exploration',
                'slug' => 'sinharaja-rainforest-exploration',
                'category' => 'nature-tours',
                'destination' => 'sinharaja',
                'days' => 2, 'nights' => 1,
                'regular_price' => 76000, 'discounted_price' => null, 'price_label' => 'per_person',
                'difficulty' => 'moderate', 'min_group' => 2, 'max_group' => 8, 'featured' => false,
                'image' => 'assets/img/tour/09.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb-3.jpg'],
                'excerpt' => 'Walk beneath ancient dipterocarp canopies with an expert ornithologist in Sri Lanka\'s UNESCO Biosphere primary tropical rainforest.',
                'description' => '<p>Discover mixed-species endemic bird flocks, emerald tree frogs, giant ferns, and cool jungle streams on guided eco-walks through Sinharaja Forest Reserve.</p>',
                'accommodation' => 'Rainforest Eco-Lodge', 'transportation' => 'Private Vehicle + 4x4 Shuttle', 'languages' => 'English',
                'highlights' => ['Guided full-day Sinharaja biosphere trail', 'Endemic birdwatching (Sri Lanka blue magpie)', 'Natural forest stream swim'],
                'inclusions' => ['1 night rainforest eco-lodge (half board)', 'Licensed forestry naturalist guide', 'Forest reserve entry permits'],
                'exclusions' => ['Personal binoculars and rain poncho'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrive at Sinharaja Edge & Evening Birding', 'desc' => 'Check into your forest eco-lodge and walk surrounding tea-border trails at dusk.'],
                    ['day' => 2, 'title' => 'Deep Rainforest Guided Trail', 'desc' => 'Spend the morning exploring Sinharaja\'s towering primary canopy before afternoon departure.'],
                ],
                'faqs' => [],
            ],
            [
                'title' => 'Sri Lankan Food and Culture Experience',
                'slug' => 'sri-lankan-food-and-culture-experience',
                'category' => 'city-tours',
                'destination' => 'colombo',
                'days' => 1, 'nights' => 0, 'duration_label' => 'Full Day (8 Hours)',
                'regular_price' => 38000, 'discounted_price' => 32000, 'price_label' => 'per_person',
                'difficulty' => 'easy', 'min_group' => 2, 'max_group' => 8, 'featured' => false,
                'image' => 'assets/img/tour/10.jpg',
                'gallery' => ['assets/img/tour/15.jpg'],
                'excerpt' => 'Explore bustling spice markets, cook authentic clay-pot curries with a local host, and taste Colombo\'s iconic street food at sunset.',
                'description' => '<p>A feast for every sense—pair a morning Pettah market walk and hands-on Sri Lankan cooking workshop with evening kottu roti and isso vade tasting at Galle Face Green.</p>',
                'accommodation' => 'Day Trip (No Overnight)', 'transportation' => 'Private A/C Car + Tuk-Tuk', 'languages' => 'English',
                'highlights' => ['Guided Pettah spice & produce market walk', 'Hands-on clay-pot rice & curry cooking class', 'Galle Face Green sunset street food tasting'],
                'inclusions' => ['All food tastings, cooking ingredients, and lunch', 'Local culinary host & city transfers'],
                'exclusions' => ['Alcoholic beverages', 'Hotel accommodation'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Market Walk, Cooking Class & Sunset Street Food', 'desc' => 'Shop for fresh spices in Pettah, prepare five traditional dishes with a local chef, and sample Colombo street snacks by the ocean.'],
                ],
                'faqs' => [],
            ],
            [
                'title' => 'Colombo City Exploration',
                'slug' => 'colombo-city-exploration',
                'category' => 'city-tours',
                'destination' => 'colombo',
                'days' => 1, 'nights' => 0, 'duration_label' => 'Half / Full Day Trip',
                'regular_price' => 29000, 'discounted_price' => null, 'price_label' => 'starting_from',
                'difficulty' => 'easy', 'min_group' => 1, 'max_group' => 10, 'featured' => false,
                'image' => 'assets/img/tour/11.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb-2.jpg'],
                'excerpt' => 'Discover Gangaramaya Temple, Independence Square, colonial Fort landmarks, Pettah\'s Red Mosque, and vibrant contemporary cafes.',
                'description' => '<p>Ideal for arrival or departure days, this curated Colombo tour reveals the capital\'s layered Buddhist, Dutch, British, and modern architectural heritage.</p>',
                'accommodation' => 'Day Trip', 'transportation' => 'Private A/C Vehicle', 'languages' => 'English',
                'highlights' => ['Gangaramaya Temple & Seema Malaka', 'Jami Ul-Alfar (Red Mosque) & Pettah bazaar', 'Independence Memorial Hall & Cinnamon Gardens'],
                'inclusions' => ['Private A/C vehicle with city guide', 'Hotel pickup/drop-off in Colombo', 'Fresh king coconut refreshment'],
                'exclusions' => ['Museum entrance tickets & meals'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Colombo Heritage & Waterfront Highlights', 'desc' => 'Visit Gangaramaya Temple, Pettah, Dutch Hospital Precinct, Independence Square, and Galle Face promenade.'],
                ],
                'faqs' => [],
            ],
            [
                'title' => 'Complete Sri Lanka Highlights Tour',
                'slug' => 'complete-sri-lanka-highlights-tour',
                'category' => 'multi-day-tours',
                'destination' => 'kandy',
                'days' => 10, 'nights' => 9,
                'regular_price' => 445000, 'discounted_price' => 395000, 'price_label' => 'per_person',
                'difficulty' => 'moderate', 'min_group' => 2, 'max_group' => 12, 'featured' => true,
                'image' => 'assets/img/tour/12.jpg',
                'gallery' => ['assets/img/tour/details-2/slider/thumb.jpg', 'assets/img/tour/details-2/slider/thumb-3.jpg', 'assets/img/tour/details-2/slider/thumb-5.jpg'],
                'excerpt' => 'Our signature 10-day grand Sri Lanka circuit uniting Sigiriya, Kandy, scenic hill-country trains, Ella, Yala safari, and southern beaches.',
                'description' => '<p>Experience every facet of the Pearl of the Indian Ocean in one seamless journey—from ancient UNESCO kingdoms and misty tea hills to wild leopards and palm-lined southern coves.</p>',
                'accommodation' => '4 & 5-Star Handpicked Hotels', 'transportation' => 'Private Chauffeur-Guide + Scenic Train', 'languages' => 'English',
                'highlights' => ['Sigiriya Lion Rock & Dambulla Cave Temple', 'Kandy Temple of the Tooth & scenic train to Ella', 'Private Yala National Park 4x4 leopard safari', 'Galle Dutch Fort & southern beaches'],
                'inclusions' => ['9 nights handpicked hotel accommodation with daily breakfast', 'Private air-conditioned vehicle & licensed chauffeur-guide', 'Reserved scenic hill-country train tickets', 'Yala 4x4 safari jeep'],
                'exclusions' => ['International flights and visa fees', 'Lunches, dinners, and personal expenses'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Airport Arrival & Negombo Coast', 'desc' => 'Warm welcome at Bandaranaike International Airport and transfer to your coastal hotel.'],
                    ['day' => 2, 'title' => 'Cultural Triangle & Sigiriya', 'desc' => 'Travel to Sigiriya and explore ancient water gardens and nearby village life.'],
                    ['day' => 3, 'title' => 'Sigiriya Climb & Dambulla to Kandy', 'desc' => 'Climb Lion Rock at sunrise, tour Dambulla Caves, and arrive in royal Kandy.'],
                    ['day' => 4, 'title' => 'Kandy Heritage & Tea Country', 'desc' => 'Visit Peradeniya Gardens and wind past waterfalls to Nuwara Eliya.'],
                    ['day' => 5, 'title' => 'Scenic Hill-Country Train to Ella', 'desc' => 'Board one of the world\'s most scenic railways through emerald tea estates to Ella.'],
                    ['day' => 6, 'title' => 'Ella Nine Arch Bridge & Little Adam\'s Peak', 'desc' => 'Morning mountain walk and relaxed café time overlooking Ella Gap.'],
                    ['day' => 7, 'title' => 'Yala National Park Wildlife Safari', 'desc' => 'Descend to the southern plains for an afternoon 4x4 leopard and elephant safari.'],
                    ['day' => 8, 'title' => 'Southern Beaches & Mirissa', 'desc' => 'Transfer along the coast to unwind on Mirissa\'s golden shoreline.'],
                    ['day' => 9, 'title' => 'Galle Dutch Fort & Coastal Sunset', 'desc' => 'Explore UNESCO-listed Galle Fort boutiques and historic ocean ramparts.'],
                    ['day' => 10, 'title' => 'Colombo & Airport Departure', 'desc' => 'Smooth expressway transfer to Colombo Airport for your onward flight.'],
                ],
                'faqs' => [
                    ['q' => 'Are scenic train seats guaranteed?', 'a' => 'We reserve hill-country train seats well in advance; booking 6+ weeks ahead ensures optimal seat class.'],
                ],
            ],
        ];

        $multiDestinationsMap = [
            'sri-lanka-cultural-heritage-tour' => ['kandy', 'sigiriya-dambulla', 'colombo'],
            'ella-adventure-and-hiking-tour' => ['ella', 'nuwara-eliya'],
            'yala-wildlife-safari-tour' => ['yala', 'mirissa-galle'],
            'southern-beach-holiday' => ['mirissa-galle', 'colombo'],
            'kandy-and-nuwara-eliya-scenic-tour' => ['nuwara-eliya', 'kandy'],
            'knuckles-mountain-trekking-tour' => ['knuckles-range', 'kandy'],
            'sigiriya-and-dambulla-heritage-tour' => ['sigiriya-dambulla', 'kandy'],
            'trincomalee-coastal-escape' => ['trincomalee', 'sigiriya-dambulla'],
            'sinharaja-rainforest-exploration' => ['sinharaja', 'mirissa-galle'],
            'sri-lankan-food-and-culture-experience' => ['colombo'],
            'colombo-city-exploration' => ['colombo'],
            'complete-sri-lanka-highlights-tour' => ['sigiriya-dambulla', 'kandy', 'nuwara-eliya', 'ella', 'yala', 'mirissa-galle', 'colombo'],
        ];

        $multiActivitiesMap = [
            'sri-lanka-cultural-heritage-tour' => ['cultural-temple-visits', 'cooking-street-food'],
            'ella-adventure-and-hiking-tour' => ['mountain-trekking', 'scenic-train-rides', 'tea-plantation-tours'],
            'yala-wildlife-safari-tour' => ['wildlife-safaris'],
            'southern-beach-holiday' => ['beach-snorkeling', 'cultural-temple-visits'],
            'kandy-and-nuwara-eliya-scenic-tour' => ['tea-plantation-tours', 'scenic-train-rides', 'cultural-temple-visits'],
            'knuckles-mountain-trekking-tour' => ['mountain-trekking', 'rainforest-birdwatching'],
            'sigiriya-and-dambulla-heritage-tour' => ['cultural-temple-visits', 'wildlife-safaris'],
            'trincomalee-coastal-escape' => ['beach-snorkeling', 'cultural-temple-visits'],
            'sinharaja-rainforest-exploration' => ['rainforest-birdwatching', 'mountain-trekking'],
            'sri-lankan-food-and-culture-experience' => ['cooking-street-food', 'cultural-temple-visits'],
            'colombo-city-exploration' => ['cultural-temple-visits', 'cooking-street-food'],
            'complete-sri-lanka-highlights-tour' => ['cultural-temple-visits', 'scenic-train-rides', 'wildlife-safaris', 'beach-snorkeling', 'tea-plantation-tours'],
        ];

        foreach ($toursData as $index => $item) {
            $existing = Tour::withTrashed()->where('slug', $item['slug'])->first();

            $attrs = [
                'category_id' => $catMap[$item['category']],
                'destination_id' => $destMap[$item['destination']] ?? null,
                'author_id' => $existing?->author_id ?? $author->id,
                'title' => $item['title'],
                'excerpt' => $item['excerpt'],
                'description' => $item['description'],
                'featured_image' => $item['image'],
                'duration_days' => $item['days'],
                'duration_nights' => $item['nights'],
                'duration_label' => $item['duration_label'] ?? null,
                'regular_price' => $item['regular_price'],
                'discounted_price' => $item['discounted_price'],
                'currency' => 'LKR',
                'price_label' => $item['price_label'],
                'difficulty' => $item['difficulty'],
                'min_group_size' => $item['min_group'],
                'max_group_size' => $item['max_group'],
                'languages' => $item['languages'],
                'transportation' => $item['transportation'],
                'accommodation' => $item['accommodation'],
                'status' => 'published',
                'is_featured' => $item['featured'],
                'seo_title' => "{$item['title']} | Senuka Tours Sri Lanka",
                'meta_description' => Str::limit($item['excerpt'], 160, ''),
                'published_at' => $existing?->published_at ?? now()->subDays(25 - $index),
            ];

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update($attrs);
                $tour = $existing;
            } else {
                $tour = Tour::create(array_merge(['slug' => $item['slug']], $attrs));
            }

            // Sync multi-destinations pivot idempotently
            $destSlugs = $multiDestinationsMap[$item['slug']] ?? [$item['destination']];
            $syncDestIds = array_values(array_filter(array_map(fn ($s) => $destMap[$s] ?? null, $destSlugs)));
            $tour->destinations()->sync($syncDestIds);

            // Sync multi-activities pivot idempotently
            $actSlugs = $multiActivitiesMap[$item['slug']] ?? [];
            $syncActIds = array_values(array_filter(array_map(fn ($s) => $actMap[$s] ?? null, $actSlugs)));
            $tour->activities()->sync($syncActIds);

            // Sync relational child tables idempotently
            $tour->images()->delete();
            foreach ($item['gallery'] as $gIdx => $gPath) {
                $tour->images()->create([
                    'image_path' => $gPath,
                    'alt_text' => $tour->title,
                    'sort_order' => $gIdx + 1,
                ]);
            }

            $tour->itinerary()->delete();
            foreach ($item['itinerary'] as $iIdx => $day) {
                $tour->itinerary()->create([
                    'day_number' => $day['day'],
                    'title' => $day['title'],
                    'description' => $day['desc'],
                    'sort_order' => $iIdx + 1,
                ]);
            }

            $tour->inclusions()->delete();
            foreach ($item['inclusions'] as $idx => $txt) {
                $tour->inclusions()->create(['title' => $txt, 'sort_order' => $idx + 1]);
            }

            $tour->exclusions()->delete();
            foreach ($item['exclusions'] as $idx => $txt) {
                $tour->exclusions()->create(['title' => $txt, 'sort_order' => $idx + 1]);
            }

            $tour->highlights()->delete();
            foreach ($item['highlights'] as $idx => $txt) {
                $tour->highlights()->create(['title' => $txt, 'sort_order' => $idx + 1]);
            }

            $tour->faqs()->delete();
            foreach ($item['faqs'] as $idx => $faq) {
                $tour->faqs()->create(['question' => $faq['q'], 'answer' => $faq['a'], 'sort_order' => $idx + 1]);
            }
        }
    }
}
