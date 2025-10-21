<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingImage;
use Illuminate\Support\Facades\Storage;

class LandingImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample hero images
        $heroImages = [
            [
                'title' => 'Beautiful Mountain Landscape',
                'description' => 'Stunning mountain view perfect for adventure seekers',
                'image_path' => 'landing-images/hero-mountain.jpg',
                'category' => 'hero',
                'destination' => 'Swiss Alps',
                'order' => 1,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'Tropical Beach Paradise',
                'description' => 'Crystal clear waters and white sandy beaches',
                'image_path' => 'landing-images/hero-beach.jpg',
                'category' => 'hero',
                'destination' => 'Maldives',
                'order' => 2,
                'is_active' => true,
                'is_featured' => false,
            ],
        ];

        // Create sample gallery images
        $galleryImages = [
            [
                'title' => 'Paris Cityscape',
                'description' => 'The romantic city of lights',
                'image_path' => 'landing-images/gallery-paris.jpg',
                'category' => 'gallery',
                'destination' => 'Paris, France',
                'order' => 1,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Tokyo Nightlife',
                'description' => 'Vibrant neon lights and bustling streets',
                'image_path' => 'landing-images/gallery-tokyo.jpg',
                'category' => 'gallery',
                'destination' => 'Tokyo, Japan',
                'order' => 2,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'Santorini Sunset',
                'description' => 'Breathtaking sunset over the Aegean Sea',
                'image_path' => 'landing-images/gallery-santorini.jpg',
                'category' => 'gallery',
                'destination' => 'Santorini, Greece',
                'order' => 3,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'title' => 'New York Skyline',
                'description' => 'The city that never sleeps',
                'image_path' => 'landing-images/gallery-nyc.jpg',
                'category' => 'gallery',
                'destination' => 'New York, USA',
                'order' => 4,
                'is_active' => true,
                'is_featured' => false,
            ],
        ];

        // Create sample suggestion images
        $suggestionImages = [
            [
                'title' => 'Bali Adventure Package',
                'description' => '7-day adventure package including temples, beaches, and cultural experiences',
                'image_path' => 'landing-images/suggestion-bali.jpg',
                'category' => 'suggestion',
                'destination' => 'Bali, Indonesia',
                'price' => 1299.00,
                'order' => 1,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'European Grand Tour',
                'description' => '14-day tour through 5 European countries',
                'image_path' => 'landing-images/suggestion-europe.jpg',
                'category' => 'suggestion',
                'destination' => 'Europe',
                'price' => 2499.00,
                'order' => 2,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'title' => 'African Safari Experience',
                'description' => '10-day wildlife safari in Kenya and Tanzania',
                'image_path' => 'landing-images/suggestion-safari.jpg',
                'category' => 'suggestion',
                'destination' => 'Kenya & Tanzania',
                'price' => 1899.00,
                'order' => 3,
                'is_active' => true,
                'is_featured' => true,
            ],
        ];

        // Combine all images
        $allImages = array_merge($heroImages, $galleryImages, $suggestionImages);

        // Create images with actual paths
        foreach ($allImages as $imageData) {
            LandingImage::create($imageData);
        }
    }
}
