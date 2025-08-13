<?php

namespace Database\Seeders;

use App\Models\Handset;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HandsetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = ['Apple', 'Samsung', 'Google', 'OnePlus', 'Xiaomi', 'Huawei', 'Sony', 'LG'];
        $features = [
            '5G', '4G LTE', '3G', '2G', '1G', 'Wi-Fi 6', 'Bluetooth 5.0', 'NFC', 'Fingerprint Sensor',
            'Face Recognition', 'Wireless Charging', 'Fast Charging', 'Water Resistant',
            'Dual SIM', 'Expandable Storage', 'High Refresh Rate', 'HDR Display',
            'Multiple Cameras', 'Night Mode', 'Portrait Mode', '4K Video'
        ];

        // Create some specific handsets
        $specificHandsets = [
            [
                'name' => 'iPhone 15 Pro',
                'brand' => 'Apple',
                'price' => 999.00,
                'release_date' => '2023-09-22',
                'features' => ['5G', 'A17 Pro', '6.1-inch display', 'Pro Camera System', 'Titanium Design']
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'brand' => 'Samsung',
                'price' => 1299.99,
                'release_date' => '2024-01-31',
                'features' => ['5G', 'Snapdragon 8 Gen 3', '6.8-inch display', 'S Pen', '200MP Camera']
            ],
            [
                'name' => 'Google Pixel 8 Pro',
                'brand' => 'Google',
                'price' => 999.00,
                'release_date' => '2023-10-12',
                'features' => ['5G', 'Google Tensor G3', '6.7-inch display', 'AI Camera', 'Magic Eraser']
            ],
            [
                'name' => 'OnePlus 12',
                'brand' => 'OnePlus',
                'price' => 799.99,
                'release_date' => '2024-01-23',
                'features' => ['5G', 'Snapdragon 8 Gen 3', '6.82-inch display', 'Hasselblad Camera', '100W Charging']
            ]
        ];

        foreach ($specificHandsets as $handset) {
            Handset::create($handset);
        }

        // Create additional random handsets
        for ($i = 0; $i < 20; $i++) {
            $randomFeatures = array_rand(array_flip($features), rand(3, 8));
            $randomFeatures = is_array($randomFeatures) ? $randomFeatures : [$randomFeatures];

            Handset::create([
                'name' => fake()->words(2, true) . ' ' . fake()->numberBetween(10, 99),
                'brand' => fake()->randomElement($brands),
                'price' => fake()->randomFloat(2, 200, 1500),
                'release_date' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
                'features' => $randomFeatures,
            ]);
        }
    }
}
