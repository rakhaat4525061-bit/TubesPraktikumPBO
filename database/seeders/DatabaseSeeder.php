<?php
namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
    ['email' => 'admin@rotibabeh.test'],
    ['name' => 'Admin Babeh', 'password' => 'adminbabeh', 'role' => 'admin']
);

        $menu = [
            ['Roti Cokelat', 'Roti lembut isi cokelat lumer', 8000],
            ['Roti Keju', 'Roti dengan taburan keju', 9000],
            ['Roti Sobek', 'Roti sobek aneka rasa', 22000],
            ['Donat Gula', 'Donat empuk bertabur gula halus', 5000],
            ['Roti Tawar', 'Roti tawar untuk sarapan', 15000],
        ];

        foreach ($menu as [$name, $description, $price]) {
            Product::updateOrCreate(['name' => $name], compact('description', 'price'));
        }
    }
}