<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\CompanyDetails;
use App\Models\GalleryItem;
use App\Models\Location;
use App\Models\MenuItem;
use App\Models\PageSeo;
use App\Models\Promotion;
use App\Models\SiteContent;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PiliPiliSeeder extends Seeder
{
    private function img(string $id, int $w = 1200): string
    {
        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=80";
    }

    public function run(): void
    {
        // ---- Company details (singleton) ----
        $company = CompanyDetails::firstOrNew();
        $company->fill([
            'company_name' => 'Pili Pili Chicken',
            'business_name' => 'Pili Pili Chicken',
            'company_logo' => 'pilipili-logo.svg',
            'footer_logo' => 'pilipili-footer.svg',
            'fav_icon' => 'pilipili-favicon.svg',
            'about_us' => '<p>Pili Pili Chicken was born from a love of fire, flavour and good times with mates.</p><p>Every bird is marinated in our secret chilli blend, flame-grilled low and slow, then finished with a squeeze of lemon and a shake of our signature peri salt. No fuss, no shortcuts — just proper chicken, done loud.</p><p>From our first little grill to restaurants across the UK, the rules never change: fresh chicken delivered daily, sauces made in-house, and heat levels from "no sweat" to "inferno".</p>',
            'header_content' => 'Flame-grilled peri-peri chicken, your heat your call.',
            'footer_content' => 'Pili Pili Chicken — flame-grilled chicken, loud flavours and good times.',
            'copyright' => 'Pili Pili Chicken. All rights reserved.',
            'address1' => '128 Camden High Street, Camden',
            'address2' => 'London',
            'phone1' => '+44 20 7946 0821',
            'email1' => 'hello@pilipilichicken.co.uk',
            'website' => 'http://127.0.0.1:8000',
            'facebook' => 'https://www.facebook.com/',
            'instagram' => 'https://www.instagram.com/',
            'youtube' => 'https://www.youtube.com/',
            'tiktok' => 'https://www.tiktok.com/',
            'opening_time' => 'Open daily 11:00 - 22:00',
            'currency' => '£',
            'meta_title' => 'Pili Pili Chicken | Flame-Grilled Peri-Peri Chicken',
            'meta_description' => 'Pili Pili Chicken serves flame-grilled peri-peri chicken, burgers, wings and sides — pick your heat from mild to inferno. Find a restaurant near you.',
            'meta_keywords' => 'peri peri chicken, flame grilled chicken, chicken burgers, wings, Pili Pili Chicken',
        ])->save();

        // ---- Page SEO ----
        $pages = [
            'home' => ['Home', 'Pili Pili Chicken | Flame-Grilled Peri-Peri Chicken', 'Flame-grilled peri-peri chicken, burgers, wings and sides. Pick your heat, find a restaurant, taste the fire.'],
            'about' => ['Our Story', 'Our Story | Pili Pili Chicken', 'The story behind Pili Pili Chicken — fresh chicken, secret chilli marinade and flame-grilled flavour since day one.'],
            'menu' => ['Menu', 'Menu | Pili Pili Chicken', 'Explore the Pili Pili menu: chicken burgers, grilled chicken, wings, tenders and sides with heat levels from mild to inferno.'],
            'locations' => ['Locations', 'Our Restaurants | Pili Pili Chicken', 'Find a Pili Pili Chicken restaurant near you. Opening hours, addresses, phone numbers and directions for every location.'],
            'gallery' => ['Gallery', 'Gallery | Pili Pili Chicken', 'A look inside Pili Pili Chicken — the food, the fire and the good times, in pictures.'],
            'contact' => ['Contact', 'Contact Us | Pili Pili Chicken', 'Get in touch with Pili Pili Chicken — general enquiries, feedback and party bookings.'],
        ];
        foreach ($pages as $key => [$label, $title, $desc]) {
            PageSeo::updateOrCreate(
                ['page_key' => $key],
                ['page_label' => $label, 'meta_title' => $title, 'meta_description' => $desc, 'meta_keywords' => 'Pili Pili Chicken, peri peri, flame grilled chicken', 'meta_image' => null]
            );
        }

        // ---- Categories ----
        $categoryDefs = [
            ['Chicken Burgers', 'Hand-breaded and flame-grilled burgers stacked high.'],
            ['Grilled & Flame', 'Our signature flame-grilled chicken, straight off the grill.'],
            ['Wings & Tenders', 'Saucy wings and crispy tenders for sharing (or not).'],
            ['Sides', 'The supporting acts that steal the show.'],
        ];
        $categories = [];
        foreach ($categoryDefs as $i => [$name, $desc]) {
            $categories[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $desc, 'parent_id' => null, 'status' => 1, 'image' => null]
            );
        }

        // ---- Menu items ----
        $menu = [
            // name, category, price, spice, badge, featured, image id, description
            ['TheOG Pili Burger', 'Chicken Burgers', 9.95, 2, 'Bestseller', true, '1568901346375-23c9450c58cd', 'Our legendary hand-breaded chicken thigh burger with cool garlic mayo, crisp lettuce and pickles in a toasted brioche bun.'],
            ['Inferno Chicken Burger', 'Chicken Burgers', 10.95, 5, 'Inferno', true, '1606755962773-d324e0a13086', 'Double-dipped fiery chicken, chilli jam, jalapeños and pepper mayo. Not for the faint-hearted.'],
            ['Golden Stack Burger', 'Chicken Burgers', 10.45, 1, null, false, '1553979459-d2229ba7433b', 'Crispy golden chicken stack with cheese, smoky mayo and crunchy slaw.'],
            ['Half Flame-Grilled Chicken', 'Grilled & Flame', 12.95, 3, 'Bestseller', true, '1562967914-608f82629710', 'Half a free-range chicken marinated for 24 hours in our secret peri blend, flame-grilled and basted in your choice of sauce.'],
            ['Full Flame-Grilled Chicken', 'Grilled & Flame', 19.95, 3, 'For Sharing', false, '1608039755401-742074f0548d', 'A whole chicken, expertly grilled over open flame and served with lemon wedges and peri salt. Made for the table.'],
            ['Peri-Plated Chicken', 'Grilled & Flame', 13.45, 2, null, false, '1532550907401-a500c9a57435', 'Flame-grilled chicken breast plated with charred corn, herby rice and a proper squeeze of lemon.'],
            ['Pili Wings (10)', 'Wings & Tenders', 8.95, 4, 'Hot', true, '1626082927389-6cd097cdc6ec', 'Ten wings double-cooked and tossed in hot peri sauce, with cooling ranch on the side.'],
            ['Crispy Tenders & Fries', 'Wings & Tenders', 9.45, 0, 'Kids Love It', false, '1569058242253-92a9c755a0ec', 'Hand-breaded chicken tenders with golden fries and your pick of dip. No heat, all crunch.'],
            ['Loaded Chicken Combo', 'Wings & Tenders', 14.95, 3, 'New', true, '1571091718767-18b5b1457add', 'The full works: grilled chicken, wings, tenders and fries with two sauces. Built for the middle of the table.'],
            ['Peri Salt Fries', 'Sides', 3.95, 0, null, false, '1541592106381-b31e9677c0e5', 'Golden fries dusted with our signature peri salt. Dangerously snackable.'],
            ['Spicy Rice Bowl', 'Sides', 5.45, 2, 'New', false, '1512058564366-18510be2db19', 'Fragrant peri rice with sweetcorn, peppers and a chilli kick. The perfect wingman.'],
        ];
        foreach ($menu as $i => [$name, $cat, $price, $spice, $badge, $featured, $img, $desc]) {
            MenuItem::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$cat]->id,
                    'name' => $name,
                    'description' => $desc,
                    'image' => $this->img($img, 1000),
                    'price' => $price,
                    'spice_level' => $spice,
                    'badge' => $badge,
                    'is_featured' => $featured,
                    'sort_order' => $i + 1,
                    'status' => 1,
                ]
            );
        }

        // ---- Banners ----
        $banners = [
            ['FLAME-GRILLED', 'Chicken, done loud', 'Marinated for 24 hours, grilled over open flame and basted in your choice of peri sauce. Pick your heat — from no sweat to inferno.', 'See the Menu', '/menu', '1562967914-608f82629710'],
            ['YOUR HEAT,', 'YOUR CALL', 'Five heat levels, one perfect chicken. Start mild, finish fierce — or go straight for the inferno. We will not judge.', 'Explore the Heat', '/menu', '1568901346375-23c9450c58cd'],
            ['COME HUNGRY,', 'LEAVE HAPPY', 'Walk-ins welcome at every Pili Pili. Find your nearest grill and pull up a chair.', 'Find a Restaurant', '/locations', '1517248135467-4c7edcad34c4'],
        ];
        foreach ($banners as $i => [$highlight, $title, $subtitle, $btn, $url, $img]) {
            Banner::updateOrCreate(
                ['title' => $title],
                ['highlight_text' => $highlight, 'subtitle' => $subtitle, 'button_text' => $btn, 'button_url' => $url, 'image' => $this->img($img, 1400), 'sort_order' => $i + 1, 'status' => 1]
            );
        }

        // ---- Locations ----
        $hours = fn ($open, $close, $weekendClose = null) => implode("\n", [
            "Monday: {$open} - {$close}",
            "Tuesday: {$open} - {$close}",
            "Wednesday: {$open} - {$close}",
            "Thursday: {$open} - {$close}",
            "Friday: {$open} - " . ($weekendClose ?? $close),
            "Saturday: {$open} - " . ($weekendClose ?? $close),
            "Sunday: {$open} - {$close}",
        ]);

        $locations = [
            [
                'name' => 'Pili Pili Camden', 'address' => '128 Camden High Street', 'city' => 'London', 'postcode' => 'NW1 8QU',
                'phone' => '020 7946 0821', 'email' => 'camden@pilipilichicken.co.uk', 'flagship' => true, 'img' => '1517248135467-4c7edcad34c4',
                'desc' => 'Our flagship home and the original Pili Pili grill. Camden is where the first chilli landed — buzzing, loud and always full of good noise. Grab a booth, watch the grill flames and work your way up the heat scale.',
                'features' => 'Flagship restaurant,Open late,Walk-ins welcome,Group seating,Free Wi-Fi', 'hours' => $hours('11:00', '22:00', '23:00'),
            ],
            [
                'name' => 'Pili Pili Soho', 'address' => '42 Old Compton Street', 'city' => 'London', 'postcode' => 'W1D 4HP',
                'phone' => '020 7946 0822', 'email' => 'soho@pilipilichicken.co.uk', 'flagship' => false, 'img' => '1414235077428-338989a2e8c0',
                'desc' => 'Tucked into the heart of Soho, our second London home is made for theatre nights, late dinners and post-work wings. Same fire, same flavour — a little more sparkle.',
                'features' => 'Open late,Walk-ins welcome,Pre-theatre menu,Takeaway counter', 'hours' => $hours('11:30', '22:30', '23:30'),
            ],
            [
                'name' => 'Pili Pili Birmingham', 'address' => '18 Temple Street, Colmore Row', 'city' => 'Birmingham', 'postcode' => 'B2 5HG',
                'phone' => '0121 7946 0823', 'email' => 'birmingham@pilipilichicken.co.uk', 'flagship' => false, 'img' => '1552566626-52f8b828add9',
                'desc' => 'Brummie hunger meets Pili Pili fire in Colmore Row. Big tables, bigger portions and our famous wings — perfect after a day in the city.',
                'features' => 'Group seating,Family friendly,Free Wi-Fi,Wheelchair accessible', 'hours' => $hours('11:00', '22:00', '23:00'),
            ],
            [
                'name' => 'Pili Pili Manchester', 'address' => '7 Deansgate, Spinningfields', 'city' => 'Manchester', 'postcode' => 'M3 3HF',
                'phone' => '0161 7946 0824', 'email' => 'manchester@pilipilichicken.co.uk', 'flagship' => false, 'img' => '1504674900247-0877df9cc836',
                'desc' => 'Our northern outpost in Spinningfields serves the same flame-grilled goodness with a Mancunian welcome. Lunches, team dinners and match-day fuel — sorted.',
                'features' => 'Open late,Group seating,Walk-ins welcome,Takeaway counter', 'hours' => $hours('11:00', '22:00', '23:00'),
            ],
        ];
        foreach ($locations as $i => $loc) {
            Location::updateOrCreate(
                ['slug' => Str::slug($loc['name'])],
                [
                    'name' => $loc['name'],
                    'address' => $loc['address'],
                    'city' => $loc['city'],
                    'postcode' => $loc['postcode'],
                    'phone' => $loc['phone'],
                    'email' => $loc['email'],
                    'description' => $loc['desc'],
                    'opening_hours' => $loc['hours'],
                    'features' => $loc['features'],
                    'map_url' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($loc['name'] . ' ' . $loc['address'] . ' ' . $loc['city']),
                    'map_embed' => null,
                    'image' => $this->img($loc['img'], 1400),
                    'is_flagship' => $loc['flagship'],
                    'sort_order' => $i + 1,
                    'status' => 1,
                ]
            );
        }

        // ---- Gallery ----
        $gallery = [
            ['Straight off the grill', 'Food', '1562967914-608f82629710'],
            ['The OG Pili Burger', 'Food', '1568901346375-23c9450c58cd'],
            ['Inside Camden', 'Interiors', '1517248135467-4c7edcad34c4'],
            ['Wings night', 'Moments', '1626082927389-6cd097cdc6ec'],
            ['Golden hour fries', 'Food', '1541592106381-b31e9677c0e5'],
            ['The Soho room', 'Interiors', '1414235077428-338989a2e8c0'],
            ['Plated peri perfection', 'Food', '1432139555190-58524dae6a55'],
            ['Good times guaranteed', 'Moments', '1521017432531-fbd92d768814'],
        ];
        foreach ($gallery as $i => [$title, $cat, $img]) {
            GalleryItem::updateOrCreate(
                ['title' => $title],
                ['category' => $cat, 'image' => $this->img($img, 1000), 'sort_order' => $i + 1, 'status' => 1]
            );
        }

        // ---- Promotions ----
        $promotions = [
            ['Wing Wednesday', 'Half-price wings, every Wednesday', 'Grab ten flame-grilled wings for half price in-restaurant every Wednesday. Bring your heat tolerance.', 'Find a Restaurant', '/locations', '1626082927389-6cd097cdc6ec'],
            ['Family Flame Feast', 'Feeds four, fires everyone up', 'A full flame-grilled chicken, two large sides and four drinks — built for the middle of the table. Dine in only.', 'See the Menu', '/menu', '1571091718767-18b5b1457add'],
        ];
        foreach ($promotions as $i => [$title, $subtitle, $desc, $btn, $url, $img]) {
            Promotion::updateOrCreate(
                ['title' => $title],
                ['subtitle' => $subtitle, 'description' => $desc, 'button_text' => $btn, 'button_url' => $url, 'image' => $this->img($img, 1200), 'sort_order' => $i + 1, 'status' => 1]
            );
        }

        // ---- Testimonials ----
        $testimonials = [
            ['Amelia R.', 'Foodie, Camden', 'The half chicken at hot level is genuinely life-changing. Crispy skin, smoky flavour, proper heat. I dream about it.', 5],
            ['Jordan M.', 'Student, Manchester', 'Inferno burger nearly finished me, but I would do it all again tomorrow. Best chicken burger in the city, no contest.', 5],
            ['Priya S.', 'Mum of three, Birmingham', 'Kids love the tenders, I love the grilled chicken, and nobody leaves hungry. Our Friday night spot, every week.', 5],
        ];
        foreach ($testimonials as $i => [$name, $role, $quote, $rating]) {
            Testimonial::updateOrCreate(
                ['author_name' => $name],
                ['author_role' => $role, 'quote' => $quote, 'rating' => $rating, 'image' => null, 'sort_order' => $i + 1, 'status' => 1]
            );
        }

        // ---- Site contents ----
        $contents = [
            'home_story' => [
                'label' => 'Home Story', 'title' => 'Born from fire, raised on flavour', 'subtitle' => 'Our Story',
                'content' => '<p>It started with one grill, one secret chilli marinade and a stubborn belief: chicken tastes better over open flame.</p><p>Today Pili Pili fires up kitchens across the UK, but every bird is still marinated for 24 hours, every sauce still made in-house, and every plate still finished with a squeeze of lemon and our signature peri salt.</p><p>Come for the flame. Stay for the heat you choose.</p>',
                'image' => $this->img('1608039755401-742074f0548d'), 'button_text' => 'Read Our Story', 'button_url' => '/about', 'sort_order' => 1,
            ],
            'home_cta' => [
                'label' => 'Home CTA', 'title' => 'Hungry? Your table is waiting.', 'subtitle' => 'Find your fire',
                'content' => '<p>Walk-ins welcome at every Pili Pili. Find your nearest grill, pick your heat, and let us handle the rest.</p>',
                'image' => null, 'button_text' => 'Find a Restaurant', 'button_url' => '/locations', 'sort_order' => 2,
            ],
            'about_story' => [
                'label' => 'About Story', 'title' => 'The fire that started it all', 'subtitle' => 'Since day one',
                'content' => '<p>Pili Pili began as a tiny grill with a big attitude — marinate chicken for 24 hours in chillies, garlic and lemon, then cook it low and slow over open flame until the skin crackles and the smoke does the talking.</p><p>People queued. Word spread. And suddenly our little peri-peri obsession had a name, a following, and a lot more grill space.</p><p>These days you will find us in London, Birmingham and Manchester, but the recipe for a good time has not changed: fresh chicken daily, sauces made in-house, heat levels from no sweat to inferno, and portions built to share.</p><p>This is chicken, done loud. Welcome to Pili Pili.</p>',
                'image' => $this->img('1517248135467-4c7edcad34c4'), 'button_text' => 'See the Menu', 'button_url' => '/menu', 'sort_order' => 1,
            ],
        ];
        foreach ($contents as $key => $data) {
            SiteContent::updateOrCreate(['key' => $key], $data + ['status' => 1]);
        }
    }
}
