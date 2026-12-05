<?php

return [
    'brand' => 'Arabian Star Bali',
    'tagline' => 'Private Bali Tours & Chauffeur Service',
    'book_direct' => 'Book Direct',
    'need_help_chat' => 'Need Help? Chat with us',
    'send_email_cta' => 'Or Send Us a Message',
    'call_whatsapp_label' => 'Call & WhatsApp',

    'welcome' => [
        'heading' => 'Welcome to Arabian Star Bali',
        'body' => 'Travel across Bali for 10 hours with fuel and parking included. No deposit is required, and you pay cash directly when you meet your driver.',
        'prompt' => 'Talk with us to personalize your Bali trip based on your schedule.',
    ],

    'fleet_band' => [
        'summary' => 'Travel around Bali with a courteous English-speaking driver and clean air-conditioned vehicles. Enjoy transparent rates, flexible routing, no deposit required, and no hidden costs.',
        'cta' => 'Book a Car Now',
    ],

    'highlight_band' => [
        'heading' => 'Included With Every Private Charter',
        'points' => [
            'No deposit required when reserving your dates via WhatsApp',
            'Fuel, parking fees, and private driver included in every 10-hour tour',
            'Halal dining stops and prayer breaks arranged on request',
        ],
    ],

    'tour_band' => [
        'summary' => 'Plan your own itinerary or choose one of our curated day tours across Ubud, Uluwatu, Kintamani, and Nusa Penida. Your driver helps recommend timing so you get the most out of your day.',
        'cta' => 'Explore Tour Packages',
    ],

    'drivers' => [
        'heading' => 'Our Team Drivers',
        'subheading' => 'Placeholder driver roster below can be replaced with verified driver photos, names, and spoken languages in Admin Dashboard.',
        'scroll_top' => 'Scroll to top',
    ],

    // Navigation
    'nav' => [
        'home' => 'Home',
        'packages' => 'Packages',
        'cars' => 'Cars',
        'gallery' => 'Gallery',
        'about' => 'About Us',
        'contact' => 'Contact',
        'airport_transfer' => 'Airport Transfer',
        'how_to_book' => 'How to Book',
        'book_whatsapp' => 'Book on WhatsApp',
        'menu' => 'Menu',
        'close_menu' => 'Close menu',
        'skip_to_content' => 'Skip to main content',
    ],

    // Hero
    'hero' => [
        'headline' => 'Discover Bali in Comfort & Luxury',
        'subheadline' => 'Experience the beauty of Bali with our private tours, comfortable vehicles, and professional drivers.',
        'cta_packages' => 'Explore Our Packages',
        'cta_whatsapp' => 'Book on WhatsApp',
        'image_alt' => 'Uluwatu cliffside temple overlooking the Indian Ocean in Bali at golden sunset',
        'points' => [
            'No Deposit Required',
            'Pay Cash to Driver',
            'Fuel & Parking Included',
        ],
    ],

    // Services
    'services' => [
        'section_label' => 'Our Services',
        'heading' => 'Private Travel Services Across Bali',
        'subheading' => 'Tailored private transportation and guided day excursions arranged around your pace and schedule.',
        'explore_more' => 'Explore More',
        'items' => [
            [
                'title' => 'Private Bali Tour',
                'description' => 'Curated full-day itineraries across Ubud, Uluwatu, Kintamani, and Nusa Penida with a private driver.',
                'image' => 'images/packages/ubud-highlights.jpg',
                'route' => 'packages.index',
                'params' => ['category' => 'bali_full_day'],
            ],
            [
                'title' => 'Airport Transfer',
                'description' => 'Direct pickup and drop-off at Ngurah Rai International Airport with flight tracking and luggage assistance.',
                'image' => 'images/services/airport-transfer.jpg',
                'route' => 'airport-transfer.index',
                'params' => [],
            ],
            [
                'title' => 'Private Car Rental',
                'description' => 'Air-conditioned MPVs, executive minivans, and VIP vehicles rented with a dedicated Bali chauffeur.',
                'image' => 'images/cars/toyota-alphard.jpg',
                'route' => 'cars.index',
                'params' => [],
            ],
            [
                'title' => 'Multi-Day Tour',
                'description' => 'Coordinated multi-day Bali itineraries combining highlands, cultural sites, and coastal resorts.',
                'image' => 'images/packages/bali-multiday.jpg',
                'route' => 'packages.index',
                'params' => ['category' => 'multi_day'],
            ],
        ],
    ],

    // Popular Packages
    'home_packages' => [
        'section_label' => 'Curated Itineraries',
        'heading' => 'Popular Tour Packages',
        'subheading' => 'Sample rates below are for demonstration and can be customized to your hotel location and group size.',
        'view_all' => 'View All Packages',
    ],

    // Why Choose Us
    'why' => [
        'section_label' => 'Service Standards',
        'heading' => 'Why Travel With Arabian Star Bali',
        'subheading' => 'Designed for international and Middle Eastern travelers seeking privacy, clarity, and comfort on the road.',
        'how_to_book_cta' => 'See How Booking Works',
        'items' => [
            [
                'title' => 'Professional Drivers',
                'detail' => 'Courteous English-speaking Bali drivers experienced with international families and guests.',
            ],
            [
                'title' => 'Comfortable Vehicles',
                'detail' => 'Clean, air-conditioned MPVs and minibuses suited for couples, families, and larger groups.',
            ],
            [
                'title' => 'Flexible Itinerary',
                'detail' => 'Adjust pickup times, sightseeing duration, dining stops, and prayer breaks during your day.',
            ],
            [
                'title' => 'Transparent Pricing',
                'detail' => 'Clear quotes confirmed via WhatsApp before your trip, with fuel and parking included.',
            ],
            [
                'title' => 'Easy WhatsApp Booking',
                'detail' => 'Send your dates and preferences directly on WhatsApp without lengthy checkout forms.',
            ],
            [
                'title' => 'Friendly Service for International Guests',
                'detail' => 'Attentive hospitality attuned to cultural preferences, family comfort, and halal dining requests.',
            ],
        ],
    ],

    // Testimonials
    'reviews' => [
        'section_label' => 'Guest Feedback',
        'heading' => 'Guest Reviews',
        'subheading' => 'Verified reviews from guests who have traveled with Arabian Star Bali will appear in this space.',
        'placeholder_label' => 'Review Placeholder',
        'placeholder_text' => 'Customer review will be displayed here',
    ],

    // Packages Page
    'packages' => [
        'page_title' => 'Bali Tour Packages',
        'page_subtitle' => 'Filter private day tours, Nusa Penida excursions, airport transfers, and multi-day trips. Listed prices are editable demonstration rates.',
        'all_categories' => 'All Categories',
        'search_label' => 'Search packages',
        'search_placeholder' => 'Search destination or tour name...',
        'duration_label' => 'Duration',
        'all_durations' => 'All Durations',
        'duration_one_way' => 'One Way Transfer',
        'duration_full_day' => 'Full Day (10-11 Hours)',
        'duration_multi_day' => 'Multi-Day (2+ Days)',
        'sort_label' => 'Sort by price',
        'sort_default' => 'Recommended Order',
        'sort_low' => 'Price: Low to High',
        'sort_high' => 'Price: High to Low',
        'apply_filters' => 'Apply Filters',
        'reset_filters' => 'Reset',
        'price_from' => 'Price From',
        'duration' => 'Duration',
        'destinations' => 'Destinations',
        'view_details' => 'View Details',
        'book_whatsapp' => 'Book on WhatsApp',
        'empty_title' => 'No matching packages found',
        'empty_body' => 'No tour packages matched your current search or filter selection. Reset filters to view all available tours.',
        'demo_notice' => 'Note: Displayed prices and itineraries are sample demonstration data and can be updated from the Admin Dashboard.',
    ],

    // Package Detail Page
    'package_detail' => [
        'breadcrumb_packages' => 'Packages',
        'overview' => 'Tour Overview',
        'itinerary' => 'Destination Itinerary',
        'included' => "What's Included",
        'excluded' => "What's Excluded",
        'pricing_tiers' => 'Indicative Rates by Group Size',
        'important_notes' => 'Important Notes',
        'faq' => 'Frequently Asked Questions',
        'booking_card_title' => 'Reserve This Tour',
        'booking_card_note' => 'No deposit required. Confirm availability and final pickup details directly via WhatsApp.',
        'starting_from' => 'Starting From',
        'book_now' => 'Book on WhatsApp',
        'need_custom' => 'Need a custom pickup time or larger vehicle? Mention it in your WhatsApp message.',
    ],

    // Cars Page
    'cars' => [
        'page_title' => 'Our Fleet & Private Car Rental',
        'page_subtitle' => 'Air-conditioned private vehicles with driver in Bali. Choose a vehicle suited to your passenger count and luggage.',
        'dummy_disclaimer' => 'Demonstration Notice: Vehicle lineup and listed 10-hour rates are sample placeholder figures for preview purposes, not confirmed fleet ownership or official final tariffs.',
        'category' => 'Category',
        'passengers' => 'Passengers',
        'luggage' => 'Luggage',
        'transmission' => 'Transmission',
        'facilities' => 'Facilities',
        'rate_label' => 'Sample Rate',
        'half_day_label' => 'Half Day',
        'half_day_value' => 'On Request',
        'overtime_label' => 'Overtime',
        'overtime_value' => '10% per hour (sample rate)',
        'included_note' => 'Driver & Fuel Included',
        'book_car' => 'Book This Car',
        'empty_title' => 'No vehicles currently listed',
        'empty_body' => 'Check back shortly or contact us on WhatsApp for available vehicle options.',
        'policy_title' => 'Charter & Coverage Area Policy',
        'policy_coverage_title' => 'Standard Pickup & Drop-Off Areas',
        'policy_coverage_body' => 'Standard day charter rates apply for pickups and sightseeing within Kuta, Seminyak, Canggu, Nusa Dua, Jimbaran, Sanur, Uluwatu, and Ubud.',
        'policy_hours_title' => 'Driver Working Hours & Overtime',
        'policy_hours_body' => 'Full-day private charters cover up to 10 consecutive hours per day. Extended hours can be arranged with your driver based on the agreed confirmation rate.',
        'policy_remote_title' => 'Remote Area Routes (North, East & West Bali)',
        'policy_remote_body' => 'Full-day routes reaching Lovina, Bedugul, Munduk, Karangasem, or West Bali may carry an additional fuel allowance confirmed upfront via WhatsApp before departure.',
    ],

    // Gallery Page
    'gallery' => [
        'page_title' => 'Bali & Fleet Gallery',
        'page_subtitle' => 'Scenes from Bali coastal cliffs, highland terraces, cultural courtyards, and sample private vehicles.',
        'all' => 'All Photos',
        'empty_title' => 'No gallery photos in this category',
        'empty_body' => 'Select another category above to browse all available images.',
        'close_lightbox' => 'Close preview',
        'prev_image' => 'Previous photo',
        'next_image' => 'Next photo',
    ],

    // About Page
    'about' => [
        'page_title' => 'About Arabian Star Bali',
        'page_subtitle' => 'Private sightseeing tours, chauffeur-driven car rentals, and airport transfers across the island of Bali.',
        'intro_title' => 'Company Introduction',
        'intro_body' => 'Arabian Star Bali is a Bali-based private tour and ground transport service focused on welcoming international visitors, with dedicated attention to guests traveling from the Middle East. We arrange private vehicles with drivers so families, couples, and groups can travel across the island at their own pace.',
        'services_title' => 'Our Services',
        'services_items' => [
            'Private full-day Bali sightseeing tours tailored to Ubud, Uluwatu, Kintamani, and coastal sights.',
            'Airport pickup and drop-off transfers between I Gusti Ngurah Rai International Airport and Bali accommodations.',
            'Daily private car rental with driver for dining, shopping, villa transfers, and custom routes.',
            'Multi-day private transport plans covering multiple regions of Bali.',
        ],
        'commitment_title' => 'Our Commitment',
        'commitment_body' => 'Every trip begins with clear communication before you arrive. We state vehicle type, pickup time, included fuel and parking, and estimated pricing upfront over WhatsApp, without hidden add-ons or mandatory online deposits.',
        'driver_title' => 'Professional Driver',
        'driver_body' => 'Your driver serves as both navigator and local host on the road, helping coordinate sightseeing order, scenic stops, family-friendly restaurants, and prayer break timing on request.',
        'comfort_title' => 'Comfortable Journey',
        'comfort_body' => 'Traveling in private air-conditioned transport allows you to set your own departure hour, keep luggage securely in the vehicle, and enjoy Bali coastlines and highlands without navigating unfamiliar traffic.',
        'cta_title' => 'Plan Your Bali Itinerary',
        'cta_body' => 'Browse sample tour packages or reach our team directly on WhatsApp to request a tailored quote.',
    ],

    // Airport Transfer Page
    'airport' => [
        'page_title' => 'Bali Airport Transfer',
        'page_subtitle' => 'Private pickup and drop-off at I Gusti Ngurah Rai International Airport (DPS). Submit your flight details below to send an instant booking request via WhatsApp.',
        'form_title' => 'Airport Transfer Request Form',
        'pickup_location' => 'Pickup Location',
        'pickup_airport' => 'Ngurah Rai International Airport (DPS)',
        'pickup_hotel' => 'Hotel / Villa (Departure to Airport)',
        'pickup_address' => 'Hotel / Villa Name & Area (if departing from hotel)',
        'pickup_address_placeholder' => 'e.g., Resort name in Seminyak',
        'destination_area' => 'Destination Area',
        'select_area' => 'Select Bali area...',
        'pickup_date' => 'Pickup Date',
        'pickup_time' => 'Pickup Time',
        'passengers' => 'Number of Passengers',
        'flight_number' => 'Flight Number',
        'flight_placeholder' => 'e.g., EK 368 or QR 962',
        'luggage_info' => 'Luggage Information',
        'luggage_placeholder' => 'e.g., 3 large suitcases, 2 cabin bags',
        'estimated_rate' => 'Estimated Transfer Rate (Sample)',
        'estimated_duration' => 'Typical Travel Time',
        'submit_whatsapp' => 'Send Booking Request via WhatsApp',
        'no_online_payment' => 'No online payment required. You pay cash directly to your driver upon arrival or drop-off.',
        'rates_title' => 'Estimated Area Rates',
        'rates_note' => 'Sample one-way transfer estimates below are editable in the Admin Dashboard and confirmed upon WhatsApp inquiry.',
        'area_col' => 'Bali Area',
        'time_col' => 'Est. Travel Time',
        'price_col' => 'Sample Rate',
        'whatsapp_preview_title' => 'Your WhatsApp Booking Message',
        'open_whatsapp_now' => 'Open WhatsApp Chat',
    ],

    // How to Book Page
    'how_to_book' => [
        'page_title' => 'How to Book With Arabian Star Bali',
        'page_subtitle' => 'A simple three-step booking process handled directly through WhatsApp with cash payment on the day of your trip.',
        'steps' => [
            [
                'number' => '01',
                'title' => 'Send Your Request',
                'description' => 'Choose a tour package, airport transfer zone, or private vehicle, then message us on WhatsApp with your travel date, guest count, and pickup hotel.',
            ],
            [
                'number' => '02',
                'title' => 'Receive Your Quote',
                'description' => 'Our coordinator reviews your route and group size, confirms vehicle availability, and sends a clear total price and pickup confirmation.',
            ],
            [
                'number' => '03',
                'title' => 'Enjoy Your Trip',
                'description' => 'Your driver meets you at your hotel or airport arrival hall on schedule. Settle payment directly in cash to the driver.',
            ],
        ],
        'policies_title' => 'Booking Policies & Guest Assurances',
        'policies' => [
            [
                'title' => 'No Deposit Required',
                'detail' => 'Standard day tours, private car rentals, and airport transfers can be reserved via WhatsApp confirmation without advance online card payments.',
            ],
            [
                'title' => 'Free Changes and Cancellation',
                'detail' => 'Flexible schedule updates and cancellation terms apply, subject to confirmed company policy communicated in your WhatsApp booking confirmation.',
            ],
            [
                'title' => 'Cash Payment to Driver',
                'detail' => 'Pay directly in cash (IDR or agreed currency per confirmation) to your driver when your journey begins or concludes.',
            ],
        ],
        'cta_title' => 'Ready to Confirm Your Dates?',
        'cta_button' => 'Message Us on WhatsApp',
    ],

    // Contact Page
    'contact' => [
        'page_title' => 'Contact Arabian Star Bali',
        'page_subtitle' => 'Reach us via WhatsApp, email, or the inquiry form below. Placeholder contact details can be updated by the site administrator.',
        'whatsapp_label' => 'WhatsApp Contact',
        'email_label' => 'Email Address',
        'address_label' => 'Office Address',
        'hours_label' => 'Operating Hours',
        'map_title' => 'Bali Location Map',
        'form_title' => 'Send an Inquiry',
        'name' => 'Full Name',
        'name_placeholder' => 'Your Name',
        'email' => 'Email Address',
        'email_placeholder' => 'email@example.com',
        'phone' => 'WhatsApp / Phone Number',
        'phone_placeholder' => '+971 / +966 / +62 ...',
        'subject' => 'Subject',
        'subject_placeholder' => 'e.g., 4-Day Family Tour Inquiry',
        'message' => 'Message',
        'message_placeholder' => 'Share your travel dates, number of guests, preferred destinations, or questions...',
        'send_button' => 'Send Message',
        'success_message' => 'Thank you. Your inquiry has been received and saved for our team to review.',
        'placeholder_notice' => 'Note: Contact channels currently display editable placeholder values until updated with official company details in Website Settings.',
    ],

    // Footer
    'footer' => [
        'quick_links' => 'Quick Links',
        'our_services' => 'Our Services',
        'contact_us' => 'Contact Details',
        'working_hours' => 'Working Hours',
        'nib_label' => 'NIB',
        'days' => [
            'monday' => 'Monday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
            'thursday' => 'Thursday',
            'friday' => 'Friday',
            'saturday' => 'Saturday',
            'sunday' => 'Sunday',
        ],
        'whatsapp_label' => 'WhatsApp',
        'email_label' => 'Email',
        'social_label' => 'Social Media',
        'social_placeholder' => 'Social profiles will be linked once confirmed.',
        'rights' => 'All rights reserved.',
        'admin_link' => 'Admin Portal',
    ],

    'whatsapp_placeholder_banner' => 'WhatsApp booking preview mode: replace the placeholder WhatsApp number in Admin Settings before going live.',
];
