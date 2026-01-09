<?php

namespace Database\Seeders;

use App\Models\Homestay;
use Illuminate\Database\Seeder;

class HomestaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $homestays = [
            // Featured / Recommended
            [
                'name' => 'Emeralda De Hotel',
                'location' => 'Paris, France',
                'description' => 'A luxurious hotel with stunning views and world-class amenities.',
                'price_per_night' => 29.00,
                'rating' => 4.8,
                'review_count' => 6283,
                'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800',
                'category' => 'recommended',
                'is_featured' => true,
            ],
            [
                'name' => 'President Hotel',
                'location' => 'Paris, France',
                'description' => 'Experience royal treatment at our prestigious hotel.',
                'price_per_night' => 35.00,
                'rating' => 4.8,
                'review_count' => 6283,
                'image' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800',
                'category' => 'recommended',
                'is_featured' => true,
            ],
            [
                'name' => 'Palazzo Versace',
                'location' => 'Rome, Italia',
                'description' => 'Italian elegance meets modern luxury.',
                'price_per_night' => 40.00,
                'rating' => 4.8,
                'review_count' => 6283,
                'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800',
                'category' => 'popular',
                'is_featured' => true,
            ],
            [
                'name' => 'Martinez Cannes',
                'location' => 'Rome, Italia',
                'description' => 'Beachfront luxury with Mediterranean charm.',
                'price_per_night' => 50.00,
                'rating' => 4.8,
                'review_count' => 6283,
                'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=800',
                'category' => 'trending',
                'is_featured' => true,
            ],
            
            // Popular
            [
                'name' => 'Grand Hyatt',
                'location' => 'New York, USA',
                'description' => 'Iconic hotel in the heart of Manhattan.',
                'price_per_night' => 65.00,
                'rating' => 4.7,
                'review_count' => 5420,
                'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800',
                'category' => 'popular',
                'is_featured' => false,
            ],
            [
                'name' => 'The Ritz Carlton',
                'location' => 'Tokyo, Japan',
                'description' => 'Japanese hospitality with global standards.',
                'price_per_night' => 80.00,
                'rating' => 4.9,
                'review_count' => 4521,
                'image' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800',
                'category' => 'popular',
                'is_featured' => false,
            ],
            
            // Trending
            [
                'name' => 'Burj Al Arab',
                'location' => 'Dubai, UAE',
                'description' => 'The world most luxurious hotel experience.',
                'price_per_night' => 150.00,
                'rating' => 4.9,
                'review_count' => 8932,
                'image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800',
                'category' => 'trending',
                'is_featured' => false,
            ],
            [
                'name' => 'Atlantis Paradise',
                'location' => 'Bahamas',
                'description' => 'A tropical paradise resort with endless adventures.',
                'price_per_night' => 95.00,
                'rating' => 4.6,
                'review_count' => 7123,
                'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800',
                'category' => 'trending',
                'is_featured' => false,
            ],
            
            // More recommended
            [
                'name' => 'President Mila De Hotel',
                'location' => 'Barcelona, Spain',
                'description' => 'Modern elegance in the heart of Barcelona.',
                'price_per_night' => 35.00,
                'rating' => 4.8,
                'review_count' => 3892,
                'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800',
                'category' => 'recommended',
                'is_featured' => true,
            ],
            [
                'name' => 'Marina Bay Sands',
                'location' => 'Singapore',
                'description' => 'Iconic rooftop infinity pool with city views.',
                'price_per_night' => 120.00,
                'rating' => 4.8,
                'review_count' => 9421,
                'image' => 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=800',
                'category' => 'popular',
                'is_featured' => true,
            ],
        ];

        foreach ($homestays as $homestay) {
            Homestay::create($homestay);
        }
    }
}
