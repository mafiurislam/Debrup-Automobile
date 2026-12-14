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
        $this->get('/about')->assertOk()->assertSee('DEBRUP AUTOMOBILE');
        $this->get('/products')->assertOk()->assertSee($product->name);
        $this->get('/products/' . $product->slug)->assertOk()->assertSee($product->name)->assertSee('Book Now');
        $this->get('/categories')->assertOk()->assertSee($category->name);
        $this->get('/categories/' . $category->slug)->assertOk()->assertSee($category->name);
        $this->get('/gallery')->assertOk();
        $this->get('/booking')->assertOk()->assertSee('Confirm Booking Enquiry');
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
            ->assertSee('Current Offers')
            ->assertSee('Brands We Trust');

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
}
