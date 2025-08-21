<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $hospitals = [
            ['name' => 'مستشفى الشفاء الطبي', 'address' => 'مدينة غزة - شارع الشفاء', 'contact_number' => '0599123456', 'verified' => true, 'gov_id' => 2],
            ['name' => 'مستشفى النصر للأطفال', 'address' => 'مدينة غزة - شارع النصر', 'contact_number' => '0599234567', 'verified' => true, 'gov_id' => 2],
            ['name' => 'مستشفى الرنتيسي التخصصي', 'address' => 'مدينة غزة - شارع الرنتيسي', 'contact_number' => '0599345678', 'verified' => false, 'gov_id' => 2],
            ['name' => 'مستشفى الأوروبي', 'address' => 'خانيونس - شارع جمال عبد الناصر', 'contact_number' => '0599456789', 'verified' => true, 'gov_id' => 3],
            ['name' => 'مستشفى ناصر', 'address' => 'خانيونس - شارع ناصر', 'contact_number' => '0599567890', 'verified' => false, 'gov_id' => 3],
            ['name' => 'مستشفى العودة', 'address' => 'جباليا - شارع العودة', 'contact_number' => '0599678901', 'verified' => true, 'gov_id' => 1],
            ['name' => 'مستشفى أبو يوسف النجار', 'address' => 'رفح - شارع النجار', 'contact_number' => '0599789012', 'verified' => true, 'gov_id' => 4],
            ['name' => 'مستشفى بلسم', 'address' => 'رفح - شارع البحر', 'contact_number' => '0599890123', 'verified' => false, 'gov_id' => 4],
        ];

        DB::table('hospitals')->insert($hospitals);
    }
}
