<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Parent category: KITAB (Book)
        $kitabParent = Category::updateOrCreate(
            ['code' => 'KITAB'],
            ['name' => 'Kitab', 'parent_id' => null]
        );

        // Subcategory: BEDII (Fiction)
        $bediiParent = Category::updateOrCreate(
            ['code' => 'BEDII'],
            ['name' => 'Bədii ədəbiyyat', 'parent_id' => $kitabParent->id]
        );

        // Sub-subcategories under BEDII
        Category::updateOrCreate(
            ['code' => 'ANTOLOGIYA'],
            ['name' => 'Antologiya', 'parent_id' => $bediiParent->id]
        );

        Category::updateOrCreate(
            ['code' => 'BIOGRAFIYA'],
            ['name' => 'Bioqrafiya, avtobioqrafiya & Xatirə', 'parent_id' => $bediiParent->id]
        );

        Category::updateOrCreate(
            ['code' => 'DETETIV_BEDII'],
            ['name' => 'Detektiv', 'parent_id' => $bediiParent->id]
        );

        Category::updateOrCreate(
            ['code' => 'ELMI_FANTASTIKA'],
            ['name' => 'Elmi-fantastika & Fantaziya', 'parent_id' => $bediiParent->id]
        );

        Category::updateOrCreate(
            ['code' => 'FELSEFE_BEDII'],
            ['name' => 'Fəlsəfə', 'parent_id' => $bediiParent->id]
        );

        // Subcategory: QEYRIBEDII (Non-fiction)
        $qeyribediiParent = Category::updateOrCreate(
            ['code' => 'QEYRIBEDII'],
            ['name' => 'Qeyri-bədii ədəbiyyat', 'parent_id' => $kitabParent->id]
        );

        Category::updateOrCreate(
            ['code' => 'QEYRIBEDIIUSAQ'],
            ['name' => 'Qeyri-bədii uşaq ədəbiyyatı', 'parent_id' => $qeyribediiParent->id]
        );

        Category::updateOrCreate(
            ['code' => 'BIOGRAFIYA_QBU'],
            ['name' => 'Bioqrafiya, avtobioqrafiya & Xatirə', 'parent_id' => $qeyribediiParent->id]
        );
    }
}