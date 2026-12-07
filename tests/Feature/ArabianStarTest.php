<?php

namespace Tests\Feature;

use App\Models\AirportTransferZone;
use App\Models\ContactMessage;
use App\Models\Driver;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\TourPackage;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WebsiteSetting;
use Database\Seeders\ArabianStarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArabianStarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ArabianStarSeeder::class);
    }

    public function test_root_redirects_to_arabic_homepage(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/ar');
    }

    public function test_all_english_and_arabic_public_pages_render_with_proper_direction(): void
    {
        $paths = [
            '',
            '/packages',
            '/packages/ubud-highlights-day-tour',
            '/cars',
            '/gallery',
            '/about',
            '/airport-transfer',
            '/how-to-book',
            '/contact',
        ];

        foreach ($paths as $path) {
            $en = $this->get('/en' . $path);
            $en->assertStatus(200);
            $en->assertSee('lang="en"', false);
            $en->assertSee('dir="ltr"', false);

            $ar = $this->get('/ar' . $path);
            $ar->assertStatus(200);
            $ar->assertSee('lang="ar"', false);
            $ar->assertSee('dir="rtl"', false);
        }
    }

    public function test_language_switcher_preserves_current_route_and_query(): void
    {
        $response = $this->get('/en/packages?category=bali_full_day');
        $response->assertStatus(200);
        $response->assertSee('/ar/packages?category=bali_full_day', false);
    }

    public function test_packages_filtering_sorting_and_empty_state(): void
    {
        $filtered = $this->get('/en/packages?category=nusa_penida&sort=price_asc');
        $filtered->assertStatus(200);
        $filtered->assertSee('Nusa Penida West Tour');
        $filtered->assertDontSee('Ubud Highlights Day Tour');

        $empty = $this->get('/en/packages?q=nonexistent-tour-xyz');
        $empty->assertStatus(200);
        $empty->assertSee('No matching packages found');
    }

    public function test_package_detail_renders_whatsapp_booking_link(): void
    {
        $response = $this->get('/en/packages/ubud-highlights-day-tour');
        $response->assertStatus(200);
        $response->assertSee('Ubud Highlights Day Tour');
        $response->assertSee('https://wa.me/6281238836262?text=', false);
        $response->assertSee('Arabianstarbali@gmail.com');
        $response->assertSee('+6281238836262');
        $response->assertSee('Tegallalang Rice Terrace');
    }

    public function test_cars_page_lists_all_seven_client_vehicles_and_prices(): void
    {
        $response = $this->get('/en/cars');
        $response->assertStatus(200);
        foreach ([
            'Avanza / Xenia Facelift',
            'Suzuki XL7',
            'Toyota Innova Reborn',
            'Toyota Innova Zenix',
            'Toyota Hiace Commuter',
            'Toyota Hiace Premio',
            'Toyota Alphard',
            '$35',
            '$50',
            '$60',
            '$75',
            '$90',
            '$150',
        ] as $expected) {
            $response->assertSee($expected);
        }
    }

    public function test_reviews_placeholder_never_shows_fabricated_testimonials(): void
    {
        $en = $this->get('/en');
        $en->assertSee('Customer review will be displayed here');
        $en->assertSee('Our Team Drivers');
        $en->assertSee('images/drivers/driver-lead.jpg');
        $en->assertSee('images/drivers/driver-5.jpg');
        $en->assertDontSee('BOOK DIRECT');

        $ar = $this->get('/ar');
        $ar->assertSee('سيتم عرض تقييمات العملاء هنا');
        $ar->assertSee('فريق السائقين لدينا');
        $ar->assertSee('images/drivers/driver-lead.jpg');
    }

    public function test_contact_form_validates_and_saves_message(): void
    {
        $invalid = $this->post('/en/contact', []);
        $invalid->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $valid = $this->post('/en/contact', [
            'name' => 'Tariq Al Mansoor',
            'email' => 'tariq@example.com',
            'phone' => '+971500000000',
            'subject' => 'Family Bali Itinerary',
            'message' => 'Looking for a 4-day private car with driver in July.',
        ]);
        $valid->assertRedirect();
        $valid->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'tariq@example.com',
            'subject' => 'Family Bali Itinerary',
            'locale' => 'en',
        ]);
    }

    public function test_sitemap_xml_returns_valid_response(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('/en/packages/ubud-highlights-day-tour', false);
        $response->assertSee('/ar/packages/ubud-highlights-day-tour', false);
    }

    public function test_currency_defaults_to_usd_in_en_and_ar_and_supports_switching(): void
    {
        $enHome = $this->get('/en');
        $enHome->assertStatus(200);
        $enHome->assertSee('$47'); // 750,000 IDR / 16,000

        $arHome = $this->get('/ar');
        $arHome->assertStatus(200);
        $arHome->assertSee('47 دولار');

        $this->from('/en/cars')->get('/currency/SAR')->assertRedirect('/en/cars');
        $this->get('/en/cars')->assertSee('SAR ');

        $this->from('/ar/cars')->get('/currency/IDR')->assertRedirect('/ar/cars');
        $this->get('/ar/cars')->assertSee('560,000 روبية');
    }

    public function test_admin_authentication_and_crud_operations(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::where('email', 'admin@arabianstarbali.example')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Dashboard Overview');

        $pkg = TourPackage::firstOrFail();
        $initialActive = $pkg->is_active;

        $this->actingAs($admin)
            ->patch("/admin/packages/{$pkg->id}/toggle-active")
            ->assertRedirect();

        $this->assertNotEquals($initialActive, $pkg->fresh()->is_active);

        $vehicle = Vehicle::firstOrFail();
        $this->actingAs($admin)
            ->patch("/admin/vehicles/{$vehicle->id}/toggle-active")
            ->assertRedirect();
        $this->assertFalse($vehicle->fresh()->is_active);

        $this->actingAs($admin)
            ->put('/admin/settings', [
                'settings' => [
                    'whatsapp_number' => ['en' => '6281234567890'],
                    'whatsapp_display' => ['en' => '+62 812-3456-7890', 'ar' => '+62 812-3456-7890'],
                ],
                'whatsapp_is_placeholder' => '0',
            ])
            ->assertRedirect();

        $this->assertEquals('6281234567890', WebsiteSetting::val('whatsapp_number', 'en'));
    }

    public function test_admin_full_crud_for_all_resources(): void
    {
        $admin = User::where('email', 'admin@arabianstarbali.example')->firstOrFail();

        // 1. Tour Packages CRUD
        $this->actingAs($admin)->get('/admin/packages')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/packages/create')->assertStatus(200);

        $this->actingAs($admin)->post('/admin/packages', [
            'category' => 'bali_full_day',
            'title_en' => 'QA Test Ubud Retreat',
            'title_ar' => 'جولة اختبار أوبود',
            'duration_en' => '8 Hours',
            'duration_ar' => '8 ساعات',
            'duration_hours' => 8,
            'destinations_en' => 'Ubud Palace, Tegenungan Waterfall',
            'destinations_ar' => 'قصر أوبود، شلال تيجينونجان',
            'description_en' => 'Private test tour itinerary.',
            'description_ar' => 'برنامج جولة اختبارية خاصة.',
            'price_idr' => 650000,
            'main_image' => 'images/packages/ubud-highlights.jpg',
            'is_active' => '1',
            'is_popular' => '1',
            'sort_order' => 99,
        ])->assertRedirect(route('admin.packages.index'));

        $pkg = TourPackage::where('title_en', 'QA Test Ubud Retreat')->firstOrFail();
        $this->actingAs($admin)->get("/admin/packages/{$pkg->id}/edit")->assertStatus(200);

        $this->actingAs($admin)->put("/admin/packages/{$pkg->id}", [
            'category' => 'bali_full_day',
            'title_en' => 'QA Test Ubud Updated',
            'title_ar' => 'جولة اختبار محدثة',
            'duration_en' => '10 Hours',
            'duration_ar' => '10 ساعات',
            'duration_hours' => 10,
            'destinations_en' => 'Ubud Palace',
            'destinations_ar' => 'قصر أوبود',
            'description_en' => 'Updated test description.',
            'description_ar' => 'وصف اختباري محدث.',
            'price_idr' => 700000,
            'is_active' => '1',
        ])->assertRedirect(route('admin.packages.index'));
        $this->assertEquals('QA Test Ubud Updated', $pkg->fresh()->title_en);

        $this->actingAs($admin)->patch("/admin/packages/{$pkg->id}/toggle-popular")->assertRedirect();
        $this->actingAs($admin)->delete("/admin/packages/{$pkg->id}")->assertRedirect(route('admin.packages.index'));
        $this->assertDatabaseMissing('tour_packages', ['id' => $pkg->id]);

        // 2. Vehicles CRUD
        $this->actingAs($admin)->get('/admin/vehicles')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/vehicles/create')->assertStatus(200);

        $this->actingAs($admin)->post('/admin/vehicles', [
            'name_en' => 'QA Test Fortuner',
            'name_ar' => 'فورتشنر اختبار',
            'category_en' => 'Executive SUV',
            'category_ar' => 'سيارة دفع رباعي',
            'passenger_capacity_en' => '1-5 Guests',
            'passenger_capacity_ar' => '1-5 ركاب',
            'luggage_capacity_en' => '4 Suitcases',
            'luggage_capacity_ar' => '4 حقائب',
            'transmission_en' => 'Automatic',
            'transmission_ar' => 'أوتوماتيك',
            'price_idr' => 1200000,
            'price_unit_en' => '10 Hours',
            'price_unit_ar' => '10 ساعات',
            'is_active' => '1',
        ])->assertRedirect(route('admin.vehicles.index'));

        $vehicle = Vehicle::where('name_en', 'QA Test Fortuner')->firstOrFail();
        $this->actingAs($admin)->get("/admin/vehicles/{$vehicle->id}/edit")->assertStatus(200);
        $this->actingAs($admin)->put("/admin/vehicles/{$vehicle->id}", [
            'name_en' => 'QA Test Fortuner V2',
            'name_ar' => 'فورتشنر محدثة',
            'category_en' => 'Executive SUV',
            'category_ar' => 'سيارة دفع رباعي',
            'passenger_capacity_en' => '1-6 Guests',
            'passenger_capacity_ar' => '1-6 ركاب',
            'luggage_capacity_en' => '4 Suitcases',
            'luggage_capacity_ar' => '4 حقائب',
            'transmission_en' => 'Automatic',
            'transmission_ar' => 'أوتوماتيك',
            'price_idr' => 1300000,
            'price_unit_en' => '10 Hours',
            'price_unit_ar' => '10 ساعات',
            'is_active' => '1',
        ])->assertRedirect(route('admin.vehicles.index'));
        $this->assertEquals(1300000, $vehicle->fresh()->price_idr);
        $this->actingAs($admin)->delete("/admin/vehicles/{$vehicle->id}")->assertRedirect(route('admin.vehicles.index'));
        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);

        // 3. Drivers CRUD
        $this->actingAs($admin)->get('/admin/drivers')->assertStatus(200);
        $this->actingAs($admin)->post('/admin/drivers', [
            'name' => 'QA Test Driver',
            'role_en' => 'Tour Driver',
            'role_ar' => 'سائق جولات',
            'languages_en' => 'English, Indonesian',
            'languages_ar' => 'الإنجليزية، الإندونيسية',
            'is_active' => '1',
        ])->assertRedirect();

        $driver = Driver::where('name', 'QA Test Driver')->firstOrFail();
        $this->actingAs($admin)->put("/admin/drivers/{$driver->id}", [
            'name' => 'QA Test Driver Updated',
            'role_en' => 'Lead Chauffeur',
            'role_ar' => 'كبير السائقين',
            'languages_en' => 'Arabic, English',
            'languages_ar' => 'العربية، الإنجليزية',
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertEquals('QA Test Driver Updated', $driver->fresh()->name);
        $this->actingAs($admin)->patch("/admin/drivers/{$driver->id}/toggle-active")->assertRedirect();
        $this->assertFalse($driver->fresh()->is_active);
        $this->actingAs($admin)->delete("/admin/drivers/{$driver->id}")->assertRedirect();
        $this->assertDatabaseMissing('drivers', ['id' => $driver->id]);

        // 4. Airport Zones CRUD
        $this->actingAs($admin)->get('/admin/airport-zones')->assertStatus(200);
        $this->actingAs($admin)->post('/admin/airport-zones', [
            'area_en' => 'QA Zone Lovina',
            'area_ar' => 'لوفينا اختبار',
            'estimated_time_en' => '150 min',
            'estimated_time_ar' => '150 دقيقة',
            'price_idr' => 950000,
        ])->assertRedirect();

        $zone = AirportTransferZone::where('area_en', 'QA Zone Lovina')->firstOrFail();
        $this->actingAs($admin)->put("/admin/airport-zones/{$zone->id}", [
            'area_en' => 'QA Zone Lovina North',
            'area_ar' => 'شمال لوفينا',
            'estimated_time_en' => '160 min',
            'estimated_time_ar' => '160 دقيقة',
            'price_idr' => 990000,
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertEquals(990000, $zone->fresh()->price_idr);
        $this->actingAs($admin)->patch("/admin/airport-zones/{$zone->id}/toggle-active")->assertRedirect();
        $this->actingAs($admin)->delete("/admin/airport-zones/{$zone->id}")->assertRedirect();
        $this->assertDatabaseMissing('airport_transfer_zones', ['id' => $zone->id]);

        // 5. Gallery CRUD (including real image upload handling)
        Storage::fake('public');
        $this->actingAs($admin)->get('/admin/gallery')->assertStatus(200);
        $this->actingAs($admin)->post('/admin/gallery', [
            'category' => 'bali_destinations',
            'title_en' => 'QA Gallery Sunset',
            'title_ar' => 'غروب اختبار',
            'image_file' => UploadedFile::fake()->image('qa-sunset.jpg', 400, 300),
        ])->assertRedirect();

        $gallery = GalleryItem::where('title_en', 'QA Gallery Sunset')->firstOrFail();
        $this->assertStringStartsWith('storage/uploads/gallery/', $gallery->image);
        $this->actingAs($admin)->put("/admin/gallery/{$gallery->id}", [
            'category' => 'vehicles',
            'title_en' => 'QA Gallery Updated',
            'title_ar' => 'عنوان محدث',
            'is_active' => '1',
        ])->assertRedirect();
        $this->assertEquals('QA Gallery Updated', $gallery->fresh()->title_en);
        $this->actingAs($admin)->patch("/admin/gallery/{$gallery->id}/toggle-active")->assertRedirect();
        $this->actingAs($admin)->delete("/admin/gallery/{$gallery->id}")->assertRedirect();
        $this->assertDatabaseMissing('gallery_items', ['id' => $gallery->id]);

        // 6. Reviews CRUD
        $this->actingAs($admin)->get('/admin/reviews')->assertStatus(200);
        $this->actingAs($admin)->post('/admin/reviews', [
            'author_name' => 'QA Reviewer',
            'origin_country_en' => 'Saudi Arabia',
            'origin_country_ar' => 'السعودية',
            'rating' => 5,
            'content_en' => 'QA test review text.',
            'content_ar' => 'نص تقييم اختباري.',
        ])->assertRedirect();

        $review = Review::where('author_name', 'QA Reviewer')->firstOrFail();
        $this->actingAs($admin)->put("/admin/reviews/{$review->id}", [
            'author_name' => 'QA Reviewer Updated',
            'rating' => 4,
            'content_en' => 'Updated review text.',
            'content_ar' => 'نص محدث.',
        ])->assertRedirect();
        $this->assertEquals('QA Reviewer Updated', $review->fresh()->author_name);
        $this->actingAs($admin)->patch("/admin/reviews/{$review->id}/toggle-active")->assertRedirect();
        $this->actingAs($admin)->delete("/admin/reviews/{$review->id}")->assertRedirect();
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);

        // 7. Contact Messages Read/Toggle/Delete
        $msg = ContactMessage::create([
            'name' => 'QA Sender',
            'email' => 'qa@example.com',
            'subject' => 'QA Subject',
            'message' => 'QA Body',
            'locale' => 'ar',
            'is_read' => false,
        ]);
        $this->actingAs($admin)->get('/admin/messages')->assertStatus(200)->assertSee('QA Sender');
        $this->actingAs($admin)->patch("/admin/messages/{$msg->id}/read")->assertRedirect();
        $this->assertTrue($msg->fresh()->is_read);
        $this->actingAs($admin)->delete("/admin/messages/{$msg->id}")->assertRedirect();
        $this->assertDatabaseMissing('contact_messages', ['id' => $msg->id]);

        // 8. Settings Index + Footer Working Hours, NIB & Social Links
        $this->actingAs($admin)->get('/admin/settings')
            ->assertStatus(200)
            ->assertSee('hours_monday')
            ->assertSee('x_url')
            ->assertSee('youtube_url')
            ->assertSee('business_nib');

        $this->get('/en')
            ->assertSee('2506260017445')
            ->assertSee('Jl. Kubu Anyar, Gg. Widuri No. 9b, Kuta, Bali, Indonesia')
            ->assertSee('08:00 - 16:00')
            ->assertSee('Facebook')
            ->assertSee('YouTube')
            ->assertSee('TikTok')
            ->assertDontSee('WhatsApp booking preview mode');

        $this->actingAs($admin)->put('/admin/settings', [
            'settings' => [
                'hours_monday' => ['en' => '09:00 - 17:00'],
                'x_url' => ['en' => 'https://x.com/arabianstarbali'],
                'youtube_url' => ['en' => 'https://youtube.com/@arabianstarbali'],
                'business_nib' => ['en' => '2506260017445'],
            ],
            'whatsapp_is_placeholder' => '0',
        ])->assertRedirect();

        $this->get('/ar')
            ->assertSee('09:00 - 17:00')
            ->assertSee('https://x.com/arabianstarbali', false)
            ->assertSee('https://youtube.com/@arabianstarbali', false);
    }
}
