<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $properties = [
            [
                'title' => 'The Meridian',
                'slug' => 'the-meridian-scbd',
                'location' => 'SCBD, Jakarta Selatan',
                'price' => 28500000000,
                'bedrooms' => 3,
                'bathrooms' => 3,
                'area_sqm' => 210,
                'excerpt' => 'A quiet corner above the city, framed by light and a long horizon.',
                'cover_image' => 'city-view-residence.jpg',
                'description' => 'A thoughtfully composed corner residence with generous glazing, a private dining room, and uninterrupted views across the city. Every detail is designed to make returning home feel like arriving somewhere exceptional.',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'title' => 'Maison Nocturne',
                'slug' => 'maison-nocturne-kuningan',
                'location' => 'Kuningan, Jakarta Selatan',
                'price' => 17800000000,
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area_sqm' => 148,
                'excerpt' => 'Warm stone, soft light, and a slower rhythm in the heart of Kuningan.',
                'cover_image' => 'warm-grand-lounge.jpg',
                'description' => 'An intimate sky residence finished in natural stone and dark timber. Its open living room, private terrace, and calm bedroom suite offer a considered retreat close to the city’s best addresses.',
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'title' => 'The Elysian',
                'slug' => 'the-elysian-dharmawangsa',
                'location' => 'Dharmawangsa, Jakarta Selatan',
                'price' => 24500000000,
                'bedrooms' => 3,
                'bathrooms' => 4,
                'area_sqm' => 236,
                'excerpt' => 'A private, garden-led home with room to gather and room to breathe.',
                'cover_image' => 'quiet-lakeside-residence.jpg',
                'description' => 'Set above a leafy neighbourhood, this expansive home pairs contemporary lines with warm, tactile finishes. A generous kitchen, a sheltered balcony, and a flexible study make it equally suited to quiet mornings and long evenings.',
                'status' => 'published',
                'is_featured' => false,
            ],
        ];

        foreach ($properties as $data) {
            $property = Property::query()->firstOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            if (! $property->cover_image) {
                $property->update(['cover_image' => $data['cover_image']]);
            }
        }
    }
}
