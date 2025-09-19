<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PosyanduSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        // 1. Insert Ibu
        for ($i = 1; $i <= 10; $i++) {
            DB::table('ibus')->insert([
                'nama_ibu' => $faker->firstNameFemale . ' ' . $faker->lastName,
                'alamat' => $faker->address,
                'no_telepon' => $faker->phoneNumber,
            ]);
        }

        // 2. Insert Balita
        for ($i = 1; $i <= 15; $i++) {
            DB::table('balitas')->insert([
                'nama_balita' => $faker->firstName,
                'tgl_lahir' => $faker->dateTimeBetween('2020-01-01', now()),
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'id_ibu' => $faker->numberBetween(1, 10),
            ]);
        }

        // 3. Insert Kader
        for ($i = 1; $i <= 5; $i++) {
            DB::table('kaders')->insert([
                'nama_kader' => $faker->name,
                'no_hp' => $faker->phoneNumber,
            ]);
        }

        // 4. Insert Kunjungan (dengan rumus BMI dan status gizi)
        for ($i = 1; $i <= 30; $i++) {
            $berat = $faker->randomFloat(1, 5, 20); // 5-20 kg
            $tinggi = $faker->numberBetween(60, 110); // 60-110 cm
            $bmi = $berat / pow(($tinggi / 100), 2); // rumus BMI

            // Tentukan status gizi
            if ($bmi < 18.5) {
                $status = 'Kurus';
            } elseif ($bmi >= 18.5 && $bmi < 25) {
                $status = 'Normal';
            } elseif ($bmi >= 25 && $bmi < 30) {
                $status = 'Gemuk';
            } else {
                $status = 'Obesitas';
            }

            DB::table('kunjungans')->insert([
                'tgl_kunjungan' => Carbon::now()->subDays(rand(1, 180)),
                'id_balita' => $faker->numberBetween(1, 15),
                'id_kader' => $faker->numberBetween(1, 5),
                'berat_badan' => $berat,
                'tinggi_badan' => $tinggi,
                'bmi' => round($bmi, 2),
                'status_gizi' => $status,
            ]);
        }
    }
}
