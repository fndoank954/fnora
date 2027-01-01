<?php

namespace Database\Seeders;

use App\Models\MartialArt;
use App\Models\WeightClass;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $martialArts = [
            ['code' => 'BOX', 'name' => 'Boxing', 'is_active' => true],
            ['code' => 'MT', 'name' => 'Muay Thai', 'is_active' => true],
            ['code' => 'TKD', 'name' => 'Taekwondo', 'is_active' => true],
            ['code' => 'SLT', 'name' => 'Pencak Silat', 'is_active' => true],
        ];

        foreach ($martialArts as $art) {
            MartialArt::firstOrCreate(['code' => $art['code']], $art);
        }

        $weightClasses = [
            ['name' => 'Kelas Bebas Umum (BB Bebas)', 'category' => 'Umum / Open Weight', 'gender' => 'Campuran', 'min_weight' => 0, 'max_weight' => 250, 'is_active' => true],
            ['name' => 'Kelas Bebas Dewasa Putri', 'category' => 'Dewasa', 'gender' => 'Putri', 'min_weight' => 0, 'max_weight' => 200, 'is_active' => true],
            ['name' => 'Kelas Bebas Dewasa Putra', 'category' => 'Dewasa', 'gender' => 'Putra', 'min_weight' => 0, 'max_weight' => 200, 'is_active' => true],
            ['name' => 'Kelas A Dewasa Putra', 'category' => 'Dewasa', 'gender' => 'Putra', 'min_weight' => 45, 'max_weight' => 50, 'is_active' => true],
            ['name' => 'Kelas B Dewasa Putra', 'category' => 'Dewasa', 'gender' => 'Putra', 'min_weight' => 50.01, 'max_weight' => 55, 'is_active' => true],
            ['name' => 'Kelas C Dewasa Putri', 'category' => 'Dewasa', 'gender' => 'Putri', 'min_weight' => 55.01, 'max_weight' => 60, 'is_active' => true],
            ['name' => 'Kelas D Dewasa Putri', 'category' => 'Dewasa', 'gender' => 'Putri', 'min_weight' => 60.01, 'max_weight' => 65, 'is_active' => true],
            ['name' => 'Kelas E Dewasa Putri', 'category' => 'Dewasa', 'gender' => 'Putri', 'min_weight' => 65.01, 'max_weight' => 70, 'is_active' => true],
            ['name' => 'Kelas F Dewasa Putri', 'category' => 'Dewasa', 'gender' => 'Putri', 'min_weight' => 70.01, 'max_weight' => 75, 'is_active' => true],
            ['name' => 'Kelas G Dewasa Putri', 'category' => 'Dewasa', 'gender' => 'Putri', 'min_weight' => 75.01, 'max_weight' => 80, 'is_active' => true],
        ];

        foreach ($weightClasses as $wc) {
            WeightClass::firstOrCreate(
                ['name' => $wc['name'], 'gender' => $wc['gender']],
                $wc
            );
        }
    }
}
