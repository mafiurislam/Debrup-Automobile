<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Account (Username: admin12345 | Password: admin123)
        User::updateOrCreate(
            ['username' => 'admin12345'],
            [
                'name' => 'Debrup Automobile Admin',
                'email' => 'debrupautomobile@gmail.com',
                'is_admin' => true,
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Website Settings
        foreach (Setting::defaults() as $key => $value) {
            $group = match (true) {
                str_starts_with($key, 'about_') => 'about',
                str_starts_with($key, 'footer_') || str_ends_with($key, '_url') => 'footer',
                in_array($key, ['email', 'phone', 'whatsapp_number', 'call_number', 'counter_number', 'address', 'gst_number', 'working_hours'], true) => 'contact',
                default => 'general',
            };

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
        }

        // 3. Homepage Hero Banners
        $banners = [
            [
                'title' => 'Discover Your Perfect Automobile Parts',
                'subtitle' => 'Explore Our Premium Collection of Genuine Volvo & Multi-Brand Spare Parts in Kolkata',
                'badge_text' => 'ALL MODELS • ALL PARTS • ALL REPAIRS',
                'image' => 'seed/hero-bus-highway.jpg',
                'primary_button_text' => 'Explore Products',
                'primary_button_url' => '/products',
                'secondary_button_text' => 'Contact Us',
                'secondary_button_url' => '/contact',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Genuine Engine, Brake & Turbo Assemblies',
                'subtitle' => 'OEM-Grade Mechanical, Electrical & AC Components Backed by Expert Technical Support',
                'badge_text' => 'GST VERIFIED • KOLKATA 700091',
                'image' => 'seed/hero-engine-studio.jpg',
                'primary_button_text' => 'Browse Spare Parts',
                'primary_button_url' => '/products',
                'secondary_button_text' => 'Book an Enquiry',
                'secondary_button_url' => '/booking',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'From Volvo Fleets to Everyday Compacts',
                'subtitle' => 'Contract-Based Fleet Maintenance, Heavy Commercial Spares & Express Parts Counter',
                'badge_text' => 'TRUSTED FLEET PARTNER',
                'image' => 'seed/hero-truck-fleet.jpg',
                'primary_button_text' => 'View Categories',
                'primary_button_url' => '/categories',
                'secondary_button_text' => 'Call Counter Now',
                'secondary_button_url' => '/contact',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $bannerData) {
            Banner::updateOrCreate(['title' => $bannerData['title']], $bannerData);
        }

        // 4. Categories
        $categoriesData = [
            [
                'name' => 'Engine Parts & Overhaul',
                'slug' => 'engine-parts-overhaul',
                'description' => 'Complete diesel & petrol engine assemblies, coolant pumps, pistons, timing kits, and overhaul gaskets.',
                'image' => 'seed/volvo-engine-real.jpg',
                'icon' => 'fa-solid fa-gears',
                'sort_order' => 1,
            ],
            [
                'name' => 'Volvo Bus & Truck Spares',
                'slug' => 'volvo-bus-truck-spares',
                'description' => 'Heavy commercial Volvo B7R, B9R, B11R, FM & FH series genuine spare parts and drivetrain assemblies.',
                'image' => 'seed/hero-truck-fleet.jpg',
                'icon' => 'fa-solid fa-truck-front',
                'sort_order' => 2,
            ],
            [
                'name' => 'Brake & Suspension Systems',
                'slug' => 'brake-suspension-systems',
                'description' => 'High-thermal disc rotors, air brake chambers, ceramic pads, shock absorbers, and air suspension bellows.',
                'image' => 'seed/part-brake-1.jpg',
                'icon' => 'fa-solid fa-compact-disc',
                'sort_order' => 3,
            ],
            [
                'name' => 'Electrical & Diagnostics',
                'slug' => 'electrical-diagnostics',
                'description' => 'High-output alternators, starter motors, ECU sensors, wiring harnesses, and diagnostic modules.',
                'image' => 'seed/part-electrical-1.jpg',
                'icon' => 'fa-solid fa-car-battery',
                'sort_order' => 4,
            ],
            [
                'name' => 'AC Service & Cooling Parts',
                'slug' => 'ac-service-cooling-parts',
                'description' => 'Heavy-duty bus & car AC compressors, condensers, radiator cores, blower motors, and expansion valves.',
                'image' => 'seed/part-ac-cooling-1.jpg',
                'icon' => 'fa-solid fa-snowflake',
                'sort_order' => 5,
            ],
            [
                'name' => 'Bodywork & Fleet Maintenance',
                'slug' => 'bodywork-fleet-maintenance',
                'description' => 'LED headlamps, aerodynamic side mirrors, bumper panels, service filter packs, and fleet care kits.',
                'image' => 'seed/part-body-1.jpg',
                'icon' => 'fa-solid fa-shield-halved',
                'sort_order' => 6,
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $cat) {
            $category = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
            $categoryMap[$cat['slug']] = $category->id;
        }

        // 5. Products (Each with >= 5 real staged images!)
        $productsData = [
            [
                'category_slug' => 'engine-parts-overhaul',
                'name' => 'Volvo Heavy-Duty Water Pump & Drive Pulley Assembly',
                'slug' => 'volvo-heavy-duty-water-pump-pulley-assembly',
                'sku' => 'DA-VLV-WP101',
                'vehicle_compatibility' => 'Volvo B7R / B9R / B11R Bus & FH / FM Series Trucks',
                'short_description' => 'OEM-grade heavy-duty coolant water pump, multi-rib idler pulley, and reinforced hose assembly engineered for high-mileage Volvo diesel engines.',
                'description_point_1' => 'OEM Volvo B7R / B9R / B11R fitment',
                'description_point_2' => 'Corrosion-resistant high-tensile impeller',
                'description_point_3' => 'Sealed pulley & flange bolts included',
                'stock_quantity' => 14,
                'details' => "Engineered for continuous long-haul commercial operation under Indian highway conditions, this Volvo Heavy-Duty Water Pump & Drive Pulley Assembly delivers optimal thermal regulation and zero-leak coolant circulation.\n\nKey Technical Highlights:\n• Precision-cast high-tensile housing with corrosion-resistant impeller\n• Heavy-duty sealed bearing idler pulley & multi-groove serpentine belt compatibility\n• Direct OEM bolt-on fitment with factory-grade O-rings and flange bolts included\n• Pressure-tested to withstand extreme thermal cycling on Volvo D7, D9, D11 & D13 engines\n• Supported with expert installation guidance at DEBRUP AUTOMOBILE SOLUTION, Kolkata-700091.",
                'price' => 18500.00,
                'is_featured' => true,
                'is_popular' => true,
                'images' => [
                    'seed/volvo-engine-real.jpg',
                    'seed/part-engine-1.jpg',
                    'seed/hero-engine-studio.jpg',
                    'seed/part-workshop-1.jpg',
                    'seed/part-turbo-1.jpg',
                    'seed/part-workshop-2.jpg',
                ],
            ],
            [
                'category_slug' => 'volvo-bus-truck-spares',
                'name' => 'Volvo Multi-Axle Turbocharger & Intercooler Boost Kit',
                'slug' => 'volvo-multi-axle-turbocharger-intercooler-kit',
                'sku' => 'DA-VLV-TB204',
                'vehicle_compatibility' => 'Volvo B9R / B11R Luxury Coach & FMX Tippers',
                'short_description' => 'High-efficiency dynamically balanced turbocharger unit designed for maximum torque output, lower fuel burn, and sustained highway reliability.',
                'description_point_1' => 'VSR balanced billet compressor wheel',
                'description_point_2' => 'Fits Volvo B9R / B11R & FMX Tippers',
                'description_point_3' => 'Complete gasket & clamp kit included',
                'stock_quantity' => 8,
                'details' => "Restore peak horsepower and fuel economy to your Volvo commercial fleet with our Genuine-Spec Turbocharger & Boost Assembly.\n\nKey Technical Highlights:\n• High-speed VSR balanced billet compressor wheel for crisp throttle response\n• High-nickel ductile iron turbine housing resistant to exhaust thermal cracking\n• Complete mounting gasket kit, oil feed banjo washers, and stainless clamps\n• Ideal for intercity luxury coaches and heavy freight haulers\n• Available for immediate counter pickup or dispatch across West Bengal & Eastern India.",
                'price' => 42900.00,
                'is_featured' => true,
                'is_popular' => true,
                'images' => [
                    'seed/part-turbo-1.jpg',
                    'seed/hero-truck-fleet.jpg',
                    'seed/volvo-engine-real.jpg',
                    'seed/part-engine-1.jpg',
                    'seed/part-fleet-1.jpg',
                ],
            ],
            [
                'category_slug' => 'brake-suspension-systems',
                'name' => 'Ventilated Disc Brake Rotor & Ceramic Pad Set (Heavy Duty)',
                'slug' => 'ventilated-disc-brake-rotor-ceramic-pad-set',
                'sku' => 'DA-BRK-309',
                'vehicle_compatibility' => 'Volvo Commercial Axles, SUVs & Premium Passenger Cars',
                'short_description' => 'High-carbon ventilated brake rotors paired with low-dust ceramic friction pads for fade-free braking power in city and highway traffic.',
                'description_point_1' => 'Mill-balanced ventilated cast-iron discs',
                'description_point_2' => 'Low-dust quiet ceramic brake pads',
                'description_point_3' => 'Anti-corrosion zinc-coated rotor hats',
                'stock_quantity' => 25,
                'details' => "Safety starts with uncompromised stopping power. Our Heavy-Duty Ventilated Disc Brake Rotor & Ceramic Pad Set is engineered for superior heat dissipation and extended pad life.\n\nKey Technical Highlights:\n• Precision mill-balanced cast-iron ventilated discs to eliminate steering vibration\n• Copper-free ceramic friction compound for quiet, clean, high-bite braking\n• Anti-corrosion zinc-coated rotor hats and hardware shims included\n• Tested for wet-weather reliability and steep gradient descents\n• Professional brake bleeding and caliper inspection available at our Kolkata workshop.",
                'price' => 9450.00,
                'is_featured' => true,
                'is_popular' => true,
                'images' => [
                    'seed/part-brake-1.jpg',
                    'seed/part-brake-2.jpg',
                    'seed/part-suspension-1.jpg',
                    'seed/part-workshop-1.jpg',
                    'seed/part-workshop-2.jpg',
                ],
            ],
            [
                'category_slug' => 'electrical-diagnostics',
                'name' => '24V / 12V High-Output Brushless Alternator & Regulator Unit',
                'slug' => 'high-output-brushless-alternator-regulator-unit',
                'sku' => 'DA-ELC-412',
                'vehicle_compatibility' => 'Volvo Bus, Commercial Trucks, Sedans & Compact Cars',
                'short_description' => 'Heavy-duty copper-wound alternator assembly with integrated smart voltage regulator for stable battery charging under full AC and lighting load.',
                'description_point_1' => '100% pure copper stator windings',
                'description_point_2' => 'Integrated smart voltage regulator',
                'description_point_3' => 'Bench load-tested for Bus, Truck & Car',
                'stock_quantity' => 11,
                'details' => "Keep every onboard electrical system, ECU module, and high-capacity coach AC running seamlessly with our High-Output Alternator Assembly.\n\nKey Technical Highlights:\n• 100% pure copper stator windings with high-temp varnish insulation\n• Precision solid-state voltage regulator preventing battery overcharging\n• Sealed high-RPM bearings built for dusty and humid coastal environments\n• Bench load-tested prior to dispatch with full compatibility verification\n• Computerized electrical diagnostics support available at DEBRUP AUTOMOBILE SOLUTION.",
                'price' => 14200.00,
                'is_featured' => true,
                'is_popular' => false,
                'images' => [
                    'seed/part-electrical-1.jpg',
                    'seed/hero-engine-studio.jpg',
                    'seed/part-workshop-2.jpg',
                    'seed/volvo-engine-real.jpg',
                    'seed/part-engine-2.jpg',
                ],
            ],
            [
                'category_slug' => 'ac-service-cooling-parts',
                'name' => 'Heavy-Duty AC Compressor & Dual-Core Condenser Package',
                'slug' => 'heavy-duty-ac-compressor-condenser-package',
                'sku' => 'DA-ACS-518',
                'vehicle_compatibility' => 'Luxury Buses, SUVs, Sedans & Commercial Cabins',
                'short_description' => 'Rapid-cooling multi-piston AC compressor paired with parallel-flow aluminum condenser engineered for peak Kolkata summer temperatures.',
                'description_point_1' => 'Low-vibration multi-piston compressor',
                'description_point_2' => 'Brazed aluminum parallel-flow condenser',
                'description_point_3' => 'Pre-charged R134a compatible unit',
                'stock_quantity' => 9,
                'details' => "Beat extreme summer heat with instant cabin cooling. Designed for both passenger vehicles and high-capacity commercial cabins, this AC Compressor & Condenser Package delivers dependable thermal efficiency.\n\nKey Technical Highlights:\n• Multi-piston low-vibration swashplate compressor with magnetic clutch\n• High-efficiency brazed aluminum micro-channel condenser core\n• Pre-charged with OEM-grade PAG lubricant and leak-tested with nitrogen\n• Compatible with R134a refrigerant standards\n• Full AC gas recharge, flushing, and coil cleaning offered by our specialists.",
                'price' => 21800.00,
                'is_featured' => true,
                'is_popular' => true,
                'images' => [
                    'seed/part-ac-cooling-1.jpg',
                    'seed/part-engine-2.jpg',
                    'seed/part-body-1.jpg',
                    'seed/part-workshop-1.jpg',
                    'seed/hero-bus-highway.jpg',
                ],
            ],
            [
                'category_slug' => 'engine-parts-overhaul',
                'name' => 'Complete Diesel Engine Overhaul Kit (Pistons, Liners & Seals)',
                'slug' => 'complete-diesel-engine-overhaul-kit',
                'sku' => 'DA-ENG-602',
                'vehicle_compatibility' => 'Volvo Heavy Diesel, Tata, Ashok Leyland & Multi-Brand SUVs',
                'short_description' => 'All-in-one major engine rebuild kit including forged pistons, honed cylinder liners, piston ring sets, main/con-rod bearings, and full gasket kit.',
                'description_point_1' => 'Forged aluminum pistons & cylinder liners',
                'description_point_2' => 'Complete MLS head & sump gasket set',
                'description_point_3' => 'Tri-metal main & con-rod bearings',
                'stock_quantity' => 6,
                'details' => "Everything needed for a factory-standard engine overhaul in one precision-matched box. Every tolerance is checked for optimal compression, minimal oil consumption, and long service intervals.\n\nKey Technical Highlights:\n• High-silicon aluminum alloy pistons with hard-anodized ring grooves\n• Centrifugally cast wet/dry cylinder liners with cross-hatch finish\n• Complete MLS head gasket, valve stem seals, crankshaft oil seals, and sump gaskets\n• Heavy-duty tri-metal main & connecting rod bearing shells\n• Backed by DEBRUP AUTOMOBILE SOLUTION engine overhaul technicians.",
                'price' => 36500.00,
                'is_featured' => true,
                'is_popular' => true,
                'images' => [
                    'seed/part-engine-1.jpg',
                    'seed/volvo-engine-real.jpg',
                    'seed/hero-engine-studio.jpg',
                    'seed/part-turbo-1.jpg',
                    'seed/part-workshop-1.jpg',
                ],
            ],
            [
                'category_slug' => 'brake-suspension-systems',
                'name' => 'Heavy-Duty Air Suspension Bellow & Shock Absorber Kit',
                'slug' => 'heavy-duty-air-suspension-bellow-shock-kit',
                'sku' => 'DA-SUS-705',
                'vehicle_compatibility' => 'Volvo Multi-Axle Coaches, Heavy Trucks & Premium SUVs',
                'short_description' => 'Reinforced multi-ply rubber air spring bellows and gas-charged hydraulic dampers built for smooth passenger ride comfort on rough roads.',
                'description_point_1' => 'Multi-ply cord-reinforced air bellow',
                'description_point_2' => 'Gas-charged hydraulic shock damper',
                'description_point_3' => 'Weatherproof monsoon corrosion shield',
                'stock_quantity' => 18,
                'details' => "Deliver vibration-free highway comfort and stable axle load distribution with our Heavy-Duty Air Suspension & Damper Kit.\n\nKey Technical Highlights:\n• Multi-layer cord-reinforced natural rubber air bellow with high burst resistance\n• Chrome-plated piston rod shock absorber with multi-stage valving\n• Reduces chassis fatigue, tire wear, and cabin noise\n• Weatherproof corrosion protection for monsoon durability\n• Fast replacement service available at our Kolkata bay.",
                'price' => 15900.00,
                'is_featured' => false,
                'is_popular' => true,
                'images' => [
                    'seed/part-suspension-1.jpg',
                    'seed/part-brake-2.jpg',
                    'seed/hero-bus-highway.jpg',
                    'seed/part-brake-1.jpg',
                    'seed/part-fleet-1.jpg',
                ],
            ],
            [
                'category_slug' => 'bodywork-fleet-maintenance',
                'name' => 'Fleet Annual Preventive Maintenance Filter & Fluid Pack',
                'slug' => 'fleet-preventive-maintenance-filter-pack',
                'sku' => 'DA-FLT-811',
                'vehicle_compatibility' => 'Volvo Fleets, Commercial Buses, Logistics Trucks & All Cars',
                'short_description' => 'Comprehensive genuine maintenance service bundle with dual oil filters, fuel water separator, heavy-duty air filter, and coolant concentrate.',
                'description_point_1' => 'Dual synthetic oil & primary fuel filters',
                'description_point_2' => 'CRDI water separator & air filter pack',
                'description_point_3' => 'Ideal for Retail & Wholesale fleet AMC',
                'stock_quantity' => 30,
                'details' => "Maximize fleet uptime and eliminate unexpected highway breakdowns with our Genuine Fleet Preventive Maintenance Pack.\n\nKey Technical Highlights:\n• High-capacity pleated synthetic oil & primary/secondary fuel filters\n• Water separator cartridge protecting high-pressure CRDI injectors\n• Dual-stage heavy-duty air filter element for high-dust routes\n• Ideal for contract-based fleet maintenance accounts\n• Bulk fleet pricing and monthly AMC contracts available on enquiry.",
                'price' => 7800.00,
                'is_featured' => false,
                'is_popular' => true,
                'images' => [
                    'seed/part-fleet-1.jpg',
                    'seed/debrup-brand-banner.jpg',
                    'seed/part-body-1.jpg',
                    'seed/part-workshop-2.jpg',
                    'seed/hero-truck-fleet.jpg',
                ],
            ],
        ];

        $seededProducts = [];
        foreach ($productsData as $item) {
            $images = $item['images'];
            $categoryId = $categoryMap[$item['category_slug']];

            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'sku' => $item['sku'],
                    'vehicle_compatibility' => $item['vehicle_compatibility'],
                    'short_description' => $item['short_description'],
                    'description_point_1' => $item['description_point_1'],
                    'description_point_2' => $item['description_point_2'],
                    'description_point_3' => $item['description_point_3'],
                    'details' => $item['details'],
                    'price' => $item['price'],
                    'stock_quantity' => $item['stock_quantity'],
                    'featured_image' => $images[0],
                    'status' => 'active',
                    'is_featured' => $item['is_featured'],
                    'is_popular' => $item['is_popular'],
                    'views_count' => rand(45, 290),
                ]
            );

            $product->images()->delete();
            foreach ($images as $index => $imgPath) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imgPath,
                    'is_featured' => $index === 0,
                    'sort_order' => $index + 1,
                ]);
            }

            $seededProducts[] = $product;
        }

        // 6. Gallery Items
        $galleryItems = [
            [
                'title' => 'DEBRUP AUTOMOBILE SOLUTION — Kolkata Showroom & Counter',
                'category_label' => 'Brand & Hub',
                'image' => 'seed/debrup-brand-banner.jpg',
                'caption' => 'Your complete auto care & genuine spare parts destination in Kolkata-700091.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Volvo Heavy Commercial Engine Bay Inspection',
                'category_label' => 'Volvo Engine',
                'image' => 'seed/volvo-engine-real.jpg',
                'caption' => 'Real on-site inspection of Volvo coolant pump, belt drive, and pulley system in Kolkata.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Luxury Intercity Volvo Coach Fleet Support',
                'category_label' => 'Volvo Fleet',
                'image' => 'seed/hero-bus-highway.jpg',
                'caption' => 'Contract-based fleet maintenance and genuine parts supply for intercity buses.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Heavy Commercial Freight Truck Spares',
                'category_label' => 'Commercial Trucks',
                'image' => 'seed/hero-truck-fleet.jpg',
                'caption' => 'Genuine drivetrain, turbo, brake, and electrical parts for heavy trucks.',
                'sort_order' => 4,
            ],
            [
                'title' => 'Precision Engine Overhaul & Mechanical Bay',
                'category_label' => 'Workshop',
                'image' => 'seed/part-workshop-1.jpg',
                'caption' => 'Skilled technicians delivering factory-grade engine rebuilds and mechanical repairs.',
                'sort_order' => 5,
            ],
            [
                'title' => 'High-Performance Disc Brake & Caliper Assembly',
                'category_label' => 'Brakes & Safety',
                'image' => 'seed/part-brake-1.jpg',
                'caption' => 'Genuine ventilated brake rotors, ceramic pads, and air-brake spares.',
                'sort_order' => 6,
            ],
            [
                'title' => 'Computerized Electrical Diagnostics & AC Care',
                'category_label' => 'Diagnostics',
                'image' => 'seed/part-workshop-2.jpg',
                'caption' => 'Advanced scanning tools, alternators, wiring, and high-capacity AC servicing.',
                'sort_order' => 7,
            ],
            [
                'title' => 'Multi-Brand Car & SUV Genuine Spares Counter',
                'category_label' => 'Car Spares',
                'image' => 'seed/part-body-1.jpg',
                'caption' => 'From Volvo to everyday compacts — quality genuine spares ready at our counter.',
                'sort_order' => 8,
            ],
        ];

        foreach ($galleryItems as $g) {
            Gallery::updateOrCreate(['title' => $g['title']], array_merge($g, ['is_active' => true]));
        }

        // 7. Sample Bookings (Only if empty so re-seeding doesn't duplicate)
        if (Booking::count() === 0 && count($seededProducts) >= 3) {
            Booking::create([
                'booking_code' => 'DA-20261207-1001',
                'product_id' => $seededProducts[0]->id,
                'product_name' => $seededProducts[0]->name,
                'product_price' => $seededProducts[0]->price,
                'customer_name' => 'Subhajit Chatterjee',
                'phone' => '9830145210',
                'email' => 'subhajit.fleet@example.com',
                'booking_date' => now()->addDays(2)->toDateString(),
                'quantity' => 2,
                'message' => 'Need 2 sets for Volvo B9R coaches operating on Kolkata-Siliguri route. Please confirm counter availability.',
                'status' => 'Pending',
            ]);

            Booking::create([
                'booking_code' => 'DA-20261207-1002',
                'product_id' => $seededProducts[2]->id,
                'product_name' => $seededProducts[2]->name,
                'product_price' => $seededProducts[2]->price,
                'customer_name' => 'Arindam Sen',
                'phone' => '9831267890',
                'email' => 'arindam.sen@example.com',
                'booking_date' => now()->addDays(1)->toDateString(),
                'quantity' => 1,
                'message' => 'Looking for front and rear disc brake rotor + ceramic pad fitment this Saturday.',
                'status' => 'Confirmed',
            ]);

            Booking::create([
                'booking_code' => 'DA-20261207-1003',
                'product_id' => $seededProducts[4]->id,
                'product_name' => $seededProducts[4]->name,
                'product_price' => $seededProducts[4]->price,
                'customer_name' => 'Ritesh Agarwal',
                'phone' => '9007123456',
                'email' => 'ritesh.logistics@example.com',
                'booking_date' => now()->subDays(1)->toDateString(),
                'quantity' => 1,
                'message' => 'AC compressor replacement and full gas recharge required for fleet vehicle.',
                'status' => 'Completed',
            ]);
        }
    }
}
