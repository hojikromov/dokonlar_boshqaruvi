<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MainSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET session_replication_role = replica;');
        DB::table('users')->truncate();
        DB::table('tovarlar')->truncate();
        DB::table('kategoriyalar')->truncate();
        DB::table('taminotchilar')->truncate();
        DB::table('filiallar')->truncate();
        DB::statement('SET session_replication_role = DEFAULT;');

      
        DB::table('kategoriyalar')->insert([  
            ['name' => 'Ichimliklar'],  
            ['name' => 'Shirinliklar'],   
            ['name' => 'Maishiy texnika'],
        ]);   


        DB::table('taminotchilar')->insert([
            ['name' => 'Coca Cola Uzbekistan', 'phone' => '998901234567', 'address' => 'Tashkent', 'debt' => 0],
            ['name' => 'Artel Electronics', 'phone' => '998935551212', 'address' => 'Tashkent', 'debt' => 0],
        ]);
  

        $filiallar = [
            ['name' => 'Markaziy filial', 'address' => 'Tashkent city', 'debt' => 0, 'balance' => 0],
            ['name' => 'Chilonzor filial', 'address' => 'Chilonzor', 'debt' => 0, 'balance' => 0],
            ['name' => 'Yunusobod filial', 'address' => 'Yunusobod', 'debt' => 0, 'balance' => 0],
        ];
        DB::table('filiallar')->insert($filiallar);

        $markaziyFilialId = DB::table('filiallar')->where('name', 'Markaziy filial')->value('id');
        $chilonzorFilialId = DB::table('filiallar')->where('name', 'Chilonzor filial')->value('id');
        $yunusobodFilialId = DB::table('filiallar')->where('name', 'Yunusobod filial')->value('id');


        DB::table('users')->insert([
            // Markaziy filial
            [
                'full_name' => 'Ikromov Hojiakbar',
                'username' => 'hoji2101',
                'password' => Hash::make('1111'),
                'role' => 'super_admin',
                'oylik_maosh' => 5000000,
                'branch_id' => $markaziyFilialId,
            ],
            [
                'full_name' => 'Cashier Markaziy',
                'username' => 'markaz_cashier',
                'password' => Hash::make('1111'),
                'role' => 'cashier',
                'oylik_maosh' => 3000000,
                'branch_id' => $markaziyFilialId,
            ],
            [
                'full_name' => "Markaziy Admin",
                "usernae" => "markaz_admin",
                "password" => Hash::make('1111'),
                'role' => 'admin',
                "oylik_maosh" => 4000000,
                'branch_id' => $markaziyFilialId,
            ],

            // Chilonzor filial
            [
                'full_name' => 'Admin Chilonzor',
                'username' => 'chilonzor_admin',
                'password' => Hash::make('1111'),
                'role' => 'admin',
                'oylik_maosh' => 4000000,
                'branch_id' => $chilonzorFilialId,
            ],
            [
                'full_name' => 'Cashier Chilonzor',
                'username' => 'chilonzor_cashier',
                'password' => Hash::make('1111'),
                'role' => 'cashier',
                'oylik_maosh' => 2500000,
                'branch_id' => $chilonzorFilialId,
            ],

            // Yunusobod filial
            [
                'full_name' => 'Admin Yunusobod',
                'username' => 'yunusobor_admin',
                'password' => Hash::make('1111'),
                'role' => 'admin',
                'oylik_maosh' => 4000000,
                'branch_id' => $yunusobodFilialId,
            ],
            [
                'full_name' => 'Cashier Yunusobod',
                'username' => 'yunusobod_cashier',
                'password' => Hash::make('1111'),
                'role' => 'cashier',
                'oylik_maosh' => 2500000,
                'branch_id' => $yunusobodFilialId,   
            ],
        ]);
    

        DB::table('tovarlar')->insert([            
            [
                'name' => 'Coca Cola 1.5L',
                'category_id' => 1,
                'supplier_id' => 1,
                'buy_price' => 7000,
                'sell_price' => 9000,
            ],
            [
                'name' => 'Shokolad KitKat',
                'category_id' => 2,
                'supplier_id' => 1,
                'buy_price' => 8000,
                'sell_price' => 11000,
            ],
            [
                'name' => 'Artel Konditsioner',
                'category_id' => 3,
                'supplier_id' => 2,
                'buy_price' => 3500000,
                'sell_price' => 4200000,
            ],
        ]);   
    }
}
