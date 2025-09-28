<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KlachtSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $klachten = [
            [
                'naam' => 'Jan Jansen',
                'email' => 'jan.jansen@example.com',
                'categorie' => 'straatverlichting',
                'beschrijving' => 'De straatlantaarn op de hoek van de Hoofdstraat en Kerkstraat doet het niet meer. Dit zorgt voor een onveilige situatie in de avonduren.',
                'adres' => 'Hoofdstraat 1, 1234 AB Voorbeeldstad',
                'latitude' => 52.0907,
                'longitude' => 5.1214,
                'status' => 'open',
                'ip_adres' => '192.168.1.1',
            ],
            [
                'naam' => 'Maria de Vries',
                'email' => 'maria.devries@example.com',
                'categorie' => 'zwerfvuil',
                'beschrijving' => 'Er ligt veel zwerfvuil in het park aan de Parkstraat. Vooral plastic flessen en voedselverpakkingen.',
                'adres' => 'Parkstraat 15, 1234 AB Voorbeeldstad',
                'latitude' => 52.0915,
                'longitude' => 5.1225,
                'status' => 'in_behandeling',
                'ip_adres' => '192.168.1.2',
            ],
            [
                'naam' => 'Piet Bakker',
                'email' => 'piet.bakker@example.com',
                'categorie' => 'groenvoorziening',
                'beschrijving' => 'De bomen in de Boomstraat hebben dode takken die gevaarlijk kunnen zijn bij storm.',
                'adres' => 'Boomstraat 8, 1234 AB Voorbeeldstad',
                'latitude' => 52.0923,
                'longitude' => 5.1198,
                'status' => 'gesloten',
                'ip_adres' => '192.168.1.3',
            ],
            [
                'naam' => 'Anna Smit',
                'email' => 'anna.smit@example.com',
                'categorie' => 'wegdek',
                'beschrijving' => 'Er zit een groot gat in de weg op de Dorpsstraat ter hoogte van huisnummer 25. Dit is gevaarlijk voor fietsers.',
                'adres' => 'Dorpsstraat 25, 1234 AB Voorbeeldstad',
                'latitude' => 52.0899,
                'longitude' => 5.1189,
                'status' => 'open',
                'ip_adres' => '192.168.1.4',
            ],
            [
                'naam' => 'Kees van der Berg',
                'email' => 'kees.vandenberg@example.com',
                'categorie' => 'overig',
                'beschrijving' => 'De speeltuin aan de Schoolstraat heeft kapotte speeltoestellen. De schommel is gebroken en de glijbaan heeft scherpe randen.',
                'adres' => 'Schoolstraat 12, 1234 AB Voorbeeldstad',
                'latitude' => 52.0931,
                'longitude' => 5.1167,
                'status' => 'in_behandeling',
                'ip_adres' => '192.168.1.5',
            ],
        ];

        foreach ($klachten as $klacht) {
            \DB::table('klachten')->insert(array_merge($klacht, [
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(0, 5)),
            ]));
        }
    }
}
