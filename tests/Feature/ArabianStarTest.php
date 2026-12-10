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
            '/cars',
            '/tour-ideas',
            '/tour-ideas/ubud-highlights-day-tour',
            '/gallery',
            '/things-to-do',
            '/about',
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
        $response = $this->get('/en/gallery?category=bali_destinations');
        $response->assertStatus(200);
        $response->assertSee('/ar/gallery?category=bali_destinations', false);
    }

    public function test_legacy_routes_redirect_cleanly(): void
    {
        $this->get('/en/airport-transfer')->assertStatus(301)->assertRedirect('/en/cars');
        $this->get('/ar/airport-transfer')->assertStatus(301)->assertRedirect('/ar/cars');
        $this->get('/en/packages')->assertStatus(301)->assertRedirect('/en/tour-ideas');
        $this->get('/ar/packages')->assertStatus(301)->assertRedirect('/ar/tour-ideas');
        $this->get('/en/packages/ubud-highlights-day-tour')->assertStatus(301)->assertRedirect('/en/tour-ideas/ubud-highlights-day-tour');
    }

    public function test_homepage_matches_reference_collage_and_policies_flow(): void
    {
        $response = $this->get('/en');
        $response->assertStatus(200);
        $response->assertSee('Book a Car Now');
        $response->assertSee('Tour Ideas');
        $response->assertSee('Things to Do');
        $response->assertSee('Rental &amp; Booking Policies', false);
        $response->assertSee('Our Team Drivers');
        $response->assertSee('09:00 - 21:00');
        $response->assertSee('https://wa.me/6281238836262?text=', false);
        $response->assertSee('Arabianstarbali@gmail.com');
        $response->assertSee('+6281238836262');
        $response->assertDontSee('id="header-wa-link"', false);
        $response->assertDontSee('Airport Transfer');
        $response->assertDontSee('Popular Tour Packages');
        $response->assertDontSee('$47');

        $html = $response->getContent();
        $thingsPos = strpos($html, '/en/things-to-do');
        $galleryPos = strpos($html, '/en/gallery');
        $this->assertNotFalse($thingsPos);
        $this->assertNotFalse($galleryPos);
        $this->assertLessThan($galleryPos, $thingsPos);
    }

    public function test_tour_ideas_and_detail_pages_show_routes_without_fake_route_pricing(): void
    {
        $index = $this->get('/en/tour-ideas');
        $index->assertStatus(200);
        $index->assertSee('Ubud Highlights');
        $index->assertSee('View More');
        $index->assertSee('Book by Vehicle: From $35 / 10 Hours');
        $index->assertDontSee('$47');
        $index->assertDontSee('750,000');

        $detail = $this->get('/en/tour-ideas/ubud-highlights-day-tour');
        $detail->assertStatus(200);
        $detail->assertSee('Book by Vehicle: From $35 / 10 Hours');
        $detail->assertSee('Book a Car');
        $detail->assertDontSee('$47');
        $detail->assertDontSee('750,000');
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

    public function test_homepage_renders_sample_reviews_legal_credentials_and_drivers(): void
    {
        $en = $this->get('/en');
        $en->assertSee('Faisal Al-Harbi');
        $en->assertSee('Abdullah Al-Mansoor');
        $en->assertSee('Noura &amp; Tariq Al-Sabah', false);
        $en->assertSee('PT. Arizen Wisata Nusantara');
        $en->assertSee('AHU-A000918.AH.01.31.Tahun 2026');
        $en->assertSee('Our Team Drivers');
        $en->assertSee('images/drivers/driver-lead.jpg');
        $en->assertSee('images/drivers/driver-5.jpg');
        $en->assertDontSee('BOOK DIRECT');

        $ar = $this->get('/ar');
        $ar->assertSee('Faisal Al-Harbi');
        $ar->assertSee('PT. Arizen Wisata Nusantara');
        $ar->assertSee('AHU-A000918.AH.01.31.Tahun 2026');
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
        $response->assertSee('/en/cars', false);
        $response->assertSee('/ar/cars', false);
        $response->assertSee('/en/tour-ideas', false);
        $response->assertSee('/en/things-to-do', false);
        $response->assertSee('/ar/tour-ideas/ubud-highlights-day-tour', false);
        $response->assertDontSee('/airport-transfer', false);
    }

    public function test_currency_defaults_to_usd_in_en_and_ar_and_supports_switching(): void
    {
        $enCars = $this->get('/en/cars');
        $enCars->assertStatus(200);
        $enCars->assertSee('$35');

        $arCars = $this->get('/ar/cars');
        $arCars->assertStatus(200);
        $arCars->assertSee('35 دولار');

        $this->from('/en/cars')->get('/currency/SAR?redirect=' . urlencode('/en/cars'))->assertRedirect('/en/cars');
        $this->get('/en/cars')->assertSee('SAR 131');
        $this->get('/en/tour-ideas')->assertSee('SAR 131');

        $this->from('/ar/cars')->get('/currency/AED?redirect=' . urlencode('/ar/cars'))->assertRedirect('/ar/cars');
        $this->get('/ar/cars')->assertSee('129 د.إ');

        $this->from('/ar/cars')->get('/currency/IDR?redirect=' . urlencode('/ar/cars'))->assertRedirect('/ar/cars');
        $this->get('/ar/cars')->assertSee('560,000 روبية');

        $this->get('/en/cars?currency=USD')->assertStatus(200)->assertSee('$35');
    }

    public function test_gallery_includes_imported_guest_photos_and_admin_zip_import_ui(): void
    {
        $gallery = $this->get('/en/gallery');
        $gallery->assertStatus(200);
        $gallery->assertSee('images/gallery/guest-01.jpg', false);
        $gallery->assertSee('images/gallery/guest-18.jpg', false);
        $gallery->assertDontSee('Tirta Empul Sacred Courtyard');
        $gallery->assertDontSee('Uluwatu Cliffside Sunset');
        $this->assertEquals(18, GalleryItem::count());

        $adminGallery = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->actingAs($adminGallery)
            ->get('/admin/gallery')
            ->assertStatus(200)
            ->assertSee('Bulk Import (.ZIP)')
            ->assertSee('Family Departure Assistance in Bali');
    }

    public function test_admin_authentication_and_crud_operations(): void
    {
        $this->get('/en')
            ->assertStatus(200)
            ->assertDontSee('Admin Portal')
            ->assertDontSee('/admin/login', false);

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertDontSee('password123')
            ->assertDontSee('admin@gmail.com')
            ->assertDontSee('Demo admin credentials');

        $this->post('/admin/login', [
            'email' => 'admin@gmail.com',
            'password' => 'password123',
        ])->assertRedirect('/admin');

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->actingAs($admin)
            ->put('/admin/account/password', [
                'email' => 'admin@gmail.com',
                'current_password' => 'wrongpass',
                'password' => 'newpass1234',
                'password_confirmation' => 'newpass1234',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($admin)
            ->put('/admin/account/password', [
                'email' => 'admin@gmail.com',
                'current_password' => 'password123',
                'password' => 'newpass1234',
                'password_confirmation' => 'newpass1234',
            ])
            ->assertRedirect();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpass1234', $admin->fresh()->password));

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
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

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

        // 8. Settings Index + Footer Working Hours, Legal Entity, NIB, AHU & Social Links
        $this->actingAs($admin)->get('/admin/settings')
            ->assertStatus(200)
            ->assertSee('hours_monday')
            ->assertSee('x_url')
            ->assertSee('youtube_url')
            ->assertSee('legal_entity_name')
            ->assertSee('legal_ahu_number')
            ->assertSee('business_nib');

        $this->get('/en/about')
            ->assertStatus(200)
            ->assertSee('PT. Arizen Wisata Nusantara')
            ->assertSee('AHU-A000918.AH.01.31.Tahun 2026');

        $this->get('/en/contact')
            ->assertStatus(200)
            ->assertSee('PT. Arizen Wisata Nusantara')
            ->assertSee('AHU-A000918.AH.01.31.Tahun 2026');

        $this->get('/en')
            ->assertSee('2506260017445')
            ->assertSee('PT. Arizen Wisata Nusantara')
            ->assertSee('AHU-A000918.AH.01.31.Tahun 2026')
            ->assertSee('Jl. Kubu Anyar, Gg. Widuri No. 9b, Kuta, Bali, Indonesia')
            ->assertSee('09:00 - 21:00')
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

    public function test_google_maps_url_normalization_in_admin_settings_and_contact(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->assertEquals(
            'https://www.google.com/maps/embed?pb=!1m18!1m12',
            \App\Support\SiteHelper::normalizeGoogleMapsEmbedUrl('<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12" width="600" height="450"></iframe>')
        );

        $this->assertEquals(
            'https://maps.google.com/maps?q=-8.7278,115.1711&hl=en&z=15&output=embed',
            \App\Support\SiteHelper::normalizeGoogleMapsEmbedUrl('https://www.google.com/maps/place/Kuta/@-8.7278,115.1711,17z/data=!3m1!4b1')
        );

        $this->actingAs($admin)->put('/admin/settings', [
            'settings' => [
                'google_maps_embed_url' => [
                    'en' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!test" width="600"></iframe>',
                ],
            ],
        ])->assertRedirect();

        $this->assertEquals(
            'https://www.google.com/maps/embed?pb=!1m18!test',
            WebsiteSetting::val('google_maps_embed_url', 'en')
        );

        $this->get('/en/contact')
            ->assertStatus(200)
            ->assertSee('src="https://www.google.com/maps/embed?pb=!1m18!test"', false);
    }
}
