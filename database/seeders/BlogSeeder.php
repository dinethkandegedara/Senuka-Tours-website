<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Seed the 6 blog categories and 12 realistic Sri Lanka travel articles (2 per category).
     * Safe to run multiple times without creating duplicates.
     */
    public function run(): void
    {
        // Use an existing active administrator as author, or create a non-login editorial fallback for test environments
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

        $categoriesData = [
            [
                'name' => 'Art and culture',
                'slug' => 'art-and-culture',
                'description' => 'Explore Sri Lanka\'s UNESCO heritage kingdoms, sacred Buddhist temples, Kandyan dance traditions, and living craftsmanship.',
                'image' => 'assets/img/blog/five/thumb.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Adventure',
                'slug' => 'adventure',
                'description' => 'Conquer misty hill-country peaks, dramatic ridge trails, waterfall treks, and outdoor expeditions across the island.',
                'image' => 'assets/img/blog/five/thumb-2.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Nature',
                'slug' => 'nature',
                'description' => 'Encounter wild leopards, Asian elephants, endemic birds, and ancient tropical rainforests in Sri Lanka\'s national parks.',
                'image' => 'assets/img/blog/five/thumb-3.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Beach Trips',
                'slug' => 'beach-trips',
                'description' => 'Unwind on palm-fringed southern bays, coral reefs, whale-watching harbors, and tranquil eastern coastlines.',
                'image' => 'assets/img/blog/five/thumb-4.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Food & Travel',
                'slug' => 'food-travel',
                'description' => 'Savor aromatic Ceylon spices, traditional rice and curry feasts, coastal seafood, and bustling Colombo street food.',
                'image' => 'assets/img/blog/four/thumb.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Travel Tips',
                'slug' => 'travel-tips',
                'description' => 'Practical planning advice, seasonal weather insights, scenic train booking tips, and cultural etiquette for smooth Sri Lanka travel.',
                'image' => 'assets/img/blog/four/thumb-2.jpg',
                'status' => 'active',
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $catData) {
            $category = BlogCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
            $categoryMap[$catData['slug']] = $category->id;
        }

        $tagsData = [
            ['name' => 'Sri Lanka', 'slug' => 'sri-lanka', 'description' => 'Island-wide guides and highlights across Sri Lanka.'],
            ['name' => 'UNESCO Heritage', 'slug' => 'unesco-heritage', 'description' => 'Ancient kingdoms, temples, and UNESCO World Heritage sites.'],
            ['name' => 'Cultural Triangle', 'slug' => 'cultural-triangle', 'description' => 'Kandy, Dambulla, Anuradhapura, Polonnaruwa, and Sigiriya.'],
            ['name' => 'Hill Country', 'slug' => 'hill-country', 'description' => 'Misty tea estates, scenic train journeys, and mountain towns.'],
            ['name' => 'Hiking', 'slug' => 'hiking', 'description' => 'Trails, mountain summits, and trekking advice.'],
            ['name' => 'Wildlife Safari', 'slug' => 'wildlife-safari', 'description' => 'National parks, leopards, elephants, and ethical safaris.'],
            ['name' => 'Rainforest', 'slug' => 'rainforest', 'description' => 'Tropical biodiversity, birdwatching, and eco-trails.'],
            ['name' => 'South Coast', 'slug' => 'south-coast', 'description' => 'Mirissa, Hiriketiya, Weligama, Unawatuna, and Galle.'],
            ['name' => 'East Coast', 'slug' => 'east-coast', 'description' => 'Trincomalee, Nilaveli, Uppuveli, and Pigeon Island.'],
            ['name' => 'Local Cuisine', 'slug' => 'local-cuisine', 'description' => 'Traditional rice and curry, spices, and culinary experiences.'],
            ['name' => 'Street Food', 'slug' => 'street-food', 'description' => 'Kottu roti, short eats, and evening market snacks.'],
            ['name' => 'Travel Planning', 'slug' => 'travel-planning', 'description' => 'Weather seasons, visas, trains, and first-timer essentials.'],
        ];

        $tagMap = [];
        foreach ($tagsData as $tData) {
            $tag = BlogTag::updateOrCreate(
                ['slug' => $tData['slug']],
                array_merge($tData, ['status' => 'active'])
            );
            $tagMap[$tData['slug']] = $tag->id;
        }

        $postTagSlugs = [
            'exploring-the-cultural-heritage-of-kandy' => ['sri-lanka', 'unesco-heritage', 'cultural-triangle', 'hill-country'],
            'discovering-sri-lankas-ancient-temples-and-traditions' => ['sri-lanka', 'unesco-heritage', 'cultural-triangle'],
            'hiking-ella-rock-a-complete-travel-guide' => ['sri-lanka', 'hill-country', 'hiking'],
            'adventure-awaits-in-the-knuckles-mountain-range' => ['sri-lanka', 'unesco-heritage', 'hill-country', 'hiking'],
            'exploring-the-wildlife-of-yala-national-park' => ['sri-lanka', 'wildlife-safari', 'south-coast'],
            'discovering-the-beauty-of-sinharaja-rainforest' => ['sri-lanka', 'unesco-heritage', 'rainforest'],
            'the-best-southern-beaches-to-visit-in-sri-lanka' => ['sri-lanka', 'south-coast', 'travel-planning'],
            'discovering-the-tropical-beauty-of-trincomalee' => ['sri-lanka', 'east-coast', 'travel-planning'],
            'a-journey-through-authentic-sri-lankan-cuisine' => ['sri-lanka', 'local-cuisine'],
            'the-ultimate-guide-to-sri-lankan-street-food' => ['sri-lanka', 'local-cuisine', 'street-food'],
            'essential-travel-tips-for-first-time-visitors-to-sri-lanka' => ['sri-lanka', 'travel-planning', 'hill-country'],
            'the-best-time-to-visit-sri-lanka-a-complete-guide' => ['sri-lanka', 'travel-planning', 'south-coast', 'east-coast'],
        ];

        $postsData = [
            // Category 1: Art and culture (2 posts)
            [
                'category_slug' => 'art-and-culture',
                'title' => 'Exploring the Cultural Heritage of Kandy',
                'slug' => 'exploring-the-cultural-heritage-of-kandy',
                'excerpt' => 'Discover Sri Lanka\'s sacred hill capital—from the revered Temple of the Sacred Tooth Relic and serene Kandy Lake to vibrant Kandyan drumming and royal botanical gardens.',
                'featured_image' => 'assets/img/blog/three/thumb.jpg',
                'seo_title' => 'Exploring the Cultural Heritage of Kandy | Sri Lanka Guide',
                'meta_description' => 'Plan your visit to Kandy, Sri Lanka\'s cultural heartland. Explore Sri Dalada Maligawa, Kandy Lake, Peradeniya Botanical Gardens, and traditional dance.',
                'meta_keywords' => 'Kandy, Sri Dalada Maligawa, Cultural Triangle, Kandyan Dance, Sri Lanka Heritage',
                'is_featured' => true,
                'days_ago' => 24,
                'content' => <<<'HTML'
<h2>The Sacred Heart of Sri Lanka's Hill Country</h2>
<p>Nestled amid lush emerald hills at 500 meters above sea level, <strong>Kandy</strong> served as the last royal capital of the Sinhalese kings before colonial rule. Recognized as a UNESCO World Heritage Site, the city preserves centuries of living Buddhist devotion, royal architecture, woodcarving guilds, and classical performing arts.</p>

<h3>Sri Dalada Maligawa: Temple of the Sacred Tooth Relic</h3>
<p>At the northern shore of Kandy Lake stands the golden-roofed <em>Sri Dalada Maligawa</em>, housing Sri Lanka's most venerated Buddhist relic. Visiting during the morning or evening <strong>Thevava</strong> ceremonial drumming offers an unforgettable sensory experience as devotees offer lotus blossoms amid the scent of temple incense.</p>
<ul>
    <li><strong>Dress Code:</strong> Modest attire covering shoulders and knees is required; white clothing is traditional and respectful.</li>
    <li><strong>Best Time to Visit:</strong> Arrive around 5:30 PM to witness the evening puja ceremony and illuminated courtyard.</li>
    <li><strong>Esala Perahera:</strong> Held in July or August, this ten-day grand procession fills Kandy's streets with traditional dancers, whip-crackers, and torchbearers.</li>
</ul>

<blockquote>
    <p>Walking beside Kandy Lake as temple drums echo across the mist-draped hills connects travelers directly to five hundred years of unbroken island heritage.</p>
</blockquote>

<h3>Strolling Kandy Lake and Royal Peradeniya Gardens</h3>
<p>Built in 1807 by King Sri Vikrama Rajasinha, Kandy Lake invites unhurried late-afternoon walks beneath frangipani and rain trees. Just fifteen minutes west of the city center, the <strong>Royal Botanic Gardens at Peradeniya</strong> span 147 acres along a bend of the Mahaweli River, showcasing giant Javan fig trees, spice collections, and an extraordinary orchid house.</p>

<h3>Experiencing Traditional Kandyan Dance</h3>
<p>Reserve an evening for a cultural performance featuring <em>Ves</em> ceremonial dancers in intricate silver headdresses, acrobatic plate spinners, and traditional drum ensembles. Pairing Kandy with a scenic morning train departure toward Nuwara Eliya and Ella creates one of Asia's most rewarding cultural itineraries.</p>
HTML,
            ],
            [
                'category_slug' => 'art-and-culture',
                'title' => 'Discovering Sri Lanka\'s Ancient Temples and Traditions',
                'slug' => 'discovering-sri-lankas-ancient-temples-and-traditions',
                'excerpt' => 'Step inside two millennia of sacred artistry across Anuradhapura, Polonnaruwa, and the painted cave shrines of Dambulla in Sri Lanka\'s Cultural Triangle.',
                'featured_image' => 'assets/img/blog/three/thumb-2.jpg',
                'seo_title' => 'Sri Lanka\'s Ancient Temples & Traditions | Cultural Triangle Guide',
                'meta_description' => 'Explore Dambulla Cave Temple, Anuradhapura stupas, and Polonnaruwa stone carvings with essential temple etiquette tips for travelers in Sri Lanka.',
                'meta_keywords' => 'Dambulla Cave Temple, Anuradhapura, Polonnaruwa, Sri Lanka Temples, Cultural Triangle',
                'is_featured' => false,
                'days_ago' => 22,
                'content' => <<<'HTML'
<h2>Journeying Through Two Thousand Years of Sacred Architecture</h2>
<p>Few destinations pack as much archaeological wonder into a compact region as Sri Lanka's <strong>Cultural Triangle</strong>. Connecting Anuradhapura, Polonnaruwa, Sigiriya, and Dambulla, these ancient capitals reveal monumental brick stupas,hydraulic reservoirs, moonstone carvings, and cave frescoes that remain active places of worship today.</p>

<h3>The Golden Cave Shrines of Dambulla</h3>
<p>Rising high above the surrounding plains, the <strong>Dambulla Royal Cave Temple</strong> comprises five sanctuaries carved beneath a dramatic overhanging rock face. Inside, more than 150 Buddha statues and 2,100 square meters of intricate ceiling murals chronicle Sri Lankan religious art from the first century BCE through the Kandyan era.</p>

<h3>Anuradhapura and the Jaya Sri Maha Bodhi</h3>
<p>Founded in the fourth century BCE, Anuradhapura's monastic complexes—including <em>Ruwanwelisaya</em> and <em>Jetavanaramaya</em>—once ranked among the tallest structures of the ancient world. Nearby grows the sacred <strong>Jaya Sri Maha Bodhi</strong>, documented as the oldest historically authenticated human-planted tree in the world.</p>

<h3>Respectful Temple Etiquette for Visitors</h3>
<ul>
    <li>Remove shoes and hats before stepping onto sacred temple courtyards; pack a pair of thick socks for sun-warmed stone walkways.</li>
    <li>Never pose with your back turned directly toward a Buddha statue when taking photographs.</li>
    <li>Ask permission before photographing monks or worshippers in prayer.</li>
    <li>Visit outdoor archaeological parks between 6:30 AM and 10:00 AM for soft golden light and cooler temperatures.</li>
</ul>
HTML,
            ],

            // Category 2: Adventure (2 posts)
            [
                'category_slug' => 'adventure',
                'title' => 'Hiking Ella Rock: A Complete Travel Guide',
                'slug' => 'hiking-ella-rock-a-complete-travel-guide',
                'excerpt' => 'Everything you need to know before trekking Ella Rock—trailhead directions, tea plantation paths, sunrise timing, packing essentials, and panoramic summit views.',
                'featured_image' => 'assets/img/blog/three/thumb-3.jpg',
                'seo_title' => 'Hiking Ella Rock: Complete Sri Lanka Trekking Guide',
                'meta_description' => 'Plan your Ella Rock hike safely with route tips, best start times, fitness advice, and packing checklists for Sri Lanka\'s hill country.',
                'meta_keywords' => 'Ella Rock, Ella Sri Lanka, Hiking Sri Lanka, Hill Country Trek, Little Adams Peak',
                'is_featured' => true,
                'days_ago' => 20,
                'content' => <<<'HTML'
<h2>Why Ella Rock Tops Every Hill-Country Bucket List</h2>
<p>Towering above the dramatic Ella Gap at roughly 1,350 meters, <strong>Ella Rock</strong> rewards hikers with sweeping panoramas across Little Adam's Peak, emerald tea estates, and—on clear mornings—all the way toward Sri Lanka's southern plains. Unlike shorter strolls in town, Ella Rock offers a genuine half-day mountain trek.</p>

<h3>Understanding the Trail Stages</h3>
<p>The round-trip hike typically takes <strong>3.5 to 4.5 hours</strong> at a comfortable pace and passes through three distinct landscapes:</p>
<ol>
    <li><strong>Kithalella Approach:</strong> Starting near Kithalella Station avoids crowded road sections and leads past small village gardens and a picturesque footbridge over a mountain stream.</li>
    <li><strong>Tea Estate Ascent:</strong> Winding footpaths climb through waist-high tea bushes and tall mana grass—this middle section has several unmarked forks, so hiring a local guide from Ella is well worth it.</li>
    <li><strong>Eucalyptus Forest Ridge:</strong> The final steep push climbs shaded eucalyptus woods before emerging onto the breezy granite outcrop of Ella Rock.</li>
</ol>

<blockquote>
    <p>Start by 6:00 AM to reach the summit before valley clouds roll up through Ella Gap around mid-morning.</p>
</blockquote>

<h3>What to Pack for the Hike</h3>
<ul>
    <li>At least 1.5 liters of water per hiker plus light energy snacks or fresh king coconut afterward.</li>
    <li>Sturdy trail shoes with reliable grip—morning dew makes exposed roots and rocks slippery.</li>
    <li>Leech socks or insect repellent if trekking shortly after hill-country rain showers.</li>
    <li>Small cash notes for the viewpoint entrance token and fresh tea at the summit stall.</li>
</ul>
HTML,
            ],
            [
                'category_slug' => 'adventure',
                'title' => 'Adventure Awaits in the Knuckles Mountain Range',
                'slug' => 'adventure-awaits-in-the-knuckles-mountain-range',
                'excerpt' => 'Venture off the beaten path into the UNESCO-protected Knuckles Conservation Forest—home to cloud forests, cascading waterfalls, terraced villages, and rugged peaks.',
                'featured_image' => 'assets/img/blog/three/thumb-4.jpg',
                'seo_title' => 'Knuckles Mountain Range Trekking & Adventure Guide | Sri Lanka',
                'meta_description' => 'Explore Sri Lanka\'s wild Knuckles Mountain Range with trail highlights, Mini World\'s End viewpoints, waterfall swims, and eco-trekking tips.',
                'meta_keywords' => 'Knuckles Mountain Range, Sri Lanka Trekking, Cloud Forest, Eco Adventure, Waterfall Hikes',
                'is_featured' => false,
                'days_ago' => 18,
                'content' => <<<'HTML'
<h2>Sri Lanka's Untamed Wilderness Crown</h2>
<p>Named for its resemblance to the knuckles of a clenched fist, the <strong>Knuckles Mountain Range</strong> (<em>Dumbara Kanduvetiya</em>) spans over 230 square kilometers northeast of Kandy. Because steep terrain creates dramatic microclimates within a few kilometers, trekkers walk through terraced paddy valleys, cardamom forests, windswept grasslands, and mystical pygmy cloud forests in a single day.</p>

<h3>Top Trails for Outdoor Enthusiasts</h3>
<ul>
    <li><strong>Mini World's End (Pitawala Pathana):</strong> A scenic grass plateau ending at a sheer 300-meter escarpment overlooking deep river valleys.</li>
    <li><strong>Sera Ella & Duwili Ella Trails:</strong> Multi-hour treks combining jungle trails with refreshing hidden waterfalls where you can walk behind a curtain of cascading water.</li>
    <li><strong>Meemure Village Trek:</strong> Visit one of Sri Lanka's most remote traditional villages surrounded by dramatic pyramid-like peaks such as Lakegala.</li>
</ul>

<h3>Responsible Trekking in a Conservation Forest</h3>
<p>Because the Knuckles range shelters rare endemic amphibians, lizards, and highland flora, entry requires conservation permits and certified local naturalists. Always pack out every wrapper, stay on established footpaths, and plan treks between <strong>February and September</strong> when northeastern monsoon rains subside.</p>
HTML,
            ],

            // Category 3: Nature (2 posts)
            [
                'category_slug' => 'nature',
                'title' => 'Exploring the Wildlife of Yala National Park',
                'slug' => 'exploring-the-wildlife-of-yala-national-park',
                'excerpt' => 'Experience world-renowned leopard sightings, elephant herds, sloth bears, and coastal lagoons on an ethical 4x4 safari in Sri Lanka\'s Yala National Park.',
                'featured_image' => 'assets/img/blog/three/thumb-5.jpg',
                'seo_title' => 'Yala National Park Wildlife Safari Guide | Sri Lanka',
                'meta_description' => 'Plan an unforgettable Yala National Park safari. Learn the best blocks to visit, dawn safari timings, leopard spotting tips, and ethical wildlife practices.',
                'meta_keywords' => 'Yala National Park, Sri Lanka Safari, Sri Lankan Leopard, Wildlife Tour, Tissamaharama',
                'is_featured' => true,
                'days_ago' => 16,
                'content' => <<<'HTML'
<h2>Where Dry-Zone Jungle Meets the Indian Ocean</h2>
<p>Stretching along Sri Lanka's southeastern coast, <strong>Yala National Park</strong> blends thorn scrub, monsoon forest, rocky inselbergs, freshwater waterholes, and brackish lagoons. It is globally celebrated for supporting one of the highest densities of wild <strong>Sri Lankan leopards</strong> (<em>Panthera pardus kotiya</em>) anywhere on Earth.</p>

<h3>Iconic Wildlife Beyond Leopards</h3>
<p>While spotting a leopard draped across a sun-warmed granite boulder is unforgettable, Yala's biodiversity rewards patient observers at every turn:</p>
<ul>
    <li><strong>Sri Lankan Elephants:</strong> Family herds gather around seasonal tanks and grassy glades, especially during late afternoon hours.</li>
    <li><strong>Sloth Bears:</strong> May through July brings fruiting <em>palu</em> (ironwood) trees, offering the best chance to spot shaggy sloth bears foraging.</li>
    <li><strong>Birdlife & Reptiles:</strong> Painted storks, Malabar pied hornbills, crested serpent eagles, and mugger crocodiles thrive around coastal lagoons.</li>
</ul>

<blockquote>
    <p>Choosing quieter sectors like Block 5 or full-day safaris with patient, conservation-minded drivers transforms a quick sighting into an authentic wilderness encounter.</p>
</blockquote>

<h3>Tips for an Ethical and Rewarding Safari</h3>
<p>Depart Tissamaharama or Kataragama before 5:30 AM to enter at park opening when predators are still active. Insist that your driver never crowds animals or blocks tracks, bring binoculars and a telephoto lens, and carry a light scarf to shield against dry-season dust.</p>
HTML,
            ],
            [
                'category_slug' => 'nature',
                'title' => 'Discovering the Beauty of Sinharaja Rainforest',
                'slug' => 'discovering-the-beauty-of-sinharaja-rainforest',
                'excerpt' => 'Walk beneath towering dipterocarp canopies in Sinharaja Forest Reserve—Sri Lanka\'s last viable primary lowland tropical rainforest and a paradise for birdwatchers.',
                'featured_image' => 'assets/img/blog/three/thumb-6.jpg',
                'seo_title' => 'Sinharaja Rainforest Guide: Endemic Birds & Jungle Walks',
                'meta_description' => 'Explore UNESCO-listed Sinharaja Forest Reserve in Sri Lanka. Discover mixed-species bird flocks, emerald tree frogs, waterfalls, and eco-lodge stays.',
                'meta_keywords' => 'Sinharaja Rainforest, Birdwatching Sri Lanka, UNESCO Biosphere, Eco Tourism, Deniyaya',
                'is_featured' => false,
                'days_ago' => 14,
                'content' => <<<'HTML'
<h2>Stepping Into a Living Prehistoric Forest</h2>
<p>Designated both a UNESCO Biosphere Reserve and World Heritage Site, <strong>Sinharaja Forest Reserve</strong> protects Sri Lanka's most biodiverse lowland evergreen rainforest. Towering canopy trees soar over 40 meters overhead, filtering sunlight onto crystal-clear streams, wild orchids, and giant ferns.</p>

<h3>Mixed-Species Bird Flocks: A Natural Phenomenon</h3>
<p>Sinharaja is famous among ornithologists for hosting the world's largest studied mixed-species foraging bird waves—often numbering forty or more birds moving through the canopy together, led by the greater racket-tailed drongo and orange-billed babbler. More than <strong>95% of Sri Lanka's endemic bird species</strong> have been recorded here, including the elusive Sri Lanka blue magpie and red-faced malkoha.</p>

<h3>Planning Your Sinharaja Visit</h3>
<ul>
    <li><strong>Access Gates:</strong> Enter via Kudawa in the northwest for classic birding trails or Deniyaya (Pitadeniya) in the southeast for scenic waterfall routes.</li>
    <li><strong>Forest Guides:</strong> Mandatory forestry department guides are extraordinarily skilled at spotting camouflaged green pit vipers, kangaroo lizards, and roosting frogmouths.</li>
    <li><strong>Best Months:</strong> December to early April and August to September typically offer drier mornings for comfortable trail walking.</li>
</ul>
HTML,
            ],

            // Category 4: Beach Trips (2 posts)
            [
                'category_slug' => 'beach-trips',
                'title' => 'The Best Southern Beaches to Visit in Sri Lanka',
                'slug' => 'the-best-southern-beaches-to-visit-in-sri-lanka',
                'excerpt' => 'From beginner-friendly surf breaks in Weligama and palm-lined coves in Hiriketiya to blue-whale excursions from Mirissa, explore Sri Lanka\'s golden south coast.',
                'featured_image' => 'assets/img/blog/three/thumb-7.jpg',
                'seo_title' => 'Best Southern Beaches in Sri Lanka | Mirissa, Hiriketiya & Unawatuna',
                'meta_description' => 'Compare Sri Lanka\'s top south coast beaches—Unawatuna, Weligama, Mirissa, Hiriketiya, and Tangalle—with seasonal swimming and surfing tips.',
                'meta_keywords' => 'Southern Beaches Sri Lanka, Mirissa, Hiriketiya, Unawatuna, Weligama Surfing, Tangalle',
                'is_featured' => true,
                'days_ago' => 12,
                'content' => <<<'HTML'
<h2>Golden Bays Along the Indian Ocean</h2>
<p>From November through April, Sri Lanka's <strong>southern coastline</strong> enjoys calm turquoise swells, sunny mornings, and breezy evenings. Because each coastal town has its own distinct rhythm, beach-hopping between Galle and Tangalle makes an effortless multi-day itinerary.</p>

<h3>Top South Coast Beaches Compared</h3>
<table>
    <thead>
        <tr>
            <th>Beach</th>
            <th>Vibe & Scenery</th>
            <th>Best For</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Unawatuna & Dalawella</strong></td>
            <td>Sheltered curved bay & reef lagoon</td>
            <td>Calm swimming, families, Galle Fort day trips</td>
        </tr>
        <tr>
            <td><strong>Weligama</strong></td>
            <td>Wide sandy crescent bay</td>
            <td>Beginner surfboard lessons & beachfront cafes</td>
        </tr>
        <tr>
            <td><strong>Mirissa</strong></td>
            <td>Coconut-fringed headland & lively bay</td>
            <td>Sunset viewpoints & morning marine excursions</td>
        </tr>
        <tr>
            <td><strong>Hiriketiya</strong></td>
            <td>Lush horseshoe cove</td>
            <td>Intermediate surfing, yoga retreats & boutique stays</td>
        </tr>
        <tr>
            <td><strong>Silent Beach, Tangalle</strong></td>
            <td>Secluded golden sands</td>
            <td>Tranquil luxury escapes & coastal walks</td>
        </tr>
    </tbody>
</table>

<h3>Combine Beach Days with Historic Galle Fort</h3>
<p>No southern beach journey is complete without an afternoon wandering the 17th-century ramparts of <strong>Galle Dutch Fort</strong>—browsing independent artisan boutiques, sipping iced Ceylon coffee in restored courtyard mansions, and watching sunset over the lighthouse.</p>
HTML,
            ],
            [
                'category_slug' => 'beach-trips',
                'title' => 'Discovering the Tropical Beauty of Trincomalee',
                'slug' => 'discovering-the-tropical-beauty-of-trincomalee',
                'excerpt' => 'Head to Sri Lanka\'s sun-drenched east coast from May to September for powdery sands at Nilaveli and Uppuveli, Pigeon Island snorkeling, and cliffside Koneswaram Temple.',
                'featured_image' => 'assets/img/blog/three/thumb-8.jpg',
                'seo_title' => 'Trincomalee Travel Guide: Nilaveli Beach & Pigeon Island',
                'meta_description' => 'Discover Trincomalee on Sri Lanka\'s east coast: Nilaveli and Uppuveli beaches, Pigeon Island coral snorkeling, Koneswaram Temple, and summer sunshine.',
                'meta_keywords' => 'Trincomalee, Nilaveli Beach, Uppuveli, Pigeon Island, East Coast Sri Lanka',
                'is_featured' => false,
                'days_ago' => 10,
                'content' => <<<'HTML'
<h2>Summer Sunshine on Sri Lanka's East Coast</h2>
<p>When southwest monsoon winds bring surf and showers to the south between <strong>May and September</strong>, Sri Lanka's eastern shoreline basks in calm, glass-clear waters. Anchored by one of the world's finest natural deep-water harbors, <strong>Trincomalee</strong> combines relaxed coastal villages with dramatic maritime history.</p>

<h3>Uppuveli, Nilaveli, and Pigeon Island National Park</h3>
<p>Just north of Trincomalee town, <strong>Uppuveli</strong> offers laid-back barefoot seafood dining right on the sand, while quieter <strong>Nilaveli</strong> stretches for kilometers with shallow, gentle waves. A short boat ride offshore lies <strong>Pigeon Island Marine National Park</strong>, where snorkelers glide above coral gardens frequented by harmless blacktip reef sharks and sea turtles.</p>

<h3>Swami Rock and Koneswaram Kovil</h3>
<p>Perched atop sheer cliffs inside historic Fort Frederick, colorful <em>Thirukoneswaram Kovil</em> overlooks the deep blue expanse of the Bay of Bengal. Visit in the morning for crisp ocean views and watch spotted deer roaming freely beneath the banyan trees along the fort approach road.</p>
HTML,
            ],

            // Category 5: Food & Travel (2 posts)
            [
                'category_slug' => 'food-travel',
                'title' => 'A Journey Through Authentic Sri Lankan Cuisine',
                'slug' => 'a-journey-through-authentic-sri-lankan-cuisine',
                'excerpt' => 'Explore the vibrant flavors of Sri Lankan home cooking—roasted curry powders, creamy coconut sambols, bowl-shaped hoppers, Jaffna crab, and highland Ceylon tea.',
                'featured_image' => 'assets/img/blog/three/thumb-9.jpg',
                'seo_title' => 'Authentic Sri Lankan Cuisine: Must-Try Dishes & Food Guide',
                'meta_description' => 'Discover Sri Lanka\'s signature dishes including rice and curry, egg hoppers, pol sambol, lamprais, and Ceylon tea in this culinary travel guide.',
                'meta_keywords' => 'Sri Lankan Cuisine, Rice and Curry, Hoppers, Pol Sambol, Culinary Travel Sri Lanka',
                'is_featured' => true,
                'days_ago' => 8,
                'content' => <<<'HTML'
<h2>A Symphony of Coconut, Spice, and Fresh Harvests</h2>
<p>Sri Lankan cuisine celebrates bold contrasts: creamy coconut milk balanced by tangy goraka, fragrant cinnamon and pandan leaf layered with toasted coriander, and vibrant seasonal vegetables served alongside fresh coastal catch. Unlike single-dish meals, a traditional <strong>rice and curry</strong> table presents five to eight small bowls designed to be mixed bite by bite.</p>

<h3>Signature Dishes Every Traveler Should Taste</h3>
<ul>
    <li><strong>Parippu & Pol Sambol:</strong> Velvety red lentil dhal simmered with curry leaves alongside freshly grated coconut pounded with chili, lime, and Maldive fish.</li>
    <li><strong>Appa (Hoppers):</strong> Fermented rice-flour and coconut-milk batters cooked in small curved woks to produce lacy, crisp edges and soft centers—unbeatable with a runny egg on top.</li>
    <li><strong>Polos (Young Jackfruit Curry):</strong> Slow-braised with roasted spices until tender enough to rival pulled meats, making Sri Lanka a dream destination for plant-based eaters too.</li>
    <li><strong>Lamprais:</strong> A Dutch Burgher heritage delicacy of stock-cooked rice, frikkadels, blachan, and curries baked inside a fragrant banana leaf parcel.</li>
</ul>

<blockquote>
    <p>Join a village market walk and clay-pot cooking class during your tour—learning how spices are freshly roasted changes how you taste every meal afterward.</p>
</blockquote>
HTML,
            ],
            [
                'category_slug' => 'food-travel',
                'title' => 'The Ultimate Guide to Sri Lankan Street Food',
                'slug' => 'the-ultimate-guide-to-sri-lankan-street-food',
                'excerpt' => 'Follow the rhythmic clatter of kottu blades and sizzlingisso vade stalls—your guide to tasting Sri Lanka\'s best street snacks safely and deliciously.',
                'featured_image' => 'assets/img/blog/two/thumb.jpg',
                'seo_title' => 'Ultimate Guide to Sri Lankan Street Food | Kottu, Short Eats & More',
                'meta_description' => 'Taste the best street food in Sri Lanka—from sizzling kottu roti and Galle Face isso vade to bakery short eats and fresh king coconut.',
                'meta_keywords' => 'Sri Lankan Street Food, Kottu Roti, Isso Vade, Galle Face Green, Short Eats',
                'is_featured' => false,
                'days_ago' => 6,
                'content' => <<<'HTML'
<h2>Evening Flavors and Sizzling Griddles</h2>
<p>As dusk settles across Colombo, Kandy, and coastal towns, the unmistakable metallic rhythm of two steel blades chopping flatbread announces dinner time. Street food—affectionately paired with bakery <strong>"short eats"</strong>—is one of the liveliest ways to connect with everyday Sri Lankan culture.</p>

<h3>Iconic Street Snacks to Seek Out</h3>
<ol>
    <li><strong>Kottu Roti:</strong> Flaky godamba roti chopped on a hot iron griddle with vegetables, egg, aromatic curry gravy, and your choice of chicken, seafood, or cheese.</li>
    <li><strong>Isso Vade at Galle Face Green:</strong> Golden lentil fritters topped with spiced whole prawns and fried curry leaves, best enjoyed watching kites soar over the Colombo oceanfront at sunset.</li>
    <li><strong>Mutton Rolls & Fish Patties:</strong> Crisp breadcrumb-coated crepes stuffed with spiced potato and meat or tuna—perfect train-journey companions.</li>
    <li><strong>Thambili (King Coconut):</strong> Bright orange coconuts sold along roadsides everywhere, offering naturally sterile, electrolyte-rich hydration in tropical heat.</li>
</ol>

<h3>Smart Tips for Street Food Explorers</h3>
<p>Follow local crowds to high-turnover stalls where snacks are fried or griddled fresh to order, ask for <em>"less spicy"</em> if you are easing into Sri Lankan chili heat, and pair fiery bites with sweet ginger tea (<em>plain tea</em> with ginger) or chilled lime juice.</p>
HTML,
            ],

            // Category 6: Travel Tips (2 posts)
            [
                'category_slug' => 'travel-tips',
                'title' => 'Essential Travel Tips for First-Time Visitors to Sri Lanka',
                'slug' => 'essential-travel-tips-for-first-time-visitors-to-sri-lanka',
                'excerpt' => 'Prepare smoothly for your first Sri Lankan holiday—covering visa ETA applications, currency, scenic hill-country trains, SIM cards, tipping, and local customs.',
                'featured_image' => 'assets/img/blog/two/thumb-2.jpg',
                'seo_title' => 'Essential Sri Lanka Travel Tips for First-Time Visitors',
                'meta_description' => 'Planning your first trip to Sri Lanka? Read practical tips on visas, currency, Kandy-to-Ella trains, packing, transport, and local etiquette.',
                'meta_keywords' => 'Sri Lanka Travel Tips, First Time Sri Lanka, Kandy to Ella Train, Packing List, Sri Lanka Visa',
                'is_featured' => true,
                'days_ago' => 4,
                'content' => <<<'HTML'
<h2>Planning a Smooth and Memorable Island Journey</h2>
<p>Compact yet remarkably diverse, Sri Lanka lets travelers transition from ancient royal cities to cool misty tea highlands and palm-fringed beaches within hours. A handful of practical preparations will make your first visit effortless from touchdown at Bandaranaike International Airport.</p>

<h3>Arrival, Connectivity, and Currency</h3>
<ul>
    <li><strong>Travel Authorization:</strong> Apply exclusively through the official government portal prior to departure and keep a digital and printed copy with your passport.</li>
    <li><strong>Local SIM & eSIM:</strong> Airport arrivals halls feature official counters where a tourist data package takes five minutes to activate and offers reliable 4G/5G coverage across towns and highways.</li>
    <li><strong>Sri Lankan Rupee (LKR):</strong> Cards are widely accepted at hotels and upscale restaurants, while smaller denominations (100, 500, and 1,000 LKR notes) are essential for tuk-tuks, fruit stalls, and temple shoe attendants.</li>
</ul>

<h3>Getting Around Comfortably</h3>
<p>While Sri Lanka looks small on a map, winding mountain roads mean 100 kilometers in the hill country can take three to four hours. Combining a <strong>private chauffeur-guide</strong> for flexible sightseeing with the iconic <strong>Kandy-to-Ella scenic train</strong> gives you both comfort and unforgettable rail views without hauling luggage between stations.</p>

<h3>Packing Smart for Multiple Climates</h3>
<p>Pack breathable linen or cotton for warm lowlands and beaches, temple-ready shawls or long trousers, AND a warm fleece or light rain jacket for Nuwara Eliya and Horton Plains, where early morning temperatures can dip toward 10°C.</p>
HTML,
            ],
            [
                'category_slug' => 'travel-tips',
                'title' => 'The Best Time to Visit Sri Lanka: A Complete Guide',
                'slug' => 'the-best-time-to-visit-sri-lanka-a-complete-guide',
                'excerpt' => 'Understand Sri Lanka\'s unique twin-monsoon climate so you always find sunny beaches, clear mountain trails, and peak wildlife viewing no matter which month you travel.',
                'featured_image' => 'assets/img/blog/two/thumb-3.jpg',
                'seo_title' => 'Best Time to Visit Sri Lanka: Month-by-Month Weather Guide',
                'meta_description' => 'Learn how Sri Lanka\'s two monsoons make it a true year-round destination—compare south coast vs. east coast seasons, hill country weather, and festivals.',
                'meta_keywords' => 'Best Time to Visit Sri Lanka, Sri Lanka Weather, Monsoon Guide, Year Round Travel, Sri Lanka Seasons',
                'is_featured' => false,
                'days_ago' => 2,
                'content' => <<<'HTML'
<h2>Why Sri Lanka Is Truly a Year-Round Destination</h2>
<p>Unlike neighboring destinations governed by a single monsoon, Sri Lanka experiences <strong>two complementary monsoon seasons</strong> affecting opposite coastlines at different times of the year. That means sunny beaches and blue skies are always waiting on one side of the island.</p>

<h3>Seasonal Breakdown by Region</h3>
<table>
    <thead>
        <tr>
            <th>Season</th>
            <th>Best Regions to Visit</th>
            <th>Highlights</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>December – April</strong></td>
            <td>West & South Coasts, Hill Country, Cultural Triangle</td>
            <td>Mirissa & Galle beaches, Ella hikes, Yala & Udawalawe safaris</td>
        </tr>
        <tr>
            <td><strong>May – September</strong></td>
            <td>East Coast, Cultural Triangle, Northern Region</td>
            <td>Trincomalee, Nilaveli & Arugam Bay surf, Minneriya elephant gathering</td>
        </tr>
        <tr>
            <td><strong>October – November</strong></td>
            <td>Inter-monsoon lush green shoulder season</td>
            <td>Quiet heritage sites, dramatic waterfalls, attractive boutique hotel rates</td>
        </tr>
    </tbody>
</table>

<blockquote>
    <p>Traveling between July and September? Pair the Cultural Triangle's famous elephant gathering at Minneriya and Kaudulla with Kandy's Esala Perahera and sunny days on Nilaveli Beach.</p>
</blockquote>

<h3>Booking Ahead for Peak Months</h3>
<p>January, February, July, and August see the highest international demand for boutique tea-planter bungalows and reserved observation-car train seats. Planning six to ten weeks ahead secures top room categories while keeping your daily itinerary relaxed.</p>
HTML,
            ],
        ];

        foreach ($postsData as $item) {
            $categoryId = $categoryMap[$item['category_slug']];
            $publishedAt = now()->subDays($item['days_ago'])->setTime(9, 30);

            $existing = BlogPost::withTrashed()->where('slug', $item['slug'])->first();

            $attributes = [
                'category_id' => $categoryId,
                'author_id' => $existing?->author_id ?? $author->id,
                'title' => $item['title'],
                'excerpt' => $item['excerpt'],
                'content' => trim($item['content']),
                'featured_image' => $item['featured_image'],
                'seo_title' => $item['seo_title'],
                'meta_description' => $item['meta_description'],
                'meta_keywords' => $item['meta_keywords'],
                'canonical_url' => null,
                'status' => 'published',
                'is_featured' => $item['is_featured'],
                'allow_comments' => true,
                'published_at' => $existing?->published_at ?? $publishedAt,
            ];

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update($attributes);
                $postModel = $existing;
            } else {
                $postModel = BlogPost::create(array_merge(['slug' => $item['slug']], $attributes));
            }

            $slugList = $postTagSlugs[$item['slug']] ?? ['sri-lanka'];
            $syncIds = array_values(array_filter(array_map(fn ($s) => $tagMap[$s] ?? null, $slugList)));
            $postModel->tags()->sync($syncIds);
        }
    }
}
