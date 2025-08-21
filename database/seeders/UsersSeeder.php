<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Temporarily disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear existing users
        DB::table('users')->truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        // إنشاء المدير (owner)
        $admin = User::create([
            'name' => 'Maz',
            'email' => 'aabuzour5@smail.ucas.edu.ps',
            'password' => bcrypt('123456'),
            'phone' => '0599000000',
            'role_as' => '2',
            'gender' => 'ذكر',
            'blood_type_id' => 1,
            'gov_id' => 1,
            'roles_name' => ["owner"],
           'Status' => 'مفعل',
            'hospital_id' => null,
            'last_donation_date' => Carbon::now()->subMonths(1),
            'health_status' => 'جيد',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // تعيين صلاحيات المسؤول
        $role = Role::firstOrCreate(['name' => 'owner']);
        $permissions = Permission::pluck('id', 'id')->all();
        $role->syncPermissions($permissions);
        $admin->assignRole($role->name);

        $donors = [
            // المتبرعين السابقين
            [
                'name' => 'أحمد محمد',
                'email' => 'donor1@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123456',
                'role_as' => '0',
                'gender' => 'ذكر',
                'blood_type_id' => 1,
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(3),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'سارة أحمد',
                'email' => 'donor2@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599234567',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 2,
                'gov_id' => 2,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(4),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            // إضافة متبرعين جدد
            [
                'name' => 'عمر خالد',
                'email' => 'donor6@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599678901',
                'role_as' => '0',
                'gender' => 'ذكر',
                'blood_type_id' => 2,
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(2),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'نورا محمود',
                'email' => 'donor7@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599789012',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 3,
                'gov_id' => 3,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(6),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'محمد سعيد',
                'email' => 'donor8@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599890123',
                'role_as' => '0',
                'gender' => 'ذكر',
                'blood_type_id' => 4,
                'gov_id' => 2,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(1),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'ليلى أحمد',
                'email' => 'donor9@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599901234',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 1,
                'gov_id' => 4,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(3),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'ياسر علي',
                'email' => 'donor10@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599012345',
                'role_as' => '0',
                'gender' => 'ذكر',
                'blood_type_id' => 2,
                'gov_id' => 5,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(4),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رنا محمد',
                'email' => 'donor11@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123457',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 3,
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(2),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'كريم محمود',
                'email' => 'donor12@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599234568',
                'role_as' => '0',
                'gender' => 'ذكر',
                'blood_type_id' => 4,
                'gov_id' => 3,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(5),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'سلمى خالد',
                'email' => 'donor13@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599345679',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 1,
                'gov_id' => 2,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(1),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'عبدالله سعيد',
                'email' => 'donor14@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599456780',
                'role_as' => '0',
                'gender' => 'ذكر',
                'blood_type_id' => 2,
                'gov_id' => 4,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(3),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'منى علي',
                'email' => 'donor15@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599567891',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 3,
                'gov_id' => 5,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(4),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رنا محمد',
                'email' => 'donor199@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123457',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 1, // A+
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(2),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رنا أحمد',
                'email' => 'donor188@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123458',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 2, // A-
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(3),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رنا يوسف',
                'email' => 'donor177@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123459',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 3, // B+
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(1),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رنا خالد',
                'email' => 'donor166@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123460',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 4, // B-
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(5),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رنا عبد الله',
                'email' => 'donor155@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123461',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 5, // AB+
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(4),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رنا ناصر',
                'email' => 'donor16@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123462',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 6, // AB-
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(6),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رنا سليم',
                'email' => 'donor17@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123463',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 7, // O+
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(2),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'رنا طارق',
                'email' => 'donor18@example.com',
                'password' => Hash::make('00000000'),
                'phone' => '0599123464',
                'role_as' => '0',
                'gender' => 'أنثى',
                'blood_type_id' => 8, // O-
                'gov_id' => 1,
                'hospital_id' => null,
                'last_donation_date' => Carbon::now()->subMonths(7),
                'health_status' => 'جيد',
                'created_at' => now(),
                'updated_at' => now()
            ],

        ];

        DB::table('users')->insert($donors);
    }
}
