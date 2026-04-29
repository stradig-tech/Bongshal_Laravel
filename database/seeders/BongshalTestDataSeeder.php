<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\User;
use App\Models\WelcomeText;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BongshalTestDataSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Site Settings ────────────────────────────────────────────────
        Setting::updateOrCreate([], [
            'title'              => 'বাংলাদেশের সেরা মোটরসাইকেল পার্টস শপ — দ্রুত ডেলিভারি, সেরা দাম!',
            'address'            => 'Bongshal, Dhaka-1100, Bangladesh',
            'email'              => 'info@bongshal.com',
            'email_2'            => 'support@bongshal.com',
            'mobile'             => '+880 1700-000000',
            'mobile_2'           => '+880 1800-000000',
            'facebook'           => 'https://facebook.com/bongshal',
            'instagram'          => 'https://instagram.com/bongshal',
            'youtube'            => 'https://youtube.com/@bongshal',
            'twitter'            => 'https://twitter.com/bongshal',
            'shipping_in_dhaka'  => 60,
            'shipping_out_dhaka' => 120,
        ]);

        // ─── Welcome Texts ────────────────────────────────────────────────
        $welcomeTexts = [
            ['title' => 'Free Delivery',  'content' => '🚀 Free delivery on orders above ৳1500 | Cash on Delivery available nationwide!'],
            ['title' => 'Genuine Parts',  'content' => '✅ 100% Genuine motorcycle parts & accessories — Trusted by 50,000+ riders'],
            ['title' => 'Quick Delivery', 'content' => '⚡ Same-day dispatch in Dhaka | 2-3 days nationwide delivery'],
        ];
        WelcomeText::truncate();
        foreach ($welcomeTexts as $wt) {
            WelcomeText::create(array_merge($wt, ['status' => 'Active']));
        }

        // ─── Test User ────────────────────────────────────────────────────
        User::updateOrCreate(['email' => 'user@bongshal.com'], [
            'name'              => 'Arif Hossain',
            'email'             => 'user@bongshal.com',
            'password'          => Hash::make('password123'),
            'mobile'            => '01711000001',
            'email_verified_at' => now(),
        ]);

        // ─── Categories ───────────────────────────────────────────────────
        $categories = [
            ['name' => 'Helmets',         'slug' => 'helmets',          'feature' => 'Yes', 'status' => 'Active'],
            ['name' => 'Engine Parts',    'slug' => 'engine-parts',     'feature' => 'Yes', 'status' => 'Active'],
            ['name' => 'Tires & Wheels',  'slug' => 'tires-wheels',     'feature' => 'Yes', 'status' => 'Active'],
            ['name' => 'Lighting',        'slug' => 'lighting',         'feature' => 'Yes', 'status' => 'Active'],
            ['name' => 'Accessories',     'slug' => 'accessories',      'feature' => 'Yes', 'status' => 'Active'],
            ['name' => 'Brake & Clutch',  'slug' => 'brake-clutch',     'feature' => 'No',  'status' => 'Active'],
        ];

        $categoryIds = [];
        foreach ($categories as $catData) {
            $image = 'default.png';
            if ($catData['slug'] === 'helmets') $image = 'cat-helmet.png';
            
            $cat = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                array_merge($catData, ['image' => $image, 'description' => 'Quality ' . $catData['name'] . ' for your motorcycle'])
            );
            $categoryIds[$catData['slug']] = $cat->id;
        }

        // ─── Brands ───────────────────────────────────────────────────────
        $brands = [
            ['name' => 'Yamaha'],
            ['name' => 'Honda'],
            ['name' => 'Suzuki'],
            ['name' => 'KTM'],
            ['name' => 'TVS'],
        ];
        $brandIds = [];
        foreach ($brands as $brandData) {
            $brand = Brand::updateOrCreate(
                ['name' => $brandData['name']],
                ['name' => $brandData['name'], 'image' => 'default.png', 'status' => 'Active', 'feature' => 'Yes']
            );
            $brandIds[$brandData['name']] = $brand->id;
        }

        // ─── Products ─────────────────────────────────────────────────────
        $products = [
            // Helmets
            ['name' => 'MT-09 Full Face Helmet',      'category' => 'helmets',       'brand' => 'Yamaha', 'price' => 3500,  'buy_price' => 2800,  'discount_type' => 'Percentage', 'discount_value' => 10, 'stock' => 25],
            ['name' => 'Revo Half Face Helmet',        'category' => 'helmets',       'brand' => 'Honda',  'price' => 1800,  'buy_price' => 1400,  'discount_type' => 'Taka',       'discount_value' => 200, 'stock' => 15],
            ['name' => 'ProBiker MX403 Helmet',        'category' => 'helmets',       'brand' => 'KTM',    'price' => 4200,  'buy_price' => 3500,  'discount_type' => 'Percentage', 'discount_value' => 5, 'stock' => 10],

            // Engine Parts
            ['name' => 'Piston Ring Set CB Shine',    'category' => 'engine-parts',  'brand' => 'Honda',  'price' => 850,   'buy_price' => 650,   'discount_type' => 'Taka',       'discount_value' => 50,  'stock' => 50],
            ['name' => 'Yamaha FZ Spark Plug NGK',    'category' => 'engine-parts',  'brand' => 'Yamaha', 'price' => 350,   'buy_price' => 250,   'discount_type' => 'Taka',       'discount_value' => 0,   'stock' => 100],
            ['name' => 'Engine Oil Filter Suzuki',    'category' => 'engine-parts',  'brand' => 'Suzuki', 'price' => 280,   'buy_price' => 200,   'discount_type' => 'Taka',       'discount_value' => 30,  'stock' => 80],
            ['name' => 'Carburettor Assembly TVS',    'category' => 'engine-parts',  'brand' => 'TVS',    'price' => 2200,  'buy_price' => 1800,  'discount_type' => 'Percentage', 'discount_value' => 8,   'stock' => 12],

            // Tires
            ['name' => 'MRF Zapper Tyre 90/90-17',   'category' => 'tires-wheels',  'brand' => 'Suzuki', 'price' => 1650,  'buy_price' => 1300,  'discount_type' => 'Taka',       'discount_value' => 100, 'stock' => 30],
            ['name' => 'Ceat Secura Sport 100/90-17', 'category' => 'tires-wheels',  'brand' => 'Honda',  'price' => 2100,  'buy_price' => 1700,  'discount_type' => 'Percentage', 'discount_value' => 5,   'stock' => 20],
            ['name' => 'Alloy Wheel Rim 17 inch',     'category' => 'tires-wheels',  'brand' => 'Yamaha', 'price' => 3800,  'buy_price' => 3000,  'discount_type' => 'Taka',       'discount_value' => 0,   'stock' => 8],

            // Lighting
            ['name' => 'LED Headlight H4 6000K',     'category' => 'lighting',      'brand' => 'Honda',  'price' => 750,   'buy_price' => 550,   'discount_type' => 'Percentage', 'discount_value' => 15,  'stock' => 45],
            ['name' => 'Indicator Turn Signal LED',  'category' => 'lighting',      'brand' => 'KTM',    'price' => 480,   'buy_price' => 350,   'discount_type' => 'Taka',       'discount_value' => 50,  'stock' => 60],

            // Accessories
            ['name' => 'Bike Cover Waterproof L',    'category' => 'accessories',   'brand' => 'TVS',    'price' => 650,   'buy_price' => 480,   'discount_type' => 'Taka',       'discount_value' => 0,   'stock' => 35],
            ['name' => 'Handlebar Grip Anti-slip',   'category' => 'accessories',   'brand' => 'Yamaha', 'price' => 220,   'buy_price' => 150,   'discount_type' => 'Percentage', 'discount_value' => 10,  'stock' => 90],
            ['name' => 'Side Mirror Pair Universal', 'category' => 'accessories',   'brand' => 'Suzuki', 'price' => 380,   'buy_price' => 280,   'discount_type' => 'Taka',       'discount_value' => 30,  'stock' => 25],
        ];

        foreach ($products as $i => $prodData) {
            $name = $prodData['name'];
            $slug = Str::slug($name) . '-' . ($i + 1);
            $image = 'default.png';
            if ($prodData['category'] === 'helmets' && $i === 0) $image = 'helmet-premium.png';

            Product::updateOrCreate(['slug' => $slug], [
                'type'            => 'General',
                'slug'            => $slug,
                'name'            => $name,
                'category_id'     => $categoryIds[$prodData['category']] ?? 1,
                'brand_id'        => $brandIds[$prodData['brand']] ?? 0,
                'code'            => 'BNG-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'buy_price'       => $prodData['buy_price'],
                'price'           => $prodData['price'],
                'discount_type'   => $prodData['discount_type'],
                'discount_value'  => $prodData['discount_value'],
                'stock'           => $prodData['stock'],
                'point'           => 0,
                'shipping_in_dhaka'  => 60,
                'shipping_out_dhaka' => 120,
                'description'     => 'High-quality ' . $name . ' for your motorcycle. Genuine parts with manufacturer warranty.',
                'image'           => $image,
                'status'          => 'Active',
                'feature'         => $i < 6 ? 'Yes' : 'No',
                'sort'            => $i + 1,
                'approval_status' => 'approved',
            ]);
        }

        // ─── Sliders ──────────────────────────────────────────────────────
        $sliders = [
            [
                'title'       => 'Ride with the Best',
                'sub_title'   => 'Premium Motorcycle Parts & Accessories',
                'description' => 'FREE SHIPPING ON ORDERS ABOVE ৳1500',
                'image'       => 'default-slider.jpg',
                'status'      => 'Active',
                'category_id' => $categoryIds['helmets'] ?? null,
            ],
            [
                'title'       => 'Engine & Performance',
                'sub_title'   => 'Genuine OEM Parts at Best Prices',
                'description' => 'UP TO 20% OFF ON ENGINE PARTS',
                'image'       => 'slider-engine.jpg',
                'status'      => 'Active',
                'category_id' => $categoryIds['engine-parts'] ?? null,
            ],
            [
                'title'       => 'Gear Up for Adventure',
                'sub_title'   => 'Helmets, Gloves & Riding Gear',
                'description' => 'CASH ON DELIVERY AVAILABLE',
                'image'       => 'slider-adventure.jpg',
                'status'      => 'Active',
                'category_id' => $categoryIds['accessories'] ?? null,
            ],
        ];

        Slider::truncate();
        foreach ($sliders as $sliderData) {
            Slider::create($sliderData);
        }

        $this->command->info('✅ Bongshal test data seeded successfully!');
        $this->command->info('   → Admin:    admin@bookshop.com / password123');
        $this->command->info('   → Customer: user@bongshal.com / password123');
    }
}
