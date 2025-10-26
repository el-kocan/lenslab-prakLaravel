<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    public function definition(): array
    {
        $itemNames = [
            'Canon EOS R5', 'Sony A7R IV', 'Nikon Z9', 'Fujifilm X-T5',
            'Canon 24-70mm f/2.8L', 'Sony 85mm f/1.4', 'Nikon 50mm f/1.2',
            'Manfrotto Tripod Pro', 'Gitzo Carbon Tripod', 'Peak Design Tripod',
            'DJI Ronin SC', 'Zhiyun Crane 3S', 'FeiyuTech AK2000C',
            'Godox AD600Pro', 'Profoto B10', 'Elinchrom ELB 500',
            'Sony FX3', 'Canon C70', 'Blackmagic 6K Pro'
        ];

        $descriptions = [
            'Kamera profesional dengan kualitas gambar terbaik',
            'Lensa premium untuk hasil foto yang menakjubkan',
            'Tripod berkualitas tinggi untuk stabilitas maksimal',
            'Gimbal canggih untuk videografi yang smooth',
            'Flash profesional untuk lighting yang sempurna',
            'Kamera video dengan fitur sinematik terdepan'
        ];

        return [
            'item_name' => $this->faker->randomElement($itemNames),
            'category_id' => $this->faker->numberBetween(1, 5),
            'price_per_day' => $this->faker->numberBetween(50000, 1000000),
            'stock' => $this->faker->numberBetween(1, 20),
            'description' => $this->faker->randomElement($descriptions),
            'item_photo' => $this->faker->randomElement([
                'camera1.jpg', 'lens1.jpg', 'tripod1.jpg', 
                'gimbal1.jpg', 'flash1.jpg'
            ]),
            'created_by' => 1,
        ];
    }
}