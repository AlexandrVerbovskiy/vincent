<?php

namespace Database\Seeders;

use App\Models\Certificates\CertificateType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CertificateTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('certificate_types')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $certificateTypes = [
            [
                'name' => 'NO RADIATION CERTIFICATE',
                'slug' => 'no_radiation_certificate',
            ],
            [
                'name' => 'CERTIFICATE FOR BENEFICIARY',
                'slug' => 'certificate_for_beneficiary',
            ],
            [
                'name' => 'CERTIFICATE OF ORIGIN',
                'slug' => 'certificate_of_origin',
            ],
            [
                'name' => 'SANITATION CERTIFICATE',
                'slug' => 'sanitation_certificate',
            ],
            [
                'name' => 'NON WOOD CERTIFICATE',
                'slug' => 'non_wood_certificate',
            ],
            [
                'name' => 'CERTIFICATE OF MOISTURE',
                'slug' => 'certificate_of_moisture',
            ],
            [
                'name' => 'SHIPPING LINE CERTIFICATE',
                'slug' => 'shipping_line_certificate',
            ],
            [
                'name' => 'CERTIFICATE OF QUANTITY AND QUALITY',
                'slug' => 'certificate_of_quantity_and_quality',
            ],
        ];

        foreach ($certificateTypes as $certificateType) {
            CertificateType::firstOrCreate(
                [
                    'name' => $certificateType['name'],
                ],
                $certificateType,
            );
        }
    }
}
