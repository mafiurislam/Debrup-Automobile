<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DebrupAutomobilePortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_load_successfully(): void
    {
        $product = Product::firstOrFail();
        $category = Category::firstOrFail();

        $this->get('/')->assertOk()->assertSee('DEBRUP')->assertSee('9433053668');
        $this->get('/about')->assertOk()->assertSee('DEBRUP AUTOMOBILE')->assertSee('Welcome to DEBRUP AUTOMOBILE SOLUTION');
        $this->get('/products')->assertOk()->assertSee($product->name);
        $this->get('/products/' . $product->slug)->assertOk()->assertSee($product->name)->assertSee('Book Now');
        $this->get('/categories')->assertOk()->assertSee($category->name);
        $this->get('/categories/' . $category->slug)->assertOk()->assertSee($category->name);
        $this->get('/gallery')->assertOk();
        $this->get('/booking')->assertOk()->assertSee('Choose an Automobile Part for Booking');
        $this->get('/booking?product=' . $product->slug)
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee($product->formatted_price)
            ->assertSee($product->main_image_url)
            ->assertSee('Confirm Booking')
            ->assertDontSee('Reserve Your Automobile Part');
        $this->get('/contact')->assertOk()->assertSee('debrupautomobile@gmail.com');
    }

    public function test_product_search_filter_and_sort(): void
    {
        $this->get('/products?search=Water+Pump&sort=price_asc')
            ->assertOk()
            ->assertSee('Volvo Heavy-Duty Water Pump');

        $this->get('/products?category=brake-suspension-systems&sort=price_desc')
            ->assertOk()
            ->assertSee('Brake');
    }

    public function test_visitor_can_submit_booking_and_view_confirmation(): void
    {
        $product = Product::firstOrFail();

        $response = $this->post('/booking', [
            'product_id' => $product->id,
            'customer_name' => 'Sourav Das',
            'phone' => '9830011223',
            'email' => 'sourav.das@example.com',
            'booking_date' => now()->addDays(3)->toDateString(),
            'quantity' => 2,
            'message' => 'Need urgent delivery in Salt Lake Kolkata.',
        ]);

        $booking = Booking::where('email', 'sourav.das@example.com')->first();
        $this->assertNotNull($booking);
        $this->assertStringStartsWith('DA-', $booking->booking_code);
        $this->assertEquals('Pending', $booking->status);

        $response->assertRedirect(route('booking.confirmation', $booking->booking_code));
        $this->get(route('booking.confirmation', $booking->booking_code))
            ->assertOk()
            ->assertSee($booking->booking_code)
            ->assertSee('Sourav Das');
    }

    public function test_visitor_can_submit_contact_enquiry(): void
    {
        $this->post('/contact', [
            'name' => 'Koushik Roy',
            'email' => 'koushik@example.com',
            'phone' => '9874001122',
            'subject' => 'Fleet AMC Contract',
            'message' => 'We operate 6 Volvo coaches and want an annual maintenance quotation.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'koushik@example.com',
            'subject' => 'Fleet AMC Contract',
        ]);
    }

    public function test_unauthorized_user_cannot_access_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/products')->assertRedirect(route('admin.login'));
        $this->get('/admin/bookings')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_with_requested_credentials(): void
    {
        $this->post('/admin/login', [
            'login' => 'admin12345',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('login');

        $this->post('/admin/login', [
            'login' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('Dashboard Overview');
    }

    public function test_admin_product_creation_enforces_minimum_five_images_and_crud_lifecycle(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin12345')->firstOrFail();
        $category = Category::firstOrFail();

        // 1. Rejects fewer than 5 images
        $threeImages = [
            UploadedFile::fake()->image('p1.jpg', 600, 400),
            UploadedFile::fake()->image('p2.jpg', 600, 400),
            UploadedFile::fake()->image('p3.jpg', 600, 400),
        ];

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Test Brake Cylinder',
                'category_id' => $category->id,
                'short_description' => 'Short test description.',
                'details' => 'Full detailed technical description.',
                'price' => 5400,
                'status' => 'active',
                'images' => $threeImages,
            ])
            ->assertSessionHasErrors('images');

        // 2. Succeeds with 6 images and sets selected featured index
        $sixImages = [];
        for ($i = 1; $i <= 6; $i++) {
            $sixImages[] = UploadedFile::fake()->image("part_{$i}.jpg", 800, 600);
        }

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Volvo Heavy Clutch Kit',
                'category_id' => $category->id,
                'sku' => 'DA-CL-999',
                'vehicle_compatibility' => 'Volvo B9R / B11R',
                'short_description' => 'Heavy duty clutch pressure plate and release bearing kit.',
                'details' => 'Complete OEM clutch kit built for intercity Volvo buses.',
                'price' => 27500,
                'status' => 'active',
                'is_featured' => 1,
                'featured_index' => 2,
                'images' => $sixImages,
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::where('sku', 'DA-CL-999')->with('images')->firstOrFail();
        $this->assertCount(6, $product->images);
        $this->assertNotNull($product->featured_image);
        foreach ($product->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }

        // 3. Public product detail page renders new product
        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Volvo Heavy Clutch Kit')
            ->assertSee('6 Photos');

        // 4. Edit product: prevent dropping below 5 images
        $twoIds = $product->images->take(2)->pluck('id')->toArray();
        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name' => 'Volvo Heavy Clutch Kit Updated',
                'category_id' => $category->id,
                'short_description' => 'Updated short description.',
                'details' => 'Updated details.',
                'price' => 28000,
                'status' => 'active',
                'delete_images' => $twoIds,
            ])
            ->assertSessionHasErrors('new_images');

        // 5. Edit product: valid update removing 1 image (leaving 5) and updating price
        $oneId = [$product->images->last()->id];
        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name' => 'Volvo Heavy Clutch Kit Pro',
                'category_id' => $category->id,
                'short_description' => 'Updated short description.',
                'details' => 'Updated details.',
                'price' => 28500,
                'status' => 'active',
                'delete_images' => $oneId,
            ])
            ->assertRedirect(route('admin.products.edit', $product));

        $product->refresh();
        $this->assertEquals('Volvo Heavy Clutch Kit Pro', $product->name);
        $this->assertCount(5, $product->images);

        // 6. Delete product & verify storage cleanup
        $imagePaths = $product->images->pluck('image_path')->toArray();
        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        foreach ($imagePaths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_admin_can_manage_bookings_and_update_status(): void
    {
        $admin = User::where('username', 'admin12345')->firstOrFail();
        $booking = Booking::firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee($booking->booking_code);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.update-status', $booking), [
                'status' => 'Confirmed',
                'admin_notes' => 'Stock reserved at Kolkata counter.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'Confirmed',
            'admin_notes' => 'Stock reserved at Kolkata counter.',
        ]);
    }

    public function test_homepage_contains_boodmo_sections_contacts_and_language_switcher(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('debrupautomobile.com')
            ->assertSee('9433053668')
            ->assertSee('9432430360')
            ->assertSee('Search by Category')
            ->assertSee('Search by Vehicle Type & Popular Makers')
            ->assertSee('assets/images/makers/volvo.svg')
            ->assertSee('assets/images/makers/tata.svg')
            ->assertSee('vehicle-segment-thumb')
            ->assertDontSee('Brands We Trust')
            ->assertDontSee('OEM & Quality Aftermarket Parts')
            ->assertDontSee('Current Offers & Retail / Wholesale Deals')
            ->assertDontSee('Popular Spare Parts & Assemblies')
            ->assertDontSee('Product & Workshop Gallery')
            ->assertDontSee('About Our Portal')
            ->assertDontSee('Quick Phone / WhatsApp Order');

        $this->get('/language/bn')->assertRedirect();
        $this->get('/')->assertOk()->assertSee('স্পেয়ার পার্টস');

        $this->get('/language/en')->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Search by Category');
    }

    public function test_products_filter_by_vehicle_type_and_maker(): void
    {
        $this->get('/products?vehicle_type=bus&maker=Volvo')
            ->assertOk()
            ->assertSee('Volvo Heavy-Duty Water Pump');

        $this->get('/products?vehicle_type=car')
            ->assertOk();
    }

    public function test_media_and_storage_routes_serve_public_assets(): void
    {
        $this->get('/media/seed/volvo-engine-real.jpg')->assertOk();
        $this->get('/storage/seed/volvo-engine-real.jpg')->assertOk();
        $this->get('/media/../../.env')->assertNotFound();
    }

    public function test_product_card_renders_three_points_quantity_and_uploaded_video(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin12345')->firstOrFail();
        $category = Category::firstOrFail();

        $fiveImages = [];
        for ($i = 1; $i <= 5; $i++) {
            $fiveImages[] = UploadedFile::fake()->create("part_{$i}.jpg", 100, 'image/jpeg');
        }
        $video = UploadedFile::fake()->create('part_demo.mp4', 500, 'video/mp4');

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Volvo Compact Air Compressor',
                'category_id' => $category->id,
                'description_point_1' => 'Genuine Volvo FMX air compressor',
                'description_point_2' => 'High thermal pressure tested',
                'description_point_3' => 'Ready for immediate counter dispatch',
                'details' => 'Full technical specifications for Volvo FMX air compressor.',
                'price' => 31500,
                'stock_quantity' => 17,
                'status' => 'active',
                'is_featured' => 1,
                'images' => $fiveImages,
                'videos' => [$video],
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Volvo Compact Air Compressor')
            ->with(['images', 'videos'])
            ->firstOrFail();

        $this->assertEquals(17, $product->stock_quantity);
        $this->assertCount(1, $product->videos);
        Storage::disk('public')->assertExists($product->videos->first()->video_path);

        $this->get('/')
            ->assertOk()
            ->assertSee('col-lg-4 col-md-6 col-6')
            ->assertSee('seed/debrup-logo.png')
            ->assertDontSee('class="brand-title"')
            ->assertDontSee('class="brand-subtitle"')
            ->assertSee('Volvo Compact Air Compressor')
            ->assertSee('Genuine Volvo FMX air compressor')
            ->assertSee('High thermal pressure tested')
            ->assertSee('Ready for immediate counter dispatch')
            ->assertSee('Qty: 17')
            ->assertSee('data-product-slider')
            ->assertSee('data-slide-prev')
            ->assertSee('data-slide-next')
            ->assertSee('data-hero-parts-slider')
            ->assertSee('hero-single-part-fader')
            ->assertDontSee('hero-parts-showcase')
            ->assertSee('col-xl-3 col-lg-4 col-md-6 col-6')
            ->assertSee('d-none d-md-flex')
            ->assertSee('d-grid gap-1')
            ->assertSee($product->videos->first()->video_url);

        $this->get('/products')
            ->assertOk()
            ->assertDontSee('banner-parts-marquee-track')
            ->assertSee('col-xl-3 col-lg-4 col-md-6 col-6')
            ->assertSee('d-none d-md-flex')
            ->assertSee('d-grid gap-1');

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Available (17 Units)')
            ->assertSee($product->videos->first()->video_url)
            ->assertDontSee('Full Product Details')
            ->assertDontSee('Product Image Gallery')
            ->assertDontSee('Related Products')
            ->assertDontSee('More Automobile Parts');

        // Delete video during update and verify cleanup
        $videoId = $product->videos->first()->id;
        $videoPath = $product->videos->first()->video_path;

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name' => 'Volvo Compact Air Compressor',
                'category_id' => $category->id,
                'description_point_1' => 'Genuine Volvo FMX air compressor',
                'description_point_2' => 'High thermal pressure tested',
                'description_point_3' => 'Ready for immediate counter dispatch',
                'details' => 'Full technical specifications.',
                'price' => 31500,
                'stock_quantity' => 12,
                'status' => 'active',
                'delete_videos' => [$videoId],
            ])
            ->assertRedirect(route('admin.products.edit', $product));

        $product->refresh();
        $this->assertEquals(12, $product->stock_quantity);
        $this->assertCount(0, $product->videos);
        Storage::disk('public')->assertMissing($videoPath);
    }

    public function test_admin_can_configure_social_media_links_and_they_render_on_website(): void
    {
        $admin = User::where('username', 'admin12345')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'site_name' => 'DEBRUP AUTOMOBILE SOLUTION',
                'site_short_name' => 'DEBRUP AUTOMOBILE',
                'email' => 'debrupautomobile@gmail.com',
                'phone' => '9433053668',
                'whatsapp_number' => '919433053668',
                'facebook_url' => 'facebook.com/debrupauto',
                'instagram_url' => 'https://instagram.com/debrupauto',
                'youtube_url' => 'youtube.com/@debrupauto',
                'twitter_url' => 'x.com/debrupauto',
                'linkedin_url' => 'https://linkedin.com/company/debrupauto',
            ])
            ->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('https://facebook.com/debrupauto')
            ->assertSee('https://instagram.com/debrupauto')
            ->assertSee('https://youtube.com/@debrupauto')
            ->assertSee('https://x.com/debrupauto')
            ->assertSee('https://linkedin.com/company/debrupauto');

        $this->get('/contact')
            ->assertOk()
            ->assertSee('https://facebook.com/debrupauto')
            ->assertSee('https://instagram.com/debrupauto')
            ->assertSee('https://youtube.com/@debrupauto')
            ->assertSee('https://x.com/debrupauto')
            ->assertSee('https://linkedin.com/company/debrupauto');
    }

    public function test_admin_page_editor_loads_all_pages_and_saves_section_updates(): void
    {
        $admin = User::where('username', 'admin12345')->firstOrFail();

        foreach (['header-footer', 'home', 'about', 'products', 'categories', 'gallery', 'booking-contact'] as $pageSlug) {
            $this->actingAs($admin)
                ->get(route('admin.pages.edit', $pageSlug))
                ->assertOk()
                ->assertSee('All Website Pages');
        }

        $this->actingAs($admin)
            ->post(route('admin.pages.update', 'home'), [
                'settings' => [
                    'home_cat_title' => 'Custom Spare Categories Title',
                    'why_1_title' => 'Custom Volvo & Multi-Brand Experts',
                ],
            ])
            ->assertRedirect(route('admin.pages.edit', 'home'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Custom Spare Categories Title')
            ->assertSee('Custom Volvo & Multi-Brand Experts');

        $this->actingAs($admin)
            ->post(route('admin.pages.update', 'about'), [
                'settings' => [
                    'about_banner_title' => 'Custom About Banner Heading',
                    'about_expertise_title' => 'Custom Expertise Title',
                ],
            ])
            ->assertRedirect(route('admin.pages.edit', 'about'));

        $this->get('/about')
            ->assertOk()
            ->assertSee('Custom About Banner Heading')
            ->assertSee('Custom Expertise Title');
    }
}
