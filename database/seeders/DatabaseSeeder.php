<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengelola Toko (Owner & Karyawan)
        User::create([
            'name' => 'Ananda Yosy Dea Kartika',
            'username' => 'yosy',
            'email' => 'owner@ayebouquet.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'phone' => '08988049690',
            'avatar' => '/images/logo.jpg',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Siti Rohani',
            'username' => 'siti',
            'email' => 'siti@ayebouquet.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
            'phone' => '089696159851',
            'avatar' => null,
            'is_active' => true,
        ]);

        // 2. Kategori Dasar Toko (Hanya Kategori Buket, Termasuk Buket Kupu-kupu)
        $categoriesData = [
            [
                'name' => 'Buket Bunga Satin',
                'slug' => 'buket-satin',
                'description' => 'Buket mawar, tulip, dan lily berbahan pita satin premium yang awet selamanya.',
                'icon' => 'local_florist',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Buket Bunga Artificial',
                'slug' => 'buket-artificial',
                'description' => 'Kombinasi bunga tiruan impor bernuansa pastel lembut dan tahan lama.',
                'icon' => 'yard',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Buket Snack & Cokelat',
                'slug' => 'buket-snack',
                'description' => 'Rangkaian aneka snack premium, SilverQueen, dan cokelat favorit.',
                'icon' => 'cake',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Buket Uang',
                'slug' => 'buket-uang',
                'description' => 'Buket uang tarik atau model kipas mewah rapi berbingkai cellophane.',
                'icon' => 'payments',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Buket Kupu-kupu',
                'slug' => 'buket-kupu-kupu',
                'description' => 'Buket transparan berhias ornamen kupu-kupu estetik dengan lampu LED bercahaya hangat.',
                'icon' => 'celebration',
                'display_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categoriesData as $cat) {
            Category::create($cat);
        }

        // 3. Tag Dasar Momen Buket
        $this->call(TagSeeder::class);

        // 4. Koleksi Produk Sampel Asli (Buket Satin & Snack)
        $this->call(ProductSampleSeeder::class);
    }
}
