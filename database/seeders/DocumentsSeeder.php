<?php

namespace Database\Seeders;

use App\Models\Document;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [
            [
                'name' => 'COMMERCIAL INVOICE',
            ],
            [
                'name' => 'PACKING LIST',
            ],
            [
                'name' => 'FULL SET BILL OF LADING ; DTHC PREPAID',
            ],
        ];

        foreach ($documents as $document) {
            Document::create($document);
        }
    }
}
