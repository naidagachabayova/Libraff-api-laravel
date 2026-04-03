<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            // A
            ['id' => 26196, 'fullName' => 'A. J. Anderson'],
            ['id' => 26197, 'fullName' => 'A. M. CELAL ŞENGÖR'],
            ['id' => 26198, 'fullName' => 'A. M. Homes'],
            
            // B
            ['id' => 26199, 'fullName' => 'B. Anderson'],
            ['id' => 29672, 'fullName' => 'MURAD AKSOY'],
            
            // C
            ['id' => 26200, 'fullName' => 'C. Smith'],
            ['id' => 26201, 'fullName' => 'Camil Məhəmməd'],
            
            // D
            ['id' => 26202, 'fullName' => 'Dərviş Şəntəkin'],
            
            // E
            ['id' => 26203, 'fullName' => 'Elxan Elatlı'],
            
            // F
            ['id' => 26204, 'fullName' => 'Fərid Əhmədov'],
            
            // R
            ['id' => 26205, 'fullName' => 'Reyhan Yusifqızı'],
            
            // V
            ['id' => 26206, 'fullName' => 'Viam Əhməd'],
        ];

        foreach ($authors as $author) {
            Author::updateOrCreate(
                ['id' => $author['id']],
                ['fullName' => $author['fullName']]
            );
        }
    }
}