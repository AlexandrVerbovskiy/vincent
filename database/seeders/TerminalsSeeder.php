<?php

namespace Database\Seeders;

use App\Models\Terminal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TerminalsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $terminals = [
            [
                "name" => "AAT APPLETON DOCK MELBOURNE",
                "code" => "AATAD"
            ],
            [
                "name" => "AAT FISHERMAN ISLAND, QLD",
                "code" => "AATFI"
            ],
            [
                "name" => "AAT Port Kembla",
                "code" => "AATPK"
            ],
            [
                "name" => "AAT WEST WEBB DOCK, MELBOURNE",
                "code" => "AATWD"
            ],
            [
                "name" => "DP World, Brisbane",
                "code" => "DPBNE"
            ],
            [
                "name" => "DP World, Burnie",
                "code" => "CONBN"
            ],
            [
                "name" => "DP World, Fisherman Islands",
                "code" => "CONFI"
            ],
            [
                "name" => "DP World, Fremantle",
                "code" => "CONFR"
            ],
            [
                "name" => "DP World, Hamilton",
                "code" => "CONHM"
            ],
            [
                "name" => "DP World, Port Botany (SYDNEY)",
                "code" => "CTLPB"
            ],
            [
                "name" => "DP World, West Swanson (MELBOURNE)",
                "code" => "CONWS"
            ],
            [
                "name" => "Flinders, Adelaide",
                "code" => "CSXWT"
            ],
            [
                "name" => "Hutchison, Fisherman Island (BRISBANE)",
                "code" => "HPAFI"
            ],
            [
                "name" => "Hutchison, Port Botany (SYDNEY)",
                "code" => "HPAPB"
            ],
            [
                "name" => "Linx Darwin",
                "code" => "LNXDW"
            ],
            [
                "name" => "P&O PORTS, APPLETON DOCK",
                "code" => "CONMEL"
            ],
            [
                "name" => "Patrick Darwin East Arm Wharf",
                "code" => "PATDW"
            ],
            [
                "name" => "Patrick, Bell Bay",
                "code" => "PTBEL"
            ],
            [
                "name" => "Patrick, East Swanson (MELBOURNE)",
                "code" => "ASES1"
            ],
            [
                "name" => "Patrick, Fisherman Islands 7 (BRISBANE)",
                "code" => "PTFIT"
            ],
            [
                "name" => "Patrick, Fremantle",
                "code" => "ASLFR"
            ],
            [
                "name" => "Patrick, Gladstone",
                "code" => "PATGL"
            ],
            [
                "name" => "Patrick, Maritime Wharf",
                "code" => "PTMAR"
            ],
            [
                "name" => "Patrick, Port Botany (SYDNEY)",
                "code" => "ASLPB"
            ],
            [
                "name" => "Patrick, Webb Dock",
                "code" => "NTLWD"
            ],
            [
                "name" => "POAG, Bell Bay",
                "code" => "CONBE"
            ],
            [
                "name" => "QUBE PORTS - DARWIN",
                "code" => "CONDW"
            ],
            [
                "name" => "QUBE Ports Bell Bay",
                "code" => "CAPBEL"
            ],
            [
                "name" => "QUBE Ports Dampier",
                "code" => "QBDAM"
            ],
            [
                "name" => "QUBE, Macquarie Point (Hobart)",
                "code" => "QBHOB"
            ],
            [
                "name" => "Victoria Int. Container Terminal (MELBOURNE)",
                "code" => "VICTM"
            ],
        ];

        foreach ($terminals as $terminal) {
            Terminal::create($terminal);
        }
    }
}
