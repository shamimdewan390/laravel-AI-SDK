<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [
            // Tech & Devices
            [
                'title' => 'Phone Repair Guide',
                'content' => 'If your phone screen is broken, replace the LCD or visit a service center.',
            ],
            [
                'title' => 'Laptop Fix Guide',
                'content' => 'If your laptop is not turning on, check battery, charger and motherboard.',
            ],
            [
                'title' => 'Headphone Troubleshooting',
                'content' => 'If your headphones have no sound, check the audio jack, cable, or Bluetooth pairing settings.',
            ],
            [
                'title' => 'Printer Setup Guide',
                'content' => 'To set up a printer, install drivers, connect via USB or WiFi, and run a test print.',
            ],
            [
                'title' => 'WiFi Router Fix',
                'content' => 'If your internet is slow, restart the router, check cable connections, or reset to factory settings.',
            ],

            // Sports & Fitness
            [
                'title' => 'Cricket Bat Guide',
                'content' => 'Choosing a cricket bat depends on weight, balance and wood type.',
            ],
            [
                'title' => 'Football Boot Guide',
                'content' => 'Selecting football boots depends on the playing surface, fit, and stud type.',
            ],
            [
                'title' => 'Gym Workout Beginner Guide',
                'content' => 'Beginners should start with light weights, focus on form, and rest between sets.',
            ],
            [
                'title' => 'Swimming Tips',
                'content' => 'To improve swimming speed, practice breathing technique, arm strokes, and kick rhythm.',
            ],
            [
                'title' => 'Running Shoes Guide',
                'content' => 'Choose running shoes based on foot arch, terrain type, and cushioning preference.',
            ],

            // Food & Cooking
            [
                'title' => 'Biryani Recipe',
                'content' => 'To cook biryani, marinate chicken with spices, layer with rice, and slow cook on dum.',
            ],
            [
                'title' => 'Healthy Breakfast Ideas',
                'content' => 'A healthy breakfast includes oats, eggs, fruits, and low-sugar drinks like green tea.',
            ],
            [
                'title' => 'Baking Bread Guide',
                'content' => 'To bake bread, mix flour, yeast, salt and water, knead the dough, and bake at 200°C.',
            ],

            // Health & Lifestyle
            [
                'title' => 'Sleep Improvement Tips',
                'content' => 'To sleep better, avoid screens before bed, keep a fixed schedule, and reduce caffeine.',
            ],
            [
                'title' => 'Back Pain Relief Guide',
                'content' => 'Relieve back pain by stretching daily, improving posture, and using a supportive chair.',
            ],
        ];
        foreach ($documents as $doc) {

            $text = $doc['title'];
            // $text = $doc['title'] . '. ' . $doc['content'];

            try {
                $embedding = Str::of($text)->toEmbeddings();

                logger()->info('Embedding OK', [
                    'title' => $doc['title'],
                    'dim' => count($embedding),
                ]);

                Document::create([
                    'title' => $doc['title'],
                    'content' => $doc['content'],
                    'embedding' => $embedding,
                ]);
            } catch (\Throwable $e) {
                logger()->error('Embedding failed', [
                    'title' => $doc['title'],
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
