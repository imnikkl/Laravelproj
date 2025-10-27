<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $pages = [
            ['name' => 'Pagina Principală', 'slug' => 'pagina-principala'],
            ['name' => 'Oferte Speciale', 'slug' => 'oferte-speciale'],
            ['name' => 'Produse Recomandate', 'slug' => 'produse-recomandate'],
        ];

        foreach ($pages as $page) {
            Page::create($page);
        }
    }
}
