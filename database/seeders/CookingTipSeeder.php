<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CookingTip;

class CookingTipSeeder extends Seeder
{
    public function run(): void
    {
        CookingTip::truncate();

        $data = [];

        for ($i=1; $i<=50; $i++) {
            $data[] = [
                'judul' => "Cooking Tip #$i",
                'tips'  => "Ini adalah tips memasak ke-$i agar masakan lebih enak.",
                'gambar'=> null,
            ];
        }

        CookingTip::insert($data);
    }
}
