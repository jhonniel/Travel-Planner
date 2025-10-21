<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TravelTemplate;
use App\Models\User;
use Carbon\Carbon;

class TravelTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a random user to be the creator of these templates
        $user = User::first();

        if (!$user) {
            $this->command->error('No users found. Please run UserSeeder first.');
            return;
        }

        $templates = [
            [
                'title' => 'Tokyo Adventure - 7 Days',
                'description' => 'Experience the perfect blend of traditional and modern Japan in Tokyo. From ancient temples to futuristic districts, this itinerary covers all the must-see attractions.',
                'destination' => 'Tokyo, Japan',
                'start_date' => Carbon::now()->addDays(30),
                'end_date' => Carbon::now()->addDays(36),
                'estimated_budget' => 2500.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => true,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Arrival & Asakusa',
                        'description' => 'Arrive in Tokyo, check into hotel, explore Asakusa and Senso-ji Temple',
                        'location' => 'Asakusa, Tokyo',
                        'start_time' => '10:00',
                        'end_time' => '18:00',
                        'activity_type' => 'sightseeing'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Shibuya & Harajuku',
                        'description' => 'Visit Shibuya Crossing, explore Harajuku fashion district, and Meiji Shrine',
                        'location' => 'Shibuya, Tokyo',
                        'start_time' => '09:00',
                        'end_time' => '20:00',
                        'activity_type' => 'sightseeing'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'JR Pass 7-day',
                        'description' => 'Japan Rail Pass for unlimited travel',
                        'amount' => 300.00,
                        'currency' => 'USD',
                        'category' => 'transportation'
                    ],
                    [
                        'title' => 'Hotel Accommodation',
                        'description' => '6 nights in Tokyo hotel',
                        'amount' => 900.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ]
                ]
            ],
            [
                'title' => 'Bali Paradise - 10 Days',
                'description' => 'Discover the beauty of Bali with its stunning beaches, ancient temples, and vibrant culture. Perfect for relaxation and adventure.',
                'destination' => 'Bali, Indonesia',
                'start_date' => Carbon::now()->addDays(45),
                'end_date' => Carbon::now()->addDays(54),
                'estimated_budget' => 1800.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => true,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Ubud Arrival',
                        'description' => 'Arrive in Ubud, check into villa, explore local markets',
                        'location' => 'Ubud, Bali',
                        'start_time' => '14:00',
                        'end_time' => '20:00',
                        'activity_type' => 'relaxation'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Tegallalang Rice Terraces',
                        'description' => 'Visit famous rice terraces and traditional villages',
                        'location' => 'Tegallalang, Bali',
                        'start_time' => '08:00',
                        'end_time' => '16:00',
                        'activity_type' => 'sightseeing'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Villa Rental',
                        'description' => '9 nights in luxury villa',
                        'amount' => 1200.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'Scooter Rental',
                        'description' => '10 days scooter rental',
                        'amount' => 150.00,
                        'currency' => 'USD',
                        'category' => 'transportation'
                    ]
                ]
            ],
            [
                'title' => 'European Grand Tour - 14 Days',
                'description' => 'Explore the best of Europe with this comprehensive tour covering Paris, Rome, Barcelona, and Amsterdam.',
                'destination' => 'Multiple European Cities',
                'start_date' => Carbon::now()->addDays(60),
                'end_date' => Carbon::now()->addDays(73),
                'estimated_budget' => 4500.00,
                'currency' => 'EUR',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Paris Arrival',
                        'description' => 'Arrive in Paris, check into hotel, Eiffel Tower visit',
                        'location' => 'Paris, France',
                        'start_time' => '12:00',
                        'end_time' => '22:00',
                        'activity_type' => 'sightseeing'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Louvre & Notre Dame',
                        'description' => 'Visit Louvre Museum and Notre Dame Cathedral',
                        'location' => 'Paris, France',
                        'start_time' => '09:00',
                        'end_time' => '18:00',
                        'activity_type' => 'cultural'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Eurail Pass',
                        'description' => '14-day Eurail Global Pass',
                        'amount' => 500.00,
                        'currency' => 'EUR',
                        'category' => 'transportation'
                    ],
                    [
                        'title' => 'Hotels',
                        'description' => '13 nights accommodation',
                        'amount' => 2000.00,
                        'currency' => 'EUR',
                        'category' => 'accommodation'
                    ]
                ]
            ],
            [
                'title' => 'Thailand Backpacking - 12 Days',
                'description' => 'Budget-friendly backpacking adventure through Thailand covering Bangkok, Chiang Mai, and southern islands.',
                'destination' => 'Thailand',
                'start_date' => Carbon::now()->addDays(20),
                'end_date' => Carbon::now()->addDays(31),
                'estimated_budget' => 800.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Bangkok Arrival',
                        'description' => 'Arrive in Bangkok, check into hostel, explore Khao San Road',
                        'location' => 'Bangkok, Thailand',
                        'start_time' => '15:00',
                        'end_time' => '23:00',
                        'activity_type' => 'exploration'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Grand Palace & Temples',
                        'description' => 'Visit Grand Palace, Wat Pho, and Wat Arun',
                        'location' => 'Bangkok, Thailand',
                        'start_time' => '08:00',
                        'end_time' => '17:00',
                        'activity_type' => 'cultural'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Hostel Accommodation',
                        'description' => '11 nights in hostels',
                        'amount' => 200.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'Local Transport',
                        'description' => 'Buses, trains, and tuk-tuks',
                        'amount' => 100.00,
                        'currency' => 'USD',
                        'category' => 'transportation'
                    ]
                ]
            ],
            [
                'title' => 'New York City - 5 Days',
                'description' => 'Experience the Big Apple with this action-packed 5-day itinerary covering all major attractions.',
                'destination' => 'New York City, USA',
                'start_date' => Carbon::now()->addDays(15),
                'end_date' => Carbon::now()->addDays(19),
                'estimated_budget' => 2000.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => true,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Manhattan Arrival',
                        'description' => 'Arrive in NYC, check into hotel, Times Square exploration',
                        'location' => 'Manhattan, NYC',
                        'start_time' => '14:00',
                        'end_time' => '22:00',
                        'activity_type' => 'sightseeing'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Central Park & Museums',
                        'description' => 'Central Park walk, Metropolitan Museum, Natural History Museum',
                        'location' => 'Manhattan, NYC',
                        'start_time' => '09:00',
                        'end_time' => '18:00',
                        'activity_type' => 'cultural'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Hotel Manhattan',
                        'description' => '4 nights in Manhattan hotel',
                        'amount' => 1200.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'Metro Pass',
                        'description' => '7-day unlimited MetroCard',
                        'amount' => 33.00,
                        'currency' => 'USD',
                        'category' => 'transportation'
                    ]
                ]
            ],
            [
                'title' => 'Santorini Romantic Getaway - 4 Days',
                'description' => 'Perfect romantic escape to the beautiful Greek island of Santorini with stunning sunsets and luxury accommodations.',
                'destination' => 'Santorini, Greece',
                'start_date' => Carbon::now()->addDays(40),
                'end_date' => Carbon::now()->addDays(43),
                'estimated_budget' => 1500.00,
                'currency' => 'EUR',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Oia Arrival',
                        'description' => 'Arrive in Santorini, check into cave hotel, explore Oia village',
                        'location' => 'Oia, Santorini',
                        'start_time' => '16:00',
                        'end_time' => '22:00',
                        'activity_type' => 'relaxation'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Fira & Wine Tasting',
                        'description' => 'Explore Fira town, visit local wineries, sunset dinner',
                        'location' => 'Fira, Santorini',
                        'start_time' => '10:00',
                        'end_time' => '21:00',
                        'activity_type' => 'culinary'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Cave Hotel',
                        'description' => '3 nights in luxury cave hotel',
                        'amount' => 800.00,
                        'currency' => 'EUR',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'ATV Rental',
                        'description' => '3 days ATV rental for island exploration',
                        'amount' => 150.00,
                        'currency' => 'EUR',
                        'category' => 'transportation'
                    ]
                ]
            ],
            [
                'title' => 'Iceland Northern Lights - 6 Days',
                'description' => 'Chase the Northern Lights in Iceland with this winter adventure covering Reykjavik, Golden Circle, and Blue Lagoon.',
                'destination' => 'Iceland',
                'start_date' => Carbon::now()->addDays(90),
                'end_date' => Carbon::now()->addDays(95),
                'estimated_budget' => 2200.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => true,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Reykjavik Arrival',
                        'description' => 'Arrive in Reykjavik, check into hotel, explore city center',
                        'location' => 'Reykjavik, Iceland',
                        'start_time' => '13:00',
                        'end_time' => '20:00',
                        'activity_type' => 'exploration'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Golden Circle Tour',
                        'description' => 'Visit Thingvellir, Geysir, and Gullfoss waterfall',
                        'location' => 'Golden Circle, Iceland',
                        'start_time' => '08:00',
                        'end_time' => '18:00',
                        'activity_type' => 'nature'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Hotel Reykjavik',
                        'description' => '5 nights in Reykjavik hotel',
                        'amount' => 800.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'Car Rental',
                        'description' => '6 days 4WD rental',
                        'amount' => 400.00,
                        'currency' => 'USD',
                        'category' => 'transportation'
                    ]
                ]
            ],
            [
                'title' => 'Dubai Luxury Experience - 5 Days',
                'description' => 'Indulge in luxury with this Dubai itinerary featuring world-class hotels, shopping, and iconic landmarks.',
                'destination' => 'Dubai, UAE',
                'start_date' => Carbon::now()->addDays(25),
                'end_date' => Carbon::now()->addDays(29),
                'estimated_budget' => 3000.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Dubai Arrival',
                        'description' => 'Arrive in Dubai, check into luxury hotel, Burj Khalifa visit',
                        'location' => 'Dubai, UAE',
                        'start_time' => '12:00',
                        'end_time' => '22:00',
                        'activity_type' => 'luxury'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Desert Safari',
                        'description' => 'Morning desert safari with camel riding and traditional dinner',
                        'location' => 'Dubai Desert, UAE',
                        'start_time' => '06:00',
                        'end_time' => '22:00',
                        'activity_type' => 'adventure'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Luxury Hotel',
                        'description' => '4 nights in 5-star hotel',
                        'amount' => 1500.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'Private Driver',
                        'description' => '5 days private car with driver',
                        'amount' => 500.00,
                        'currency' => 'USD',
                        'category' => 'transportation'
                    ]
                ]
            ],
            [
                'title' => 'Peru Machu Picchu Trek - 8 Days',
                'description' => 'Adventure trek to Machu Picchu with this comprehensive Peru itinerary including Cusco, Sacred Valley, and the Inca Trail.',
                'destination' => 'Peru',
                'start_date' => Carbon::now()->addDays(70),
                'end_date' => Carbon::now()->addDays(77),
                'estimated_budget' => 1800.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Cusco Arrival',
                        'description' => 'Arrive in Cusco, acclimatize to altitude, explore city',
                        'location' => 'Cusco, Peru',
                        'start_time' => '10:00',
                        'end_time' => '18:00',
                        'activity_type' => 'acclimatization'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Sacred Valley Tour',
                        'description' => 'Visit Pisac market, Ollantaytambo fortress, and local villages',
                        'location' => 'Sacred Valley, Peru',
                        'start_time' => '07:00',
                        'end_time' => '19:00',
                        'activity_type' => 'cultural'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Inca Trail Permit',
                        'description' => '4-day Inca Trail trek permit',
                        'amount' => 500.00,
                        'currency' => 'USD',
                        'category' => 'activities'
                    ],
                    [
                        'title' => 'Hotels Cusco',
                        'description' => '7 nights accommodation in Cusco',
                        'amount' => 400.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ]
                ]
            ],
            [
                'title' => 'South Korea Seoul - 6 Days',
                'description' => 'Explore modern Seoul with this K-culture inspired itinerary covering palaces, markets, and contemporary attractions.',
                'destination' => 'Seoul, South Korea',
                'start_date' => Carbon::now()->addDays(35),
                'end_date' => Carbon::now()->addDays(40),
                'estimated_budget' => 1200.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Seoul Arrival',
                        'description' => 'Arrive in Seoul, check into hotel, explore Myeongdong',
                        'location' => 'Seoul, South Korea',
                        'start_time' => '14:00',
                        'end_time' => '22:00',
                        'activity_type' => 'exploration'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Gyeongbokgung Palace',
                        'description' => 'Visit Gyeongbokgung Palace, Bukchon Hanok Village, and Insadong',
                        'location' => 'Seoul, South Korea',
                        'start_time' => '09:00',
                        'end_time' => '18:00',
                        'activity_type' => 'cultural'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Hotel Myeongdong',
                        'description' => '5 nights in Myeongdong hotel',
                        'amount' => 600.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'T-Money Card',
                        'description' => 'Public transportation card with credit',
                        'amount' => 50.00,
                        'currency' => 'USD',
                        'category' => 'transportation'
                    ]
                ]
            ],
            [
                'title' => 'Morocco Sahara Desert - 7 Days',
                'description' => 'Experience the magic of Morocco with this desert adventure covering Marrakech, Atlas Mountains, and Sahara Desert.',
                'destination' => 'Morocco',
                'start_date' => Carbon::now()->addDays(50),
                'end_date' => Carbon::now()->addDays(56),
                'estimated_budget' => 1400.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Marrakech Arrival',
                        'description' => 'Arrive in Marrakech, check into riad, explore Jemaa el-Fnaa',
                        'location' => 'Marrakech, Morocco',
                        'start_time' => '15:00',
                        'end_time' => '22:00',
                        'activity_type' => 'cultural'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Atlas Mountains',
                        'description' => 'Day trip to Atlas Mountains, visit Berber villages',
                        'location' => 'Atlas Mountains, Morocco',
                        'start_time' => '08:00',
                        'end_time' => '19:00',
                        'activity_type' => 'nature'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Riad Marrakech',
                        'description' => '6 nights in traditional riad',
                        'amount' => 500.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'Desert Tour',
                        'description' => '3-day Sahara Desert tour with camping',
                        'amount' => 300.00,
                        'currency' => 'USD',
                        'category' => 'activities'
                    ]
                ]
            ],
            [
                'title' => 'Australia East Coast - 10 Days',
                'description' => 'Discover Australia\'s stunning east coast from Sydney to Cairns with beaches, rainforests, and the Great Barrier Reef.',
                'destination' => 'Australia East Coast',
                'start_date' => Carbon::now()->addDays(80),
                'end_date' => Carbon::now()->addDays(89),
                'estimated_budget' => 2800.00,
                'currency' => 'AUD',
                'is_public' => true,
                'is_featured' => true,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Sydney Arrival',
                        'description' => 'Arrive in Sydney, check into hotel, explore Circular Quay',
                        'location' => 'Sydney, Australia',
                        'start_time' => '12:00',
                        'end_time' => '20:00',
                        'activity_type' => 'sightseeing'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Sydney Opera House',
                        'description' => 'Visit Opera House, Harbour Bridge, and Bondi Beach',
                        'location' => 'Sydney, Australia',
                        'start_time' => '09:00',
                        'end_time' => '18:00',
                        'activity_type' => 'sightseeing'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Hotels East Coast',
                        'description' => '9 nights accommodation',
                        'amount' => 1200.00,
                        'currency' => 'AUD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'Greyhound Bus Pass',
                        'description' => '10-day hop-on hop-off bus pass',
                        'amount' => 400.00,
                        'currency' => 'AUD',
                        'category' => 'transportation'
                    ]
                ]
            ],
            [
                'title' => 'Vietnam Food Tour - 9 Days',
                'description' => 'Culinary adventure through Vietnam from Hanoi to Ho Chi Minh City, exploring local cuisine and food culture.',
                'destination' => 'Vietnam',
                'start_date' => Carbon::now()->addDays(55),
                'end_date' => Carbon::now()->addDays(63),
                'estimated_budget' => 900.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Hanoi Arrival',
                        'description' => 'Arrive in Hanoi, check into hotel, street food tour',
                        'location' => 'Hanoi, Vietnam',
                        'start_time' => '16:00',
                        'end_time' => '22:00',
                        'activity_type' => 'culinary'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Hanoi Old Quarter',
                        'description' => 'Explore Old Quarter, visit Hoan Kiem Lake, cooking class',
                        'location' => 'Hanoi, Vietnam',
                        'start_time' => '08:00',
                        'end_time' => '18:00',
                        'activity_type' => 'cultural'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Hotels Vietnam',
                        'description' => '8 nights accommodation',
                        'amount' => 300.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'Food Tours',
                        'description' => 'Guided food tours in each city',
                        'amount' => 200.00,
                        'currency' => 'USD',
                        'category' => 'activities'
                    ]
                ]
            ],
            [
                'title' => 'Switzerland Alpine Adventure - 8 Days',
                'description' => 'Mountain adventure in Switzerland with this itinerary covering Zurich, Interlaken, and the Swiss Alps.',
                'destination' => 'Switzerland',
                'start_date' => Carbon::now()->addDays(65),
                'end_date' => Carbon::now()->addDays(72),
                'estimated_budget' => 3200.00,
                'currency' => 'CHF',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'Zurich Arrival',
                        'description' => 'Arrive in Zurich, check into hotel, explore Old Town',
                        'location' => 'Zurich, Switzerland',
                        'start_time' => '13:00',
                        'end_time' => '20:00',
                        'activity_type' => 'sightseeing'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Interlaken & Jungfrau',
                        'description' => 'Travel to Interlaken, Jungfraujoch excursion',
                        'location' => 'Interlaken, Switzerland',
                        'start_time' => '07:00',
                        'end_time' => '19:00',
                        'activity_type' => 'nature'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Swiss Travel Pass',
                        'description' => '8-day Swiss Travel Pass',
                        'amount' => 400.00,
                        'currency' => 'CHF',
                        'category' => 'transportation'
                    ],
                    [
                        'title' => 'Mountain Hotels',
                        'description' => '7 nights in alpine hotels',
                        'amount' => 1200.00,
                        'currency' => 'CHF',
                        'category' => 'accommodation'
                    ]
                ]
            ],
            [
                'title' => 'Costa Rica Eco Adventure - 8 Days',
                'description' => 'Nature and wildlife adventure in Costa Rica with this eco-friendly itinerary covering national parks and beaches.',
                'destination' => 'Costa Rica',
                'start_date' => Carbon::now()->addDays(75),
                'end_date' => Carbon::now()->addDays(82),
                'estimated_budget' => 1600.00,
                'currency' => 'USD',
                'is_public' => true,
                'is_featured' => false,
                'itinerary_data' => [
                    [
                        'day' => 1,
                        'title' => 'San Jose Arrival',
                        'description' => 'Arrive in San Jose, check into eco-lodge, city tour',
                        'location' => 'San Jose, Costa Rica',
                        'start_time' => '14:00',
                        'end_time' => '20:00',
                        'activity_type' => 'exploration'
                    ],
                    [
                        'day' => 2,
                        'title' => 'Manuel Antonio National Park',
                        'description' => 'Wildlife spotting, beach time, canopy tour',
                        'location' => 'Manuel Antonio, Costa Rica',
                        'start_time' => '07:00',
                        'end_time' => '17:00',
                        'activity_type' => 'nature'
                    ]
                ],
                'expenses_data' => [
                    [
                        'title' => 'Eco-Lodges',
                        'description' => '7 nights in eco-friendly lodges',
                        'amount' => 700.00,
                        'currency' => 'USD',
                        'category' => 'accommodation'
                    ],
                    [
                        'title' => 'Adventure Activities',
                        'description' => 'Ziplining, wildlife tours, national park fees',
                        'amount' => 300.00,
                        'currency' => 'USD',
                        'category' => 'activities'
                    ]
                ]
            ]
        ];

        foreach ($templates as $templateData) {
            TravelTemplate::create(array_merge($templateData, [
                'user_id' => $user->id,
                'copy_count' => rand(0, 50), // Random copy count between 0-50
            ]));
        }

        $this->command->info('Created 15 travel templates successfully!');
    }
}
