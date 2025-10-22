<?php

namespace Database\Seeders;

use App\Models\Pet;
use Illuminate\Database\Seeder;

class PetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pets = [
            [
                'pet_name' => 'Buddy',
                'age' => 3,
                'gender' => 'male',
                'type' => 'dog',
                'breed' => 'Golden Retriever',
                'color' => 'Golden',
                'pet_image' => '0hUpdnVbL8uWPQUz8V2k804vddt6hE2SWDiqcjPd.jpg',
                'status' => 'available',
                'description' => 'Buddy is a friendly and energetic Golden Retriever who loves playing fetch and going for walks. He\'s great with kids and other dogs.',
            ],
            [
                'pet_name' => 'Luna',
                'age' => 2,
                'gender' => 'female',
                'type' => 'cat',
                'breed' => 'Persian',
                'color' => 'White',
                'pet_image' => '2tQhiVrbmVqJ8A6ppSygqqwCvwELcEBJl7BwN13M.jpg',
                'status' => 'available',
                'description' => 'Luna is a gentle Persian cat who loves to cuddle and be pampered. She\'s perfect for a quiet home.',
            ],
            [
                'pet_name' => 'Max',
                'age' => 4,
                'gender' => 'male',
                'type' => 'dog',
                'breed' => 'German Shepherd',
                'color' => 'Black and Tan',
                'pet_image' => 'axmdP6cUvBP3DH000IQikoazxRRoLz30SMt0impB.jpg',
                'status' => 'available',
                'description' => 'Max is a loyal and protective German Shepherd. He\'s well-trained and would make a great family guard dog.',
            ],
            [
                'pet_name' => 'Whiskers',
                'age' => 1,
                'gender' => 'male',
                'type' => 'cat',
                'breed' => 'Maine Coon',
                'color' => 'Orange',
                'pet_image' => 'DgzFsGfxTCHPL7gOcnoFy5ro6F9U71Zj6frviRJy.jpg',
                'status' => 'available',
                'description' => 'Whiskers is a playful Maine Coon kitten who loves to explore and play with toys. He\'s very social and friendly.',
            ],
            [
                'pet_name' => 'Bella',
                'age' => 5,
                'gender' => 'female',
                'type' => 'dog',
                'breed' => 'Labrador',
                'color' => 'Chocolate',
                'pet_image' => 'DXEKgMnH0BC3XE7oSWy2JyPqyEpKgbbymTAnFliW.jpg',
                'status' => 'available',
                'description' => 'Bella is a sweet and gentle Labrador who loves water and swimming. She\'s great with children and very obedient.',
            ],
            [
                'pet_name' => 'Shadow',
                'age' => 3,
                'gender' => 'male',
                'type' => 'cat',
                'breed' => 'British Shorthair',
                'color' => 'Gray',
                'pet_image' => 'f08WpCqfLgMHauaDVqSzB31zAAPAtfm09JypegBW.jpg',
                'status' => 'available',
                'description' => 'Shadow is a calm and independent British Shorthair who enjoys quiet moments and gentle petting.',
            ],
            [
                'pet_name' => 'Rocky',
                'age' => 2,
                'gender' => 'male',
                'type' => 'dog',
                'breed' => 'Bulldog',
                'color' => 'Brindle',
                'pet_image' => 'hWQDiBZLHnkx6u76IjKBVi2VZwl5T3Jx31AcdDzV.jpg',
                'status' => 'available',
                'description' => 'Rocky is a lovable Bulldog with a big personality. He\'s great with families and loves attention.',
            ],
            [
                'pet_name' => 'Princess',
                'age' => 4,
                'gender' => 'female',
                'type' => 'cat',
                'breed' => 'Siamese',
                'color' => 'Seal Point',
                'pet_image' => 'i7AUR66ZWKGPDyBoFGUa60DOUZMXUge2YmHyjslV.jpg',
                'status' => 'available',
                'description' => 'Princess is a elegant Siamese cat who loves to be the center of attention. She\'s very vocal and affectionate.',
            ],
        ];

        foreach ($pets as $pet) {
            Pet::create($pet);
        }
    }
}
