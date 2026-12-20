<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $colors = [
            [
                "color" => "Red",
                "code" => "#D94336"
            ],
            [
                "color" => "Lavender",
                "code" => "#B9A2E8"
            ],
            [
                "color" => "Mint Green",
                "code" => "#80CAA0"
            ],
            [
                "color" => "Sky Blue",
                "code" => "#91BCE8"
            ],
            [
                "color" => "Cream",
                "code" => "#F5EBDD"
            ],
            [
                "color" => "Rose",
                "code" => "#FF8A8A"
            ],
            [
                "color" => "Cyan",
                "code" => "#7AE3F5"
            ],
            [
                "color" => "Pink",
                "code" => "#F5A0C4"
            ],
            [
                "color" => "Lime",
                "code" => "#C7E96A"
            ]
        ];

        foreach ($colors as $c) {
            Color::create($c);
        }
    }
}
