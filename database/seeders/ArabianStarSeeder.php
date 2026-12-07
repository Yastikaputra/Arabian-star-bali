<?php

namespace Database\Seeders;

use App\Models\AirportTransferZone;
use App\Models\Driver;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\TourPackage;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ArabianStarSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdmin();
        $this->seedSettings();
        $this->seedPackages();
        $this->seedVehicles();
        $this->seedAirportZones();
        $this->seedGallery();
        $this->seedReviews();
        $this->seedDrivers();
    }

    private function seedAdmin(): void
    {
        User::query()->where('email', 'admin@arabianstarbali.example')->delete();

        User::query()->updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Arabian Star Admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
    }

    private function seedSettings(): void
    {
        $settings = [
            [
                'key' => 'company_name',
                'group' => 'general',
                'type' => 'text',
                'value_en' => 'Arabian Star Bali',
                'value_ar' => 'أرابيان ستار بالي',
            ],
            [
                'key' => 'company_tagline',
                'group' => 'general',
                'type' => 'textarea',
                'value_en' => 'Private car rental with driver and bespoke Bali tour ideas designed for international and Middle Eastern guests.',
                'value_ar' => 'تأجير سيارات خاصة مع سائق وأفكار جولات سياحية في بالي مصممة لراحة الضيوف الدوليين وضيوف الشرق الأوسط.',
            ],
            [
                'key' => 'whatsapp_number',
                'group' => 'whatsapp',
                'type' => 'text',
                'value_en' => '6281238836262',
                'value_ar' => '6281238836262',
            ],
            [
                'key' => 'whatsapp_display',
                'group' => 'whatsapp',
                'type' => 'text',
                'value_en' => '+6281238836262',
                'value_ar' => '+6281238836262',
            ],
            [
                'key' => 'whatsapp_is_placeholder',
                'group' => 'whatsapp',
                'type' => 'boolean',
                'value_en' => '0',
                'value_ar' => '0',
            ],
            [
                'key' => 'contact_email',
                'group' => 'contact',
                'type' => 'text',
                'value_en' => 'Arabianstarbali@gmail.com',
                'value_ar' => 'Arabianstarbali@gmail.com',
            ],
            [
                'key' => 'legal_entity_name',
                'group' => 'brand',
                'type' => 'text',
                'value_en' => 'PT. Arizen Wisata Nusantara',
                'value_ar' => 'PT. Arizen Wisata Nusantara',
            ],
            [
                'key' => 'business_nib',
                'group' => 'brand',
                'type' => 'text',
                'value_en' => '2506260017445',
                'value_ar' => '2506260017445',
            ],
            [
                'key' => 'legal_ahu_number',
                'group' => 'brand',
                'type' => 'text',
                'value_en' => 'AHU-A000918.AH.01.31.Tahun 2026',
                'value_ar' => 'AHU-A000918.AH.01.31.Tahun 2026',
            ],
            [
                'key' => 'office_address',
                'group' => 'contact',
                'type' => 'textarea',
                'value_en' => 'Jl. Kubu Anyar, Gg. Widuri No. 9b, Kuta, Bali, Indonesia',
                'value_ar' => 'شارع كوبو أنيار، زقاق ويدوري رقم 9ب، كوتا، بالي، إندونيسيا',
            ],
            [
                'key' => 'operating_hours',
                'group' => 'contact',
                'type' => 'text',
                'value_en' => 'Daily, 09:00 - 21:00 WITA',
                'value_ar' => 'يومياً، 09:00 - 21:00 بتوقيت بالي',
            ],
            [
                'key' => 'hours_monday',
                'group' => 'hours',
                'type' => 'text',
                'value_en' => '09:00 - 21:00',
                'value_ar' => '09:00 - 21:00',
            ],
            [
                'key' => 'hours_tuesday',
                'group' => 'hours',
                'type' => 'text',
                'value_en' => '09:00 - 21:00',
                'value_ar' => '09:00 - 21:00',
            ],
            [
                'key' => 'hours_wednesday',
                'group' => 'hours',
                'type' => 'text',
                'value_en' => '09:00 - 21:00',
                'value_ar' => '09:00 - 21:00',
            ],
            [
                'key' => 'hours_thursday',
                'group' => 'hours',
                'type' => 'text',
                'value_en' => '09:00 - 21:00',
                'value_ar' => '09:00 - 21:00',
            ],
            [
                'key' => 'hours_friday',
                'group' => 'hours',
                'type' => 'text',
                'value_en' => '09:00 - 21:00',
                'value_ar' => '09:00 - 21:00',
            ],
            [
                'key' => 'hours_saturday',
                'group' => 'hours',
                'type' => 'text',
                'value_en' => '09:00 - 21:00',
                'value_ar' => '09:00 - 21:00',
            ],
            [
                'key' => 'hours_sunday',
                'group' => 'hours',
                'type' => 'text',
                'value_en' => '09:00 - 21:00',
                'value_ar' => '09:00 - 21:00',
            ],
            [
                'key' => 'google_maps_embed_url',
                'group' => 'contact',
                'type' => 'text',
                'value_en' => 'https://maps.google.com/maps?q=-8.409518,115.188919&hl=en&z=10&output=embed',
                'value_ar' => 'https://maps.google.com/maps?q=-8.409518,115.188919&hl=ar&z=10&output=embed',
            ],
            [
                'key' => 'instagram_url',
                'group' => 'contact',
                'type' => 'text',
                'value_en' => '',
                'value_ar' => '',
            ],
            [
                'key' => 'facebook_url',
                'group' => 'contact',
                'type' => 'text',
                'value_en' => '',
                'value_ar' => '',
            ],
            [
                'key' => 'x_url',
                'group' => 'contact',
                'type' => 'text',
                'value_en' => '',
                'value_ar' => '',
            ],
            [
                'key' => 'youtube_url',
                'group' => 'contact',
                'type' => 'text',
                'value_en' => '',
                'value_ar' => '',
            ],
            [
                'key' => 'tiktok_url',
                'group' => 'contact',
                'type' => 'text',
                'value_en' => '',
                'value_ar' => '',
            ],
            [
                'key' => 'google_analytics_id',
                'group' => 'analytics',
                'type' => 'text',
                'value_en' => '',
                'value_ar' => '',
            ],
            [
                'key' => 'seo_title',
                'group' => 'seo',
                'type' => 'text',
                'value_en' => 'Arabian Star Bali | Private Car Rental with Driver & Tour Ideas',
                'value_ar' => 'أرابيان ستار بالي | تأجير سيارات مع سائق وأفكار جولات بالي',
            ],
            [
                'key' => 'seo_description',
                'group' => 'seo',
                'type' => 'textarea',
                'value_en' => 'Discover Bali in comfort with Arabian Star Bali. Private 10-hour chauffeur-driven vehicles from $35 and flexible Bali tour ideas.',
                'value_ar' => 'اكتشف جمال بالي براحة مع أرابيان ستار بالي. سيارات خاصة مع سائق لمدة 10 ساعات تبدأ من 35 دولار مع أفكار جولات مرنة.',
            ],
            [
                'key' => 'site_logo',
                'group' => 'general',
                'type' => 'image',
                'value_en' => '',
                'value_ar' => '',
            ],
            [
                'key' => 'default_currency',
                'group' => 'currency',
                'type' => 'text',
                'value_en' => 'USD',
                'value_ar' => 'USD',
            ],
            [
                'key' => 'usd_rate_idr',
                'group' => 'currency',
                'type' => 'text',
                'value_en' => '16000',
                'value_ar' => '16000',
            ],
            [
                'key' => 'sar_rate_idr',
                'group' => 'currency',
                'type' => 'text',
                'value_en' => '4260',
                'value_ar' => '4260',
            ],
            [
                'key' => 'aed_rate_idr',
                'group' => 'currency',
                'type' => 'text',
                'value_en' => '4350',
                'value_ar' => '4350',
            ],
        ];

        foreach ($settings as $row) {
            WebsiteSetting::query()->updateOrCreate(['key' => $row['key']], $row);
        }
        WebsiteSetting::clearCache();
    }

    private function seedPackages(): void
    {
        $commonExcludedEn = ['Entrance Tickets', 'Meals', 'Personal Expenses'];
        $commonExcludedAr = ['تذاكر دخول المعالم السياحية', 'الوجبات والمشروبات', 'المصاريف الشخصية'];

        $commonNotesEn = [
            'Displayed rates are sample demonstration prices and may vary depending on pickup area and group size.',
            'No deposit is required for standard bookings; payment is settled directly in cash to the driver.',
            'Halal dining stops and prayer time breaks can be arranged along the route upon request.',
        ];
        $commonNotesAr = [
            'الأسعار المعروضة هي أسعار تجريبية للعرض فقط وقد تختلف حسب منطقة الاستلام وعدد الأشخاص.',
            'لا يشترط دفع عربون للحجوزات القياسية، حيث يتم الدفع نقداً مباشرة للسائق.',
            'يمكن ترتيب محطات استراحة للمطاعم الحلال وأوقات الصلاة أثناء الرحلة عند الطلب.',
        ];

        $packages = [
            [
                'slug' => 'ubud-highlights-day-tour',
                'category' => 'bali_full_day',
                'title_en' => 'Ubud Highlights Day Tour',
                'title_ar' => 'جولة أبرز معالم أوبود ليوم كامل',
                'duration_en' => '10 Hours',
                'duration_ar' => '10 ساعات',
                'duration_hours' => 10,
                'destinations_en' => 'Tegallalang Rice Terrace, Tirta Empul, Ubud Palace, Ubud Market',
                'destinations_ar' => 'مدرجات أرز تيغالالانغ، معبد تيرتا إمبول، قصر أوبود، سوق أوبود التقليدي',
                'short_description_en' => 'Explore the cultural heart of central Bali with terraced valleys, sacred springs, royal heritage, and artisan markets.',
                'short_description_ar' => 'استكشف القلب الثقافي لبالي بين مدرجات الأرز الخضراء، الينابيع المقدسة، التراث الملكي، والأسواق الفنية في أوبود.',
                'description_en' => 'Designed for travelers who want to experience central Bali at a relaxed pace in a private air-conditioned vehicle. Your driver collects you directly from your hotel or villa and guides the day between Ubud rice terraces, Tirta Empul spring courtyard, the historic Ubud Royal Palace, and the surrounding art market, with flexible stops for lunch or coffee.',
                'description_ar' => 'صُممت هذه الجولة للضيوف الراغبين في استكشاف وسط بالي براحة وخصوصية تامة داخل سيارة مكيفة مع سائق خاص. ينطلق السائق من فندقك أو فيلتك لتشمل الرحلة مدرجات أرز تيغالالانغ، ساحة ينابيع تيرتا إمبول، قصر أوبود الملكي، وسوق أوبود للحرف اليدوية، مع مرونة كاملة للتوقف لتناول الغداء أو القهوة.',
                'itinerary_en' => [
                    ['time' => '08:30', 'title' => 'Private Hotel Pickup', 'detail' => 'Meet your driver at your hotel or villa lobby in Seminyak, Kuta, Canggu, Nusa Dua, or Ubud.'],
                    ['time' => '10:00', 'title' => 'Tegallalang Rice Terrace', 'detail' => 'Walk along scenic viewpoints overlooking the emerald terraced rice paddies of Ubud.'],
                    ['time' => '11:30', 'title' => 'Tirta Empul Courtyard', 'detail' => 'Visit the historic Balinese spring water architecture and tranquil stone grounds.'],
                    ['time' => '13:30', 'title' => 'Lunch Break (Flexible)', 'detail' => 'Optional stop at a scenic Ubud restaurant, with halal-friendly dining options available on request.'],
                    ['time' => '15:00', 'title' => 'Ubud Palace & Ubud Market', 'detail' => 'Explore traditional Balinese courtyard carvings and browse local crafts and textiles.'],
                    ['time' => '17:30', 'title' => 'Return Transfer', 'detail' => 'Comfortable drive back to your accommodation.'],
                ],
                'itinerary_ar' => [
                    ['time' => '08:30', 'title' => 'الاستلام من الفندق أو الفيلا', 'detail' => 'الالتقاء بالسائق الخاص في بهو الإقامة في سيمينياك أو كوتا أو نوسا دوا أو أوبود.'],
                    ['time' => '10:00', 'title' => 'مدرجات أرز تيغالالانغ', 'detail' => 'الاستمتاع بالإطلالات البانورامية على المدرجات الخضراء والتقاط الصور التذكارية.'],
                    ['time' => '11:30', 'title' => 'معبد وينابيع تيرتا إمبول', 'detail' => 'زيارة العمارة الحجرية البالية التاريخية والحدائق الهادئة حول الينابيع.'],
                    ['time' => '13:30', 'title' => 'استراحة الغداء (مرنة)', 'detail' => 'توقف اختياري في أحد مطاعم أوبود المطلة مع إمكانية اختيار مطاعم حلال حسب الطلب.'],
                    ['time' => '15:00', 'title' => 'قصر أوبود وسوق أوبود', 'detail' => 'التجول بين النقوش البالية التراثية والتسوق في السوق التقليدي للحرف والمنسوجات.'],
                    ['time' => '17:30', 'title' => 'العودة إلى مكان الإقامة', 'detail' => 'رحلة عودة مريحة بسيارة خاصة إلى الفندق أو الفيلا.'],
                ],
                'included_en' => ['Private Vehicle', 'Professional Driver', 'Fuel', 'Parking Fees'],
                'included_ar' => ['سيارة خاصة مكيفة', 'سائق محترف', 'الوقود طوال الرحلة', 'رسوم مواقف السيارات'],
                'excluded_en' => $commonExcludedEn,
                'excluded_ar' => $commonExcludedAr,
                'notes_en' => $commonNotesEn,
                'notes_ar' => $commonNotesAr,
                'faq_en' => [
                    ['q' => 'Can we adjust the order of stops or add a coffee plantation?', 'a' => 'Yes. This is a private tour, so your driver can adjust timing or add nearby Ubud stops within the 10-hour window.'],
                    ['q' => 'Are entrance tickets included in the listed rate?', 'a' => 'No. Site entrance tickets are paid separately at each attraction gate so you only pay for places you choose to enter.'],
                    ['q' => 'Is the price per person or per car?', 'a' => 'The sample rate shown is per private vehicle (up to 5 to 6 passengers depending on selected vehicle).'],
                ],
                'faq_ar' => [
                    ['q' => 'هل يمكن تعديل ترتيب الأماكن أو إضافة مزرعة قهوة في أوبود؟', 'a' => 'نعم، الجولة خاصة بالكامل ويمكن للسائق تعديل الجدول أو إضافة محطات قريبة ضمن مدة الـ 10 ساعات.'],
                    ['q' => 'هل تذاكر دخول المواقع مشمولة في السعر؟', 'a' => 'لا، تُدفع تذاكر الدخول مباشرة عند بوابة كل معلم سياحي حسب اختياركم.'],
                    ['q' => 'هل السعر للشخص الواحد أم للسيارة كاملة؟', 'a' => 'السعر المعروض هو سعر تجريبي للسيارة الخاصة بالكامل (حتى 5 إلى 6 ركاب حسب نوع المركبة).'],
                ],
                'pricing_tiers_en' => [
                    ['label' => '1 to 5 Guests (Comfort / Premium MPV)', 'price_idr' => 750000],
                    ['label' => '6 Guests (Innova Zenix / Reborn)', 'price_idr' => 900000],
                    ['label' => '7 to 12 Guests (Toyota Hiace)', 'price_idr' => 1500000],
                ],
                'pricing_tiers_ar' => [
                    ['label' => 'من 1 إلى 5 ضيوف (سيارة MPV عائلية)', 'price_idr' => 750000],
                    ['label' => '6 ضيوف (إنوفا زينيكس أو ريبورن)', 'price_idr' => 900000],
                    ['label' => 'من 7 إلى 12 ضيفاً (تويوتا هايس)', 'price_idr' => 1500000],
                ],
                'price_idr' => 750000,
                'main_image' => 'images/packages/ubud-highlights.jpg',
                'gallery_images' => ['images/packages/ubud-highlights.jpg', 'images/gallery/tirta-empul.jpg', 'images/gallery/ubud-coffee.jpg'],
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'uluwatu-southern-bali-tour',
                'category' => 'bali_full_day',
                'title_en' => 'Uluwatu & Southern Bali Tour',
                'title_ar' => 'جولة أولواتو وجنوب بالي الساحلي',
                'duration_en' => '10 Hours',
                'duration_ar' => '10 ساعات',
                'duration_hours' => 10,
                'destinations_en' => 'Melasti Beach, Padang Padang Beach, Uluwatu Temple, Jimbaran',
                'destinations_ar' => 'شاطئ ميلاستي، شاطئ بادانغ بادانغ، معبد أولواتو، خليج جيمباران',
                'short_description_en' => 'Coastal limestone cliffs, clear southern beaches, sunset views at Uluwatu, and evening beachfront dining in Jimbaran.',
                'short_description_ar' => 'جولة ساحلية بين المنحدرات الجيرية في ميلاستي وبادانغ بادانغ وغروب الشمس في أولواتو مع عشاء على شاطئ جيمباران.',
                'description_en' => 'Travel along the dramatic Bukit Peninsula in southern Bali. Begin with the carved cliff pass at Melasti Beach and the sheltered cove of Padang Padang, then arrive at Uluwatu Temple in time for golden hour above the Indian Ocean before concluding at Jimbaran Bay for beachfront seafood dinner.',
                'description_ar' => 'رحلة مريحة على طول شبه جزيرة بوكيت في جنوب بالي، تبدأ بشاطئ ميلاستي ذي المنحدرات الصخرية المهيبة وخليج بادانغ بادانغ، تليها زيارة معبد أولواتو وقت الغروب فوق المحيط الهندي، وتُختتم في خليج جيمباران للاستمتاع بأجواء الشاطئ والمأكولات البحرية.',
                'itinerary_en' => [
                    ['time' => '09:30', 'title' => 'Hotel Pickup', 'detail' => 'Private chauffeur pickup from your hotel or villa.'],
                    ['time' => '11:00', 'title' => 'Melasti Beach', 'detail' => 'Drive through the limestone cliff corridor down to Melasti shoreline.'],
                    ['time' => '13:30', 'title' => 'Padang Padang Beach', 'detail' => 'Relax by the turquoise cove and scenic coastal rocks.'],
                    ['time' => '16:30', 'title' => 'Uluwatu Cliff & Sunset', 'detail' => 'Walk the cliffside pathways overlooking the Indian Ocean at sunset.'],
                    ['time' => '19:00', 'title' => 'Jimbaran Bay', 'detail' => 'Optional beachfront dinner stop before returning to your hotel.'],
                ],
                'itinerary_ar' => [
                    ['time' => '09:30', 'title' => 'الاستلام من الفندق', 'detail' => 'انطلاق مريح بسيارة خاصة مع سائق محترف.'],
                    ['time' => '11:00', 'title' => 'شاطئ ميلاستي', 'detail' => 'المرور عبر الممر الجيري المنحوت وصولاً إلى الرمال البيضاء والمياه الصافية.'],
                    ['time' => '13:30', 'title' => 'شاطئ بادانغ بادانغ', 'detail' => 'وقت حر للاسترخاء أمام الخليج الفيروزي الهادئ.'],
                    ['time' => '16:30', 'title' => 'منحدرات أولواتو وقت الغروب', 'detail' => 'جولة على الممرات الجبلية المطلة على المحيط الهندي عند الغروب.'],
                    ['time' => '19:00', 'title' => 'خليج جيمباران', 'detail' => 'توقف اختياري لتناول العشاء على الشاطئ قبل العودة للفندق.'],
                ],
                'included_en' => ['Private Vehicle', 'Professional Driver', 'Fuel', 'Parking Fees'],
                'included_ar' => ['سيارة خاصة مكيفة', 'سائق محترف', 'الوقود', 'رسوم المواقف'],
                'excluded_en' => $commonExcludedEn,
                'excluded_ar' => $commonExcludedAr,
                'notes_en' => $commonNotesEn,
                'notes_ar' => $commonNotesAr,
                'faq_en' => [
                    ['q' => 'Can we start later in the morning to stay for Jimbaran dinner?', 'a' => 'Yes, a 09:30 or 10:00 pickup fits comfortably within the 10-hour schedule including dinner in Jimbaran.'],
                    ['q' => 'Are seafood restaurants in Jimbaran halal-friendly?', 'a' => 'Your driver can recommend Muslim-friendly beachfront restaurants serving fresh grilled seafood without pork or alcohol preparation.'],
                ],
                'faq_ar' => [
                    ['q' => 'هل يمكن بدء الجولة في وقت متأخر صباحاً للاستمتاع بعشاء جيمباران؟', 'a' => 'نعم، الانطلاق الساعة 09:30 أو 10:00 صباحاً يناسب تماماً برنامج الـ 10 ساعات مع وقت العشاء في جيمباران.'],
                    ['q' => 'هل تتوفر مطاعم مناسبة للعائلات المسلمة في جيمباران؟', 'a' => 'نعم، يمكن للسائق ترشيح مطاعم مأكولات بحرية مشوية طازجة ومناسبة لضيوفنا.'],
                ],
                'pricing_tiers_en' => [
                    ['label' => '1 to 5 Guests (Comfort / Premium MPV)', 'price_idr' => 800000],
                    ['label' => '6 Guests (Innova Zenix / Reborn)', 'price_idr' => 950000],
                    ['label' => '7 to 12 Guests (Toyota Hiace)', 'price_idr' => 1550000],
                ],
                'pricing_tiers_ar' => [
                    ['label' => 'من 1 إلى 5 ضيوف (سيارة MPV عائلية)', 'price_idr' => 800000],
                    ['label' => '6 ضيوف (إنوفا زينيكس أو ريبورن)', 'price_idr' => 950000],
                    ['label' => 'من 7 إلى 12 ضيفاً (تويوتا هايس)', 'price_idr' => 1550000],
                ],
                'price_idr' => 800000,
                'main_image' => 'images/packages/uluwatu-southern.jpg',
                'gallery_images' => ['images/packages/uluwatu-southern.jpg', 'images/hero/uluwatu-sunset.jpg', 'images/gallery/jimbaran-dining.jpg'],
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'kintamani-volcano-tour',
                'category' => 'bali_full_day',
                'title_en' => 'Kintamani Volcano Tour',
                'title_ar' => 'جولة مرتفعات كينتاماني وبركان باتور',
                'duration_en' => '10 Hours',
                'duration_ar' => '10 ساعات',
                'duration_hours' => 10,
                'destinations_en' => 'Kintamani, Mount Batur Viewpoint, Coffee Plantation, Tegallalang',
                'destinations_ar' => 'كينتاماني، إطلالة جبل باتور، مزرعة القهوة البالية، تيغالالانغ',
                'short_description_en' => 'Cool highland air overlooking Mount Batur and Lake Batur, paired with coffee tasting and Tegallalang terraces.',
                'short_description_ar' => 'أجواء المرتفعات المعتدلة وإطلالة بانورامية على بركان وبحيرة باتور مع تذوق القهوة ومدرجات الأرز.',
                'description_en' => 'Head into Bali central highlands where crisp mountain air meets panoramic volcanic scenery. Enjoy views of Mount Batur and its caldera lake from Kintamani terraces, stop at a traditional Balinese coffee and spice garden, and wind back down through Tegallalang rice valley.',
                'description_ar' => 'انطلق نحو مرتفعات بالي الوسطى حيث الهواء النقي والمناظر البركانية البانورامية. استمتع بإطلالات جبل باتور وبحيرته من شرفات كينتاماني، مع محطة في مزرعة للقهوة والتوابل البالية، والمرور بمدرجات أرز تيغالالانغ في طريق العودة.',
                'itinerary_en' => [
                    ['time' => '08:00', 'title' => 'Hotel Pickup', 'detail' => 'Depart south Bali or Ubud toward the central highlands.'],
                    ['time' => '10:00', 'title' => 'Tegallalang Rice Terrace', 'detail' => 'Morning stop at the lush green terraces before highland ascent.'],
                    ['time' => '11:30', 'title' => 'Coffee Plantation Stop', 'detail' => 'Sample local Balinese teas, spices, and roasted coffee overlooking the forest.'],
                    ['time' => '13:00', 'title' => 'Kintamani & Mount Batur Viewpoint', 'detail' => 'Panoramic dining and viewing overlooking Mount Batur caldera and Lake Batur.'],
                    ['time' => '16:30', 'title' => 'Return to Hotel', 'detail' => 'Private drive back to your hotel or villa.'],
                ],
                'itinerary_ar' => [
                    ['time' => '08:00', 'title' => 'الاستلام من الفندق', 'detail' => 'المغادرة باتجاه المرتفعات الوسطى في بالي.'],
                    ['time' => '10:00', 'title' => 'مدرجات تيغالالانغ', 'detail' => 'توقف صباحي وسط المدرجات الخضراء قبل الصعود للمرتفعات.'],
                    ['time' => '11:30', 'title' => 'مزرعة القهوة والتوابل', 'detail' => 'تجربة تذوق القهوة البالية والشاي العشبي بإطلالة على الوادي.'],
                    ['time' => '13:00', 'title' => 'كينتاماني وإطلالة جبل باتور', 'detail' => 'استراحة مطلة مباشرة على البركان والبحيرة مع وقت للغداء.'],
                    ['time' => '16:30', 'title' => 'العودة إلى الإقامة', 'detail' => 'رحلة عودة هادئة إلى الفندق.'],
                ],
                'included_en' => ['Private Vehicle', 'Professional Driver', 'Fuel', 'Parking Fees'],
                'included_ar' => ['سيارة خاصة مكيفة', 'سائق محترف', 'الوقود', 'رسوم المواقف'],
                'excluded_en' => $commonExcludedEn,
                'excluded_ar' => $commonExcludedAr,
                'notes_en' => $commonNotesEn,
                'notes_ar' => $commonNotesAr,
                'faq_en' => [
                    ['q' => 'What is the weather like in Kintamani?', 'a' => 'Kintamani sits at higher elevation and is noticeably cooler than coastal Bali; bringing a light jacket is recommended.'],
                    ['q' => 'Is hiking required for the Mount Batur Viewpoint?', 'a' => 'No hiking is required. You view Mount Batur and Lake Batur comfortably from roadside viewpoints and cafes.'],
                ],
                'faq_ar' => [
                    ['q' => 'كيف يكون الطقس في منطقة كينتاماني؟', 'a' => 'تتميز كينتاماني بطقس أبرد من المناطق الساحلية، لذا يُنصح بإحضار سترة خفيفة.'],
                    ['q' => 'هل تتطلب الجولة تسلق الجبل سيراً على الأقدام؟', 'a' => 'لا، يمكن مشاهدة جبل وبحيرة باتور بكل راحة من الشرفات والمقاهي المطلة دون أي تسلق.'],
                ],
                'pricing_tiers_en' => [
                    ['label' => '1 to 5 Guests (Comfort / Premium MPV)', 'price_idr' => 850000],
                    ['label' => '6 Guests (Innova Zenix / Reborn)', 'price_idr' => 1000000],
                ],
                'pricing_tiers_ar' => [
                    ['label' => 'من 1 إلى 5 ضيوف (سيارة MPV عائلية)', 'price_idr' => 850000],
                    ['label' => '6 ضيوف (إنوفا زينيكس أو ريبورن)', 'price_idr' => 1000000],
                ],
                'price_idr' => 850000,
                'main_image' => 'images/packages/kintamani-volcano.jpg',
                'gallery_images' => ['images/packages/kintamani-volcano.jpg', 'images/gallery/ubud-coffee.jpg', 'images/packages/ubud-highlights.jpg'],
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'nusa-penida-west-tour',
                'category' => 'nusa_penida',
                'title_en' => 'Nusa Penida West Tour',
                'title_ar' => 'جولة غرب جزيرة نوسا بينيدا',
                'duration_en' => 'Full Day',
                'duration_ar' => 'يوم كامل',
                'duration_hours' => 11,
                'destinations_en' => 'Kelingking Beach, Broken Beach, Angel\'s Billabong, Crystal Bay',
                'destinations_ar' => 'شاطئ كيلينغكينغ، الشاطئ المكسور، أنجل بيلابونغ، خليج كريستال',
                'short_description_en' => 'Island day excursion across western Nusa Penida coastal cliffs, natural rock arches, and clear bays.',
                'short_description_ar' => 'رحلة بحرية وبرية ليوم كامل لاكتشاف أشهر المنحدرات الساحلية والخلجان الصافية في غرب نوسا بينيدا.',
                'description_en' => 'Discover the coastal cliffs and turquoise coves of West Nusa Penida. Includes private Bali hotel transfer to Sanur Harbor, coordination for fast boat crossing, and private air-conditioned transport on Nusa Penida island visiting Kelingking Beach, Broken Beach, Angel\'s Billabong, and Crystal Bay.',
                'description_ar' => 'اكتشف روعة السواحل الغربية لجزيرة نوسا بينيدا. تشمل الرحلة التوصيل الخاص من فندقك في بالي إلى ميناء سانور، وتنسيق القارب السريع ذهاباً وإياباً، وسيارة خاصة مكيفة داخل الجزيرة لزيارة شاطئ كيلينغكينغ، الشاطئ المكسور، أنجل بيلابونغ، وخليج كريستال.',
                'itinerary_en' => [
                    ['time' => '06:30', 'title' => 'Bali Hotel Pickup', 'detail' => 'Early pickup from your hotel for transfer to Sanur Harbor.'],
                    ['time' => '08:00', 'title' => 'Fast Boat to Nusa Penida', 'detail' => 'Sea crossing of roughly 45 minutes to the island harbor.'],
                    ['time' => '09:30', 'title' => 'Broken Beach & Angel\'s Billabong', 'detail' => 'Admire the natural coastal rock arch and tidal rock pool.'],
                    ['time' => '11:30', 'title' => 'Kelingking Beach Cliff Viewpoint', 'detail' => 'Iconic panoramic ridge view overlooking the white sand cove below.'],
                    ['time' => '14:30', 'title' => 'Crystal Bay', 'detail' => 'Relax on the palm-lined beach before returning to the harbor.'],
                    ['time' => '16:30', 'title' => 'Return Boat & Hotel Drop-off', 'detail' => 'Fast boat back to Sanur where your driver awaits.'],
                ],
                'itinerary_ar' => [
                    ['time' => '06:30', 'title' => 'الاستلام من الفندق في بالي', 'detail' => 'انطلاق مبكر نحو ميناء سانور.'],
                    ['time' => '08:00', 'title' => 'العبور بالقارب السريع', 'detail' => 'رحلة بحرية تستغرق نحو 45 دقيقة إلى جزيرة نوسا بينيدا.'],
                    ['time' => '09:30', 'title' => 'الشاطئ المكسور وأنجل بيلابونغ', 'detail' => 'مشاهدة القوس الصخري الطبيعي والبرك الساحلية الصافية.'],
                    ['time' => '11:30', 'title' => 'إطلالة شاطئ كيلينغكينغ', 'detail' => 'أشهر نقطة تصوير بانورامية فوق الخليج الفيروزي.'],
                    ['time' => '14:30', 'title' => 'خليج كريستال', 'detail' => 'وقت للاستجمام على الشاطئ قبل التوجه للميناء.'],
                    ['time' => '16:30', 'title' => 'العودة إلى بالي والفندق', 'detail' => 'العودة بالقارب السريع حيث ينتظركم السائق للتوصيل إلى الفندق.'],
                ],
                'included_en' => ['Private Bali Hotel Transfer', 'Nusa Penida Island Private Vehicle & Driver', 'Fast Boat Coordination (confirm inclusion on quote)', 'Fuel & Parking Fees'],
                'included_ar' => ['توصيل خاص من وإلى الفندق في بالي', 'سيارة خاصة مع سائق في جزيرة نوسا بينيدا', 'تنسيق تذاكر القارب السريع (يُؤكد في عرض السعر)', 'الوقود ورسوم المواقف'],
                'excluded_en' => ['Island Entrance & Conservation Fees', 'Meals', 'Personal Expenses'],
                'excluded_ar' => ['رسوم دخول الجزيرة والمحمية', 'الوجبات', 'المصاريف الشخصية'],
                'notes_en' => $commonNotesEn,
                'notes_ar' => $commonNotesAr,
                'faq_en' => [
                    ['q' => 'How long is the boat crossing to Nusa Penida?', 'a' => 'The fast boat crossing from Sanur takes approximately 40 to 50 minutes depending on sea conditions.'],
                    ['q' => 'Is this tour suitable for families with children or seniors?', 'a' => 'Viewpoints at Kelingking and Broken Beach are accessible near the parking area; walking down the steep cliff stairs to the sand is optional.'],
                ],
                'faq_ar' => [
                    ['q' => 'كم تستغرق رحلة القارب السريع إلى نوسا بينيدا؟', 'a' => 'تستغرق الرحلة من ميناء سانور قرابة 40 إلى 50 دقيقة حسب حالة البحر.'],
                    ['q' => 'هل تناسب الجولة العائلات والأطفال؟', 'a' => 'نعم، يمكن الاستمتاع بالإطلالات العلوية بسهولة قرب المواقف دون الحاجة للنزول عبر السلالم الصخرية.'],
                ],
                'pricing_tiers_en' => [
                    ['label' => 'Sample Full-Day Package (per quote)', 'price_idr' => 1200000],
                ],
                'pricing_tiers_ar' => [
                    ['label' => 'سعر الباقة التجريبي (حسب التأكيد)', 'price_idr' => 1200000],
                ],
                'price_idr' => 1200000,
                'main_image' => 'images/packages/nusa-penida-west.jpg',
                'gallery_images' => ['images/packages/nusa-penida-west.jpg'],
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'bali-airport-transfer',
                'category' => 'airport_transfer',
                'title_en' => 'Bali Airport Transfer',
                'title_ar' => 'خدمة التوصيل من وإلى مطار بالي',
                'duration_en' => 'One Way',
                'duration_ar' => 'اتجاه واحد',
                'duration_hours' => 2,
                'destinations_en' => 'Ngurah Rai International Airport to selected Bali areas',
                'destinations_ar' => 'مطار نغوراه راي الدولي إلى مختلف مناطق بالي',
                'short_description_en' => 'Punctual private pickup or drop-off at Ngurah Rai International Airport with flight tracking and luggage space.',
                'short_description_ar' => 'استقبال أو توصيل خاص ودقيق في الموعد من وإلى مطار نغوراه راي الدولي مع متابعة مواعيد الرحلات.',
                'description_en' => 'Arrive in Bali without waiting in taxi queues. Your driver monitors your flight arrival time at I Gusti Ngurah Rai International Airport (DPS), greets you at the arrival hall with a name sign, assists with luggage, and drives you directly to your hotel or villa.',
                'description_ar' => 'ابدأ إقامتك في بالي براحة بعيداً عن انتظار سيارات الأجرة. يتابع سائقنا موعد وصول رحلتك في مطار نغوراه راي الدولي، ويستقبلك عند صالة الوصول بلوحة ترحيبية مع المساعدة في الأمتعة والتوصيل المباشر إلى فندقك أو فيلتك.',
                'itinerary_en' => [
                    ['time' => 'Arrival', 'title' => 'Flight Monitoring & Meet-and-Greet', 'detail' => 'Driver meets you outside the arrival terminal with a clear name board.'],
                    ['time' => 'Direct Drive', 'title' => 'Private Transfer to Accommodation', 'detail' => 'Non-stop transfer in a clean air-conditioned vehicle with luggage space.'],
                ],
                'itinerary_ar' => [
                    ['time' => 'الوصول', 'title' => 'متابعة الرحلة والاستقبال الشخصي', 'detail' => 'ينتظركم السائق عند بوابة الخروج بلوحة تحمل اسمكم.'],
                    ['time' => 'التوصيل', 'title' => 'انتقال مباشر إلى مكان الإقامة', 'detail' => 'رحلة مريحة ومباشرة بسيارة مكيفة تتسع لأمتعتكم.'],
                ],
                'included_en' => ['Private Vehicle', 'Professional Driver', 'Fuel', 'Airport Parking Fees'],
                'included_ar' => ['سيارة خاصة مكيفة', 'سائق محترف', 'الوقود', 'رسوم مواقف المطار'],
                'excluded_en' => ['Extra Detour Stops (available upon arrangement)'],
                'excluded_ar' => ['محطات توقف إضافية (تُنسق مسبقاً)'],
                'notes_en' => $commonNotesEn,
                'notes_ar' => $commonNotesAr,
                'faq_en' => [
                    ['q' => 'What happens if my flight arrives late?', 'a' => 'Share your flight number when booking on WhatsApp so your driver can monitor delays and adjust pickup timing.'],
                    ['q' => 'Can I use the dedicated Airport Transfer calculator?', 'a' => 'Yes, visit our Airport Transfer page to select your destination zone and send all flight details directly to WhatsApp.'],
                ],
                'faq_ar' => [
                    ['q' => 'ماذا يحدث إذا تأخرت رحلة الطيران؟', 'a' => 'بإرسال رقم الرحلة عند الحجز عبر واتساب، يتابع السائق موعد الهبوط الفعلي ويضبط وقت الاستقبال تلقائياً.'],
                    ['q' => 'هل تتوفر حاسبة أسعار حسب المنطقة؟', 'a' => 'نعم، يمكنكم استخدام صفحة توصيل المطار المخصصة لتقدير السعر وإرسال بيانات الرحلة مباشرة عبر واتساب.'],
                ],
                'pricing_tiers_en' => [
                    ['label' => 'Kuta / Tuban / Jimbaran (from)', 'price_idr' => 250000],
                    ['label' => 'Seminyak / Legian / Nusa Dua (from)', 'price_idr' => 300000],
                    ['label' => 'Ubud / Uluwatu (from)', 'price_idr' => 450000],
                ],
                'pricing_tiers_ar' => [
                    ['label' => 'كوتا / توبان / جيمباران (ابتداءً من)', 'price_idr' => 250000],
                    ['label' => 'سيمينياك / نوسا دوا (ابتداءً من)', 'price_idr' => 300000],
                    ['label' => 'أوبود / أولواتو (ابتداءً من)', 'price_idr' => 450000],
                ],
                'price_idr' => 250000,
                'main_image' => 'images/services/airport-transfer.jpg',
                'gallery_images' => ['images/services/airport-transfer.jpg'],
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'bali-private-car-rental',
                'category' => 'daily_car_rental',
                'title_en' => 'Bali Private Car Rental',
                'title_ar' => 'تأجير سيارة خاصة مع سائق في بالي',
                'duration_en' => '10 Hours',
                'duration_ar' => '10 ساعات',
                'duration_hours' => 10,
                'destinations_en' => 'Private car with professional driver (Custom Bali itinerary)',
                'destinations_ar' => 'سيارة خاصة مع سائق محترف حسب خط سيرك الخاص في بالي',
                'short_description_en' => 'Flexible 10-hour private car and driver hire so you can explore Bali dining, beaches, villas, or shopping on your own schedule.',
                'short_description_ar' => 'استئجار مرن لمدة 10 ساعات مع سائق محترف لتخصيص برنامجك بين الشواطئ والمطاعم والتسوق والمنتجعات.',
                'description_en' => 'Ideal for guests who prefer complete freedom over their daily schedule. Choose your pickup time, destinations, dining stops, and shopping venues across Bali while your dedicated driver handles navigation, traffic, and parking.',
                'description_ar' => 'الخيار المثالي للضيوف الباحثين عن حرية تامة في جدولهم اليومي. اختر وقت الانطلاق والأماكن والمطاعم ومراكز التسوق التي تفضلها في بالي، بينما يتولى السائق المحترف القيادة والتنقل ومواقف السيارات.',
                'itinerary_en' => [
                    ['time' => 'Flexible', 'title' => 'Your Chosen Pickup Time', 'detail' => 'Start when it suits you from your hotel or private villa.'],
                    ['time' => '10 Hours', 'title' => 'Custom Bali Destinations', 'detail' => 'Visit beaches, cafes, family attractions, or shopping districts at your own pace.'],
                ],
                'itinerary_ar' => [
                    ['time' => 'مرن', 'title' => 'وقت الانطلاق حسب رغبتك', 'detail' => 'يصل السائق في الوقت الذي يناسبك إلى الفندق أو الفيلا.'],
                    ['time' => '10 ساعات', 'title' => 'برنامج مخصص بالكامل', 'detail' => 'زيارة الشواطئ والمقاهي والأسواق والأماكن العائلية بالوتيرة التي تفضلها.'],
                ],
                'included_en' => ['Private Vehicle', 'Professional Driver', 'Fuel', 'Parking Fees'],
                'included_ar' => ['سيارة خاصة مكيفة', 'سائق محترف', 'الوقود', 'رسوم المواقف'],
                'excluded_en' => $commonExcludedEn,
                'excluded_ar' => $commonExcludedAr,
                'notes_en' => $commonNotesEn,
                'notes_ar' => $commonNotesAr,
                'faq_en' => [
                    ['q' => 'Can I choose which vehicle model we use?', 'a' => 'Yes. Browse our Fleet page to select between Toyota Avanza, Innova Reborn, Innova Zenix, Hiace, or Alphard.'],
                    ['q' => 'What if we need the car longer than 10 hours?', 'a' => 'Overtime hours can be arranged directly with your driver or confirmed when booking on WhatsApp.'],
                ],
                'faq_ar' => [
                    ['q' => 'هل يمكنني اختيار نوع السيارة المناسبة لعائلتي؟', 'a' => 'نعم، يمكنكم تصفح صفحة الأسطول لاختيار السيارة المناسبة من أفانزا أو إنوفا أو هايس أو ألفارد.'],
                    ['q' => 'ماذا لو احتجنا السيارة لأكثر من 10 ساعات؟', 'a' => 'يمكن تمديد الساعات الإضافية بمرونة بالاتفاق المسبق أو مع السائق.'],
                ],
                'pricing_tiers_en' => [
                    ['label' => 'Toyota Avanza (10 Hours)', 'price_idr' => 650000],
                    ['label' => 'Toyota Innova Reborn (10 Hours)', 'price_idr' => 850000],
                    ['label' => 'Toyota Alphard (10 Hours)', 'price_idr' => 2500000],
                ],
                'pricing_tiers_ar' => [
                    ['label' => 'تويوتا أفانزا (10 ساعات)', 'price_idr' => 650000],
                    ['label' => 'تويوتا إنوفا ريبورن (10 ساعات)', 'price_idr' => 850000],
                    ['label' => 'تويوتا ألفارد (10 ساعات)', 'price_idr' => 2500000],
                ],
                'price_idr' => 650000,
                'main_image' => 'images/cars/toyota-alphard.jpg',
                'gallery_images' => ['images/cars/toyota-alphard.jpg', 'images/cars/toyota-innova-zenix.jpg'],
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => 'bali-3-days-2-nights-tour',
                'category' => 'multi_day',
                'title_en' => 'Bali 3 Days 2 Nights Tour',
                'title_ar' => 'برنامج بالي السياحي 3 أيام وليلتين',
                'duration_en' => '3 Days',
                'duration_ar' => '3 أيام',
                'duration_hours' => 72,
                'destinations_en' => 'Ubud, Kintamani, Uluwatu, Southern Bali',
                'destinations_ar' => 'أوبود، كينتاماني، أولواتو، وجنوب بالي',
                'short_description_en' => 'Three full days of coordinated private chauffeur travel covering Ubud highlands, Kintamani volcano views, and southern beaches.',
                'short_description_ar' => 'برنامج متكامل لمدة ثلاثة أيام مع سائق خاص يغطي أوبود ومرتفعات كينتاماني وشواطئ جنوب بالي وأولواتو.',
                'description_en' => 'A curated three-day private transport and touring itinerary covering Bali highlights without rushing. Day 1 focuses on Ubud cultural sights and rice terraces; Day 2 ascends to Kintamani volcano viewpoints and coffee estates; Day 3 explores the beaches of southern Bali and sunset at Uluwatu with Jimbaran Bay dinner.',
                'description_ar' => 'برنامج منظم لمدة ثلاثة أيام يجمع أبرز معالم بالي دون استعجال مع نفس السائق والسيارة الخاصة. يخصص اليوم الأول لمعالم أوبود ومدرجات الأرز، واليوم الثاني لمرتفعات كينتاماني وإطلالة البركان، واليوم الثالث لشواطئ جنوب بالي وغروب أولواتو وجيمباران.',
                'itinerary_en' => [
                    ['time' => 'Day 1', 'title' => 'Ubud & Cultural Heartland', 'detail' => 'Tegallalang Rice Terrace, Tirta Empul spring courtyard, Ubud Palace, and Ubud Market.'],
                    ['time' => 'Day 2', 'title' => 'Kintamani & Mount Batur', 'detail' => 'Scenic drive to Kintamani caldera viewpoint, Lake Batur vista, and local coffee tasting.'],
                    ['time' => 'Day 3', 'title' => 'Uluwatu & Southern Coast', 'detail' => 'Melasti Beach, Padang Padang Beach, Uluwatu Temple sunset, and Jimbaran Bay.'],
                ],
                'itinerary_ar' => [
                    ['time' => 'اليوم الأول', 'title' => 'أوبود والقلب الثقافي', 'detail' => 'مدرجات تيغالالانغ، تيرتا إمبول، قصر أوبود، والسوق التقليدي.'],
                    ['time' => 'اليوم الثاني', 'title' => 'كينتاماني وبركان باتور', 'detail' => 'جولة المرتفعات المطلة على بركان وبحيرة باتور مع زيارة مزارع القهوة.'],
                    ['time' => 'اليوم الثالث', 'title' => 'أولواتو وسواحل الجنوب', 'detail' => 'شاطئ ميلاستي وبادانغ بادانغ ومشاهدة الغروب في أولواتو وخليج جيمباران.'],
                ],
                'included_en' => ['Private Vehicle (3 Days)', 'Dedicated Professional Driver', 'Fuel', 'Parking Fees'],
                'included_ar' => ['سيارة خاصة لمدة 3 أيام', 'سائق محترف مخصص', 'الوقود', 'رسوم المواقف'],
                'excluded_en' => ['Hotel Accommodation', 'Entrance Tickets', 'Meals', 'Personal Expenses'],
                'excluded_ar' => ['الإقامة الفندقية', 'تذاكر دخول المعالم', 'الوجبات', 'المصاريف الشخصية'],
                'notes_en' => $commonNotesEn,
                'notes_ar' => $commonNotesAr,
                'faq_en' => [
                    ['q' => 'Does this 3-day tour include hotel booking?', 'a' => 'The sample price covers private vehicle and driver services for 3 days. Hotel accommodation can remain your own booking or be discussed separately.'],
                    ['q' => 'Can airport pickup and drop-off be combined into the 3-day schedule?', 'a' => 'Yes, let us know your arrival and departure flight times via WhatsApp so we can tailor Day 1 and Day 3 accordingly.'],
                ],
                'faq_ar' => [
                    ['q' => 'هل يشمل البرنامج حجز الفنادق؟', 'a' => 'السعر التجريبي يغطي السيارة الخاصة والسائق لمدة 3 أيام، ويمكنكم حجز الفندق المناسب لكم أو طلب التنسيق عبر واتساب.'],
                    ['q' => 'هل يمكن دمج استقبال المطار والتوصيل ضمن الأيام الثلاثة؟', 'a' => 'نعم، أرسل لنا مواعيد رحلتك عبر واتساب لتنسيق الاستقبال والختام بسلاسة.'],
                ],
                'pricing_tiers_en' => [
                    ['label' => '1 to 5 Guests (3 Days Private Transport)', 'price_idr' => 2500000],
                    ['label' => 'Upgraded Innova Zenix / Alphard', 'price_idr' => 3500000],
                ],
                'pricing_tiers_ar' => [
                    ['label' => 'من 1 إلى 5 ضيوف (3 أيام نقل خاص)', 'price_idr' => 2500000],
                    ['label' => 'ترقية إلى إنوفا زينيكس أو ألفارد', 'price_idr' => 3500000],
                ],
                'price_idr' => 2500000,
                'main_image' => 'images/packages/bali-multiday.jpg',
                'gallery_images' => ['images/packages/bali-multiday.jpg', 'images/packages/ubud-highlights.jpg', 'images/packages/uluwatu-southern.jpg'],
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($packages as $pkg) {
            TourPackage::query()->updateOrCreate(['slug' => $pkg['slug']], $pkg);
        }
    }

    private function seedVehicles(): void
    {
        $vehicles = [
            [
                'slug' => 'toyota-avanza',
                'name_en' => 'Avanza / Xenia Facelift',
                'name_ar' => 'تويوتا أفانزا / دايهاتسو زينيا',
                'category_en' => 'Comfort MPV',
                'category_ar' => 'سيارة عائلية مريحة (MPV)',
                'passenger_capacity_en' => '4 Passengers (max 7 without luggage)',
                'passenger_capacity_ar' => '4 ركاب (حد أقصى 7 بدون أمتعة)',
                'luggage_capacity_en' => '3 Medium Bags',
                'luggage_capacity_ar' => '3 حقائب متوسطة',
                'transmission_en' => 'Automatic',
                'transmission_ar' => 'أوتوماتيك',
                'facilities_en' => ['Brand-New Minivan with AC', 'Driver & Fuel Included'],
                'facilities_ar' => ['سيارة حديثة مكيفة', 'شامل السائق والوقود'],
                'price_idr' => 560000,
                'price_unit_en' => '10 Hours',
                'price_unit_ar' => '10 ساعات',
                'image' => 'images/cars/toyota-avanza.jpg',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'suzuki-xl7',
                'name_en' => 'Suzuki XL7',
                'name_ar' => 'سوزوكي إكس إل 7',
                'category_en' => 'Comfort SUV Crossover',
                'category_ar' => 'سيارة عائلية SUV مريحة',
                'passenger_capacity_en' => '4-6 Passengers',
                'passenger_capacity_ar' => '4 إلى 6 ركاب',
                'luggage_capacity_en' => '3 Medium Bags',
                'luggage_capacity_ar' => '3 حقائب متوسطة',
                'transmission_en' => 'Automatic',
                'transmission_ar' => 'أوتوماتيك',
                'facilities_en' => ['Air Conditioning', 'Spacious Crossover Cabin'],
                'facilities_ar' => ['تكييف هواء قوي', 'مقصورة عائلية مريحة'],
                'price_idr' => 560000,
                'price_unit_en' => '10 Hours',
                'price_unit_ar' => '10 ساعات',
                'image' => 'images/cars/suzuki-xl7.jpg',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'toyota-innova-reborn',
                'name_en' => 'Toyota Innova Reborn',
                'name_ar' => 'تويوتا إنوفا ريبورن',
                'category_en' => 'Premium MPV',
                'category_ar' => 'سيارة عائلية فاخرة (MPV)',
                'passenger_capacity_en' => '6 Passengers',
                'passenger_capacity_ar' => '6 ركاب',
                'luggage_capacity_en' => '4 Medium Bags',
                'luggage_capacity_ar' => '4 حقائب متوسطة',
                'transmission_en' => 'Automatic',
                'transmission_ar' => 'أوتوماتيك',
                'facilities_en' => ['Air Conditioning', 'Spacious Cabin', 'Comfortable Seats'],
                'facilities_ar' => ['تكييف هواء مزدوج', 'مقصورة واسعة', 'مقاعد مريحة'],
                'price_idr' => 800000,
                'price_unit_en' => '10 Hours',
                'price_unit_ar' => '10 ساعات',
                'image' => 'images/cars/toyota-innova-reborn.jpg',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'toyota-innova-zenix',
                'name_en' => 'Toyota Innova Zenix',
                'name_ar' => 'تويوتا إنوفا زينيكس',
                'category_en' => 'Luxury MPV',
                'category_ar' => 'سيارة MPV فاخرة',
                'passenger_capacity_en' => '6 Passengers',
                'passenger_capacity_ar' => '6 ركاب',
                'luggage_capacity_en' => '4 Medium Bags',
                'luggage_capacity_ar' => '4 حقائب متوسطة',
                'transmission_en' => 'Automatic',
                'transmission_ar' => 'أوتوماتيك',
                'facilities_en' => ['Premium Interior', 'Spacious Cabin', 'Air Conditioning'],
                'facilities_ar' => ['مقصورة داخلية فاخرة', 'مساحة رحبة', 'تكييف متطور'],
                'price_idr' => 960000,
                'price_unit_en' => '10 Hours',
                'price_unit_ar' => '10 ساعات',
                'image' => 'images/cars/toyota-innova-zenix.jpg',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'toyota-hiace-commuter',
                'name_en' => 'Toyota Hiace Commuter',
                'name_ar' => 'تويوتا هايس كوميتر',
                'category_en' => 'Minibus',
                'category_ar' => 'حافلة سياحية صغيرة (ميني باص)',
                'passenger_capacity_en' => '12-14 Passengers',
                'passenger_capacity_ar' => '12 إلى 14 راكباً',
                'luggage_capacity_en' => '8 Medium Bags',
                'luggage_capacity_ar' => '8 حقائب متوسطة',
                'transmission_en' => 'Manual',
                'transmission_ar' => 'يدوي',
                'facilities_en' => ['Air Conditioning', 'Spacious Seating'],
                'facilities_ar' => ['تكييف شامل', 'مقاعد واسعة للمجموعات'],
                'price_idr' => 1200000,
                'price_unit_en' => '10 Hours',
                'price_unit_ar' => '10 ساعات',
                'image' => 'images/cars/toyota-hiace-commuter.jpg',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'toyota-hiace-premio',
                'name_en' => 'Toyota Hiace Premio',
                'name_ar' => 'تويوتا هايس بريميو',
                'category_en' => 'Premium Minibus',
                'category_ar' => 'ميني باص تنفيذي فاخر',
                'passenger_capacity_en' => '10-12 Passengers',
                'passenger_capacity_ar' => '10 إلى 12 راكباً',
                'luggage_capacity_en' => '8 Medium Bags',
                'luggage_capacity_ar' => '8 حقائب متوسطة',
                'transmission_en' => 'Manual',
                'transmission_ar' => 'يدوي',
                'facilities_en' => ['Premium Interior', 'Comfortable Seating', 'Air Conditioning'],
                'facilities_ar' => ['تصميم داخلي فاخر', 'مقاعد مريحة', 'تكييف عالي الكفاءة'],
                'price_idr' => 1440000,
                'price_unit_en' => '10 Hours',
                'price_unit_ar' => '10 ساعات',
                'image' => 'images/cars/toyota-hiace-premio.jpg',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => 'toyota-alphard',
                'name_en' => 'Toyota Alphard',
                'name_ar' => 'تويوتا ألفارد',
                'category_en' => 'Luxury MPV',
                'category_ar' => 'سيارة كبار الشخصيات الفاخرة',
                'passenger_capacity_en' => '5-6 Passengers',
                'passenger_capacity_ar' => '5 إلى 6 ركاب',
                'luggage_capacity_en' => '3 Medium Bags',
                'luggage_capacity_ar' => '3 حقائب متوسطة',
                'transmission_en' => 'Automatic',
                'transmission_ar' => 'أوتوماتيك',
                'facilities_en' => ['Luxury Interior', 'Captain Seats', 'Premium Comfort'],
                'facilities_ar' => ['مقصورة فخمة', 'مقاعد كابتن تنفيذية', 'راحة استثنائية'],
                'price_idr' => 2400000,
                'price_unit_en' => '10 Hours',
                'price_unit_ar' => '10 ساعات',
                'image' => 'images/cars/toyota-alphard.jpg',
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::query()->updateOrCreate(['slug' => $vehicle['slug']], $vehicle);
        }
    }

    private function seedAirportZones(): void
    {
        $zones = [
            ['area_en' => 'Kuta / Tuban / Jimbaran', 'area_ar' => 'كوتا / توبان / جيمباران', 'estimated_time_en' => '15-30 mins', 'estimated_time_ar' => '15-30 دقيقة', 'price_idr' => 250000, 'sort_order' => 1],
            ['area_en' => 'Seminyak / Legian', 'area_ar' => 'سيمينياك / ليغيان', 'estimated_time_en' => '25-45 mins', 'estimated_time_ar' => '25-45 دقيقة', 'price_idr' => 300000, 'sort_order' => 2],
            ['area_en' => 'Nusa Dua / Tanjung Benoa', 'area_ar' => 'نوسا دوا / تانجونغ بينوا', 'estimated_time_en' => '25-40 mins', 'estimated_time_ar' => '25-40 دقيقة', 'price_idr' => 320000, 'sort_order' => 3],
            ['area_en' => 'Sanur', 'area_ar' => 'سانور', 'estimated_time_en' => '30-45 mins', 'estimated_time_ar' => '30-45 دقيقة', 'price_idr' => 320000, 'sort_order' => 4],
            ['area_en' => 'Canggu / Berawa', 'area_ar' => 'تشانغو / بيراوا', 'estimated_time_en' => '45-70 mins', 'estimated_time_ar' => '45-70 دقيقة', 'price_idr' => 380000, 'sort_order' => 5],
            ['area_en' => 'Uluwatu / Pecatu / Ungasan', 'area_ar' => 'أولواتو / بيكاتو / أونغاسان', 'estimated_time_en' => '45-65 mins', 'estimated_time_ar' => '45-65 دقيقة', 'price_idr' => 420000, 'sort_order' => 6],
            ['area_en' => 'Ubud Central', 'area_ar' => 'وسط أوبود', 'estimated_time_en' => '75-95 mins', 'estimated_time_ar' => '75-95 دقيقة', 'price_idr' => 450000, 'sort_order' => 7],
            ['area_en' => 'Ubud North / Payangan', 'area_ar' => 'شمال أوبود / بايانغان', 'estimated_time_en' => '90-110 mins', 'estimated_time_ar' => '90-110 دقيقة', 'price_idr' => 520000, 'sort_order' => 8],
        ];

        foreach ($zones as $zone) {
            AirportTransferZone::query()->updateOrCreate(['area_en' => $zone['area_en']], $zone);
        }
    }

    private function seedGallery(): void
    {
        $items = [
            [
                'category' => 'travel_experiences',
                'title_en' => 'Family Departure Assistance in Bali',
                'title_ar' => 'توصيل العائلة وتوديعهم في بالي',
                'caption_en' => 'Warm chauffeur assistance for families departing from Bali.',
                'caption_ar' => 'مرافقة وخدمة دافئة للعائلات عند المغادرة في بالي.',
                'image' => 'images/gallery/guest-01.jpg',
                'sort_order' => 1,
            ],
            [
                'category' => 'bali_destinations',
                'title_en' => 'South Bali Oceanfront Viewpoint',
                'title_ar' => 'إطلالة ساحل جنوب بالي مع الضيوف',
                'caption_en' => 'Sunny coastal touring overlooking southern Bali turquoise waters.',
                'caption_ar' => 'جولة ساحلية مشمسة مع إطلالة على المحيط في جنوب بالي.',
                'image' => 'images/gallery/guest-02.jpg',
                'sort_order' => 2,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Bali Arrival Meet & Greet',
                'title_ar' => 'الاستقبال والترحيب عند الوصول',
                'caption_en' => 'Friendly pickup service upon arrival in Bali.',
                'caption_ar' => 'استقبال ودود وترحيب بالضيوف فور الوصول إلى بالي.',
                'image' => 'images/gallery/guest-03.jpg',
                'sort_order' => 3,
            ],
            [
                'category' => 'vehicles',
                'title_en' => 'Comfortable Cabin With Private Driver',
                'title_ar' => 'رحلة مريحة داخل السيارة الخاصة',
                'caption_en' => 'Relaxed air-conditioned cabin ride between Bali sightseeing stops.',
                'caption_ar' => 'أجواء سفر مريحة داخل سيارة مكيفة مع السائق الخاص.',
                'image' => 'images/gallery/guest-04.jpg',
                'sort_order' => 4,
            ],
            [
                'category' => 'bali_destinations',
                'title_en' => 'Bali Jungle Waterfall Adventure',
                'title_ar' => 'مغامرة الشلالات والطبيعة في بالي',
                'caption_en' => 'Guided day excursion exploring Bali tropical waterfalls.',
                'caption_ar' => 'جولة استكشافية ممتعة وسط شلالات وطبيعة بالي الخلابة.',
                'image' => 'images/gallery/guest-05.jpg',
                'sort_order' => 5,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Evening Guest Welcome',
                'title_ar' => 'استقبال مسائي للضيوف في بالي',
                'caption_en' => 'Dedicated evening greeting and luggage handling.',
                'caption_ar' => 'خدمة استقبال مسائية مع المساعدة في الأمتعة.',
                'image' => 'images/gallery/guest-06.jpg',
                'sort_order' => 6,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Smiling Hospitality in Bali',
                'title_ar' => 'ضيافة وترحيب حار بضيوفنا في بالي',
                'caption_en' => 'Warm greeting for Middle Eastern guests visiting Bali.',
                'caption_ar' => 'استقبال حار ومبتسم للضيوف العرب عند وصولهم بالي.',
                'image' => 'images/gallery/guest-07.jpg',
                'sort_order' => 7,
            ],
            [
                'category' => 'vehicles',
                'title_en' => 'Guests With Suzuki XL7 Fleet',
                'title_ar' => 'ضيوفنا مع سيارة سوزوكي XL7 الخاصة',
                'caption_en' => 'Spacious private SUV ready for full-day sightseeing.',
                'caption_ar' => 'سيارة دفع رباعي عائلية جاهزة للجولات اليومية الخاصة.',
                'image' => 'images/gallery/guest-08.jpg',
                'sort_order' => 8,
            ],
            [
                'category' => 'bali_destinations',
                'title_en' => 'River Rafting Excursion With Driver',
                'title_ar' => 'تجربة التجديف النهري في بالي',
                'caption_en' => 'Private driver support for outdoor river rafting trips in Ubud.',
                'caption_ar' => 'مرافقة السائق لأنشطة التجديف والمغامرات النهرية في أوبود.',
                'image' => 'images/gallery/guest-09.jpg',
                'sort_order' => 9,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Dining & Restaurant Stopover',
                'title_ar' => 'توقف لتناول الطعام في مطاعم بالي',
                'caption_en' => 'Relaxed evening dinner stop coordinated along guests route.',
                'caption_ar' => 'وقفة عشاء مريحة في مطاعم مختارة على خط سير الرحلة.',
                'image' => 'images/gallery/guest-10.jpg',
                'sort_order' => 10,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Dedicated Personal Driver Care',
                'title_ar' => 'اهتمام شخصي ومستمر بالضيوف',
                'caption_en' => 'Friendly accompaniment throughout every Bali itinerary.',
                'caption_ar' => 'مرافقة ودودة وموثوقة طوال برنامج رحلتك في بالي.',
                'image' => 'images/gallery/guest-11.jpg',
                'sort_order' => 11,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Seamless Pickup & Drop-Off',
                'title_ar' => 'استلام وتوصيل سلس ومنظم',
                'caption_en' => 'Punctual private chauffeur pickup for Bali excursions.',
                'caption_ar' => 'التزام تام بالمواعيد لرحلات وجولات بالي الخاصة.',
                'image' => 'images/gallery/guest-12.jpg',
                'sort_order' => 12,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Family Group Welcome in Bali',
                'title_ar' => 'استقبال مجموعة عائلية في بالي',
                'caption_en' => 'Welcoming extended family travelers with spacious transport.',
                'caption_ar' => 'ترحيب بالعائلات الكبيرة مع سيارات واسعة ومريحة.',
                'image' => 'images/gallery/guest-13.jpg',
                'sort_order' => 13,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Smooth Send-Off Service',
                'title_ar' => 'خدمة توديع سلسة بعد انتهاء الرحلة',
                'caption_en' => 'Stress-free departure assistance after memorable Bali holidays.',
                'caption_ar' => 'مرافقة منظمة للمغادرة بعد عطلة لا تُنسى في بالي.',
                'image' => 'images/gallery/guest-14.jpg',
                'sort_order' => 14,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Returning Happy Travelers',
                'title_ar' => 'سعادة الضيوف مع خدمة أرابيان ستار',
                'caption_en' => 'Guests sharing smiles after private island sightseeing.',
                'caption_ar' => 'لقطة تذكارية توثق رضا ضيوفنا بعد جولة سياحية في بالي.',
                'image' => 'images/gallery/guest-15.jpg',
                'sort_order' => 15,
            ],
            [
                'category' => 'vehicles',
                'title_en' => 'Suzuki XL7 Day Charter',
                'title_ar' => 'تأجير سوزوكي XL7 لجولة يومية',
                'caption_en' => 'Clean Suzuki XL7 private SUV ready for city and shopping stops.',
                'caption_ar' => 'سيارة سوزوكي XL7 أنيقة وجاهزة للتسوق والجولات الخاصة.',
                'image' => 'images/gallery/guest-16.jpg',
                'sort_order' => 16,
            ],
            [
                'category' => 'travel_experiences',
                'title_en' => 'Teamwork & Guest Satisfaction',
                'title_ar' => 'روح الفريق ورضا الضيوف في بالي',
                'caption_en' => 'Dedicated private crew serving guests from the Middle East.',
                'caption_ar' => 'فريق متخصص في خدمة ضيوف الشرق الأوسط بكل احترافية.',
                'image' => 'images/gallery/guest-17.jpg',
                'sort_order' => 17,
            ],
            [
                'category' => 'vehicles',
                'title_en' => 'Evening Suzuki XL7 Private Transfer',
                'title_ar' => 'توصيل مسائي بسيارة سوزوكي XL7',
                'caption_en' => 'Reliable evening chauffeur service with spacious luggage boot.',
                'caption_ar' => 'خدمة مسائية موثوقة مع مساحة رحبة للأمتعة والركاب.',
                'image' => 'images/gallery/guest-18.jpg',
                'sort_order' => 18,
            ],
        ];

        GalleryItem::query()->whereNotIn('image', array_column($items, 'image'))->delete();

        foreach ($items as $item) {
            GalleryItem::query()->updateOrCreate(['title_en' => $item['title_en']], $item);
        }
    }

    private function seedReviews(): void
    {
        Review::query()->where('is_placeholder', true)->delete();

        $samples = [
            [
                'author_name' => 'Faisal Al-Harbi',
                'origin_country_en' => 'Saudi Arabia',
                'origin_country_ar' => 'السعودية',
                'rating' => 5,
                'content_en' => 'Spotless Toyota Innova Zenix and a very polite, patient driver throughout our 4 days in Ubud and Uluwatu. Clear WhatsApp confirmation with zero hidden charges.',
                'content_ar' => 'سيارة تويوتا إنوفا زينيكس نظيفة جداً وسائق مهذب وصبور طوال 4 أيام في أوبود وأولواتو. التأكيد عبر واتساب كان واضحاً وبدون أي رسوم خفية.',
                'is_placeholder' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'author_name' => 'Abdullah Al-Mansoor',
                'origin_country_en' => 'UAE',
                'origin_country_ar' => 'الإمارات',
                'rating' => 5,
                'content_en' => 'Our family felt completely comfortable from pickup until drop-off. The driver knew great halal restaurants around Kuta and Seminyak and accommodated our prayer times smoothly.',
                'content_ar' => 'شعرت عائلتنا براحة تامة من لحظة الاستقبال حتى التوصيل. السائق ساعدنا في اختيار أفضل المطاعم الحلال في كوتا وسيمينياك ومراعاة أوقات الصلاة بكل مرونة.',
                'is_placeholder' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'author_name' => 'Noura & Tariq Al-Sabah',
                'origin_country_en' => 'Kuwait',
                'origin_country_ar' => 'الكويت',
                'rating' => 5,
                'content_en' => 'Booked the Hiace Premio for our family group of 9 guests. Air conditioning worked great, plenty of space for suitcases, and paying cash on arrival was simple and stress-free.',
                'content_ar' => 'حجزنا حافلة هايس بريميو لعائلتنا المكونة من 9 أفراد. التكييف ممتاز ومساحة الأمتعة واسعة، والدفع نقداً عند الوصول كان في غاية السهولة والوضوح.',
                'is_placeholder' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($samples as $review) {
            Review::query()->updateOrCreate(['author_name' => $review['author_name']], $review);
        }
    }

    private function seedDrivers(): void
    {
        $drivers = [
            [
                'name' => 'Lead Coordinator [Placeholder]',
                'role_en' => 'Driver Team Coordinator',
                'role_ar' => 'منسق فريق السائقين',
                'languages_en' => 'English, Indonesian',
                'languages_ar' => 'الإنجليزية، الإندونيسية',
                'photo' => 'images/drivers/driver-lead.jpg',
                'is_lead' => true,
                'is_placeholder' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Driver Profile 01 [Placeholder]',
                'role_en' => 'Private Tour Driver',
                'role_ar' => 'سائق جولات خاصة',
                'languages_en' => 'English, Indonesian',
                'languages_ar' => 'الإنجليزية، الإندونيسية',
                'photo' => 'images/drivers/driver-1.jpg',
                'is_lead' => false,
                'is_placeholder' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Driver Profile 02 [Placeholder]',
                'role_en' => 'Private Tour Driver',
                'role_ar' => 'سائق جولات خاصة',
                'languages_en' => 'English, Indonesian',
                'languages_ar' => 'الإنجليزية، الإندونيسية',
                'photo' => 'images/drivers/driver-2.jpg',
                'is_lead' => false,
                'is_placeholder' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Driver Profile 03 [Placeholder]',
                'role_en' => 'Airport & Charter Driver',
                'role_ar' => 'سائق المطار والتنقلات',
                'languages_en' => 'English, Indonesian',
                'languages_ar' => 'الإنجليزية، الإندونيسية',
                'photo' => 'images/drivers/driver-3.jpg',
                'is_lead' => false,
                'is_placeholder' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Driver Profile 04 [Placeholder]',
                'role_en' => 'Family MPV Driver',
                'role_ar' => 'سائق سيارات العائلات',
                'languages_en' => 'English, Indonesian',
                'languages_ar' => 'الإنجليزية، الإندونيسية',
                'photo' => 'images/drivers/driver-4.jpg',
                'is_lead' => false,
                'is_placeholder' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Driver Profile 05 [Placeholder]',
                'role_en' => 'Executive Minibus Driver',
                'role_ar' => 'سائق الحافلات السياحية',
                'languages_en' => 'English, Indonesian',
                'languages_ar' => 'الإنجليزية، الإندونيسية',
                'photo' => 'images/drivers/driver-5.jpg',
                'is_lead' => false,
                'is_placeholder' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($drivers as $driver) {
            Driver::query()->updateOrCreate(['name' => $driver['name']], $driver);
        }
    }
}
