<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Port;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('ports')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $ports = [
            [
                'un_code' => 'AUSYD',
                'port' => 'SYDNEY',
                'country' => 'AUSTRALIA',
                'status' => 'loading',
                'port_country_name' => 'SYDNEY, AUSTRALIA',
            ],
            [
                'un_code' => 'AUMEL',
                'port' => 'MELBOURNE',
                'country' => 'AUSTRALIA',
                'status' => 'loading',
                'port_country_name' => 'MELBOURNE, AUSTRALIA',
            ],
            [
                'un_code' => 'AUBNE',
                'port' => 'BRISBANE',
                'country' => 'AUSTRALIA',
                'status' => 'loading',
                'port_country_name' => 'BRISBANE, AUSTRALIA',
            ],
            [
                'un_code' => 'AUADL',
                'port' => 'ADELAIDE',
                'country' => 'AUSTRALIA',
                'status' => 'loading',
                'port_country_name' => 'ADELAIDE, AUSTRALIA',
            ],
            [
                'un_code' => 'AUFRE',
                'port' => 'FREMANTLE',
                'country' => 'AUSTRALIA',
                'status' => 'loading',
                'port_country_name' => 'FREMANTLE, AUSTRALIA',
            ],
            [
                'un_code' => 'AUBEL',
                'port' => 'BELL BAY',
                'country' => 'AUSTRALIA',
                'status' => 'loading',
                'port_country_name' => 'BELL BAY, AUSTRALIA',
            ],
            [
                'un_code' => 'AUDRW',
                'port' => 'DARWIN',
                'country' => 'AUSTRALIA',
                'status' => 'loading',
                'port_country_name' => 'DARWIN, AUSTRALIA',
            ],
            [
                'un_code' => 'NZLYT',
                'port' => 'LYTTELTON',
                'country' => 'NEW ZEALAND',
                'status' => 'loading',
                'port_country_name' => 'LYTTELTON, NEW ZEALAND',
            ],
            [
                'un_code' => 'NZAKL',
                'port' => 'AUCKLAND',
                'country' => 'NEW ZEALAND',
                'status' => 'loading',
                'port_country_name' => 'AUCKLAND, NEW ZEALAND',
            ],
            [
                'un_code' => 'KRKAN',
                'port' => 'KWANGYANG',
                'country' => 'SOUTH KOREA',
                'status' => 'loading',
                'port_country_name' => 'KWANGYANG, SOUTH KOREA',
            ],
            [
                'un_code' => 'CNTXG',
                'port' => 'XINGANG TIANJIN',
                'country' => 'CHINA',
                'status' => 'destination',
                'port_country_name' => 'XINGANG TIANJIN, CHINA',
            ],
            [
                'un_code' => 'CNNBG',
                'port' => 'NINGBO, ZHEJIANG',
                'country' => 'CHINA',
                'status' => 'destination',
                'port_country_name' => 'NINGBO, ZHEJIANG, CHINA',
            ],
            [
                'un_code' => 'CNNSA',
                'port' => 'NANSHA PORT',
                'country' => 'CHINA',
                'status' => 'destination',
                'port_country_name' => 'NANSHA PORT, CHINA',
            ],
            [
                'un_code' => 'CNXIN',
                'port' => 'XINHUI PORT',
                'country' => 'CHINA',
                'status' => 'destination',
                'port_country_name' => 'XINHUI PORT, CHINA',
            ],
            [
                'un_code' => 'MYPEN',
                'port' => 'PENANG',
                'country' => 'MALAYSIA',
                'status' => 'destination',
                'port_country_name' => 'PENANG, MALAYSIA',
            ],
            [
                'un_code' => 'MYPKG',
                'port' => 'PORT KLANG',
                'country' => 'MALAYSIA',
                'status' => 'destination',
                'port_country_name' => 'PORT KLANG, MALAYSIA',
            ],
            [
                'un_code' => 'VNHPH',
                'port' => 'HAIPHONG',
                'country' => 'VIETNAM',
                'status' => 'destination',
                'port_country_name' => 'HAIPHONG, VIETNAM',
            ],
            [
                'un_code' => 'VNVCA',
                'port' => 'CAN THO',
                'country' => 'VIETNAM',
                'status' => 'destination',
                'port_country_name' => 'CAN THO, VIETNAM',
            ],
            [
                'un_code' => '',
                'port' => 'BINH DUONG',
                'country' => 'VIETNAM',
                'status' => 'destination',
                'port_country_name' => 'BINH DUONG, VIETNAM',
            ],
            [
                'un_code' => 'VNVUT',
                'port' => 'VUNG TAU',
                'country' => 'VIETNAM',
                'status' => 'destination',
                'port_country_name' => 'VUNG TAU, VIETNAM',
            ],
            [
                'un_code' => 'VNTCT',
                'port' => 'CAI MEP',
                'country' => 'VIETNAM',
                'status' => 'destination',
                'port_country_name' => 'CAI MEP, VIETNAM',
            ],
            [
                'un_code' => 'THBKK',
                'port' => 'BANGKOK',
                'country' => 'THAILAND',
                'status' => 'destination',
                'port_country_name' => 'BANGKOK, THAILAND',
            ],
            [
                'un_code' => 'THLCH',
                'port' => 'LAEM CHABANG',
                'country' => 'THAILAND',
                'status' => 'destination',
                'port_country_name' => 'LAEM CHABANG, THAILAND',
            ],
            [
                'un_code' => 'THLKR',
                'port' => 'LAT KRABANG',
                'country' => 'THAILAND',
                'status' => 'destination',
                'port_country_name' => 'LAT KRABANG, THAILAND',
            ],
            [
                'un_code' => 'IDJKT',
                'port' => 'JAKARTA',
                'country' => 'INDONESIA',
                'status' => 'destination',
                'port_country_name' => 'JAKARTA, INDONESIA',
            ],
            [
                'un_code' => 'IDSUB',
                'port' => 'SURABAYA',
                'country' => 'INDONESIA',
                'status' => 'destination',
                'port_country_name' => 'SURABAYA, INDONESIA',
            ],
            [
                'un_code' => 'HKHKG',
                'port' => 'HONG KONG',
                'country' => 'HONG KONG',
                'status' => 'destination',
                'port_country_name' => 'HONG KONG, HONG KONG',
            ],
            [
                'un_code' => 'TWKHH',
                'port' => 'KAOHSIUNG',
                'country' => 'TAIWAN',
                'status' => 'destination',
                'port_country_name' => 'KAOHSIUNG, TAIWAN',
            ],
            [
                'un_code' => 'KRICH',
                'port' => 'INCHEON',
                'country' => 'SOUTH KOREA',
                'status' => 'destination',
                'port_country_name' => 'INCHEON, SOUTH KOREA',
            ],
            [
                'un_code' => 'KRPUS',
                'port' => 'BUSAN',
                'country' => 'SOUTH KOREA',
                'status' => 'destination',
                'port_country_name' => 'BUSAN, SOUTH KOREA',
            ],
            [
                'un_code' => 'SGSIN',
                'port' => 'SINGAPORE',
                'country' => 'SINGAPORE',
                'status' => 'destination',
                'port_country_name' => 'SINGAPORE, SINGAPORE',
            ],
        ];

        foreach ($ports as $port) {
            Port::create([
                'name' => $port['port'],
                'country_id' => Country::where('name',ucfirst(strtolower($port['country'])))->first()->id,
                'status' => $port['status'],
                'un_code' => $port['un_code'],
                'port_country_name' => $port['port_country_name'],
            ]);
        }
    }
}
