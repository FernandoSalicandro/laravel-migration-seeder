<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('trains')->insert([
            [
                'azienda' => 'Trenitalia',
                'stazione_partenza' => 'Roma Termini',
                'stazione_arrivo' => 'Milano Centrale',
                'orario_partenza' => '08:00:00',
                'orario_arrivo' => '12:30:00',
                'codice_treno' => 'TR1001',
                'totale_carrozze' => 10,
                'in_orario' => true,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Italo',
                'stazione_partenza' => 'Napoli Centrale',
                'stazione_arrivo' => 'Torino Porta Nuova',
                'orario_partenza' => '09:15:00',
                'orario_arrivo' => '14:45:00',
                'codice_treno' => 'IT2002',
                'totale_carrozze' => 8,
                'in_orario' => true,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Trenord',
                'stazione_partenza' => 'Milano Centrale',
                'stazione_arrivo' => 'Bergamo',
                'orario_partenza' => '07:30:00',
                'orario_arrivo' => '08:40:00',
                'codice_treno' => 'TN3003',
                'totale_carrozze' => 6,
                'in_orario' => false,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Trenitalia',
                'stazione_partenza' => 'Firenze SMN',
                'stazione_arrivo' => 'Venezia S. Lucia',
                'orario_partenza' => '10:00:00',
                'orario_arrivo' => '12:20:00',
                'codice_treno' => 'TR4004',
                'totale_carrozze' => 9,
                'in_orario' => true,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Italo',
                'stazione_partenza' => 'Roma Termini',
                'stazione_arrivo' => 'Bologna Centrale',
                'orario_partenza' => '11:45:00',
                'orario_arrivo' => '13:30:00',
                'codice_treno' => 'IT5005',
                'totale_carrozze' => 7,
                'in_orario' => true,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Trenord',
                'stazione_partenza' => 'Como S. Giovanni',
                'stazione_arrivo' => 'Milano Centrale',
                'orario_partenza' => '06:50:00',
                'orario_arrivo' => '07:40:00',
                'codice_treno' => 'TN6006',
                'totale_carrozze' => 5,
                'in_orario' => false,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Trenitalia',
                'stazione_partenza' => 'Genova Piazza Principe',
                'stazione_arrivo' => 'La Spezia Centrale',
                'orario_partenza' => '13:00:00',
                'orario_arrivo' => '14:30:00',
                'codice_treno' => 'TR7007',
                'totale_carrozze' => 8,
                'in_orario' => true,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Italo',
                'stazione_partenza' => 'Venezia Mestre',
                'stazione_arrivo' => 'Padova',
                'orario_partenza' => '15:10:00',
                'orario_arrivo' => '15:40:00',
                'codice_treno' => 'IT8008',
                'totale_carrozze' => 4,
                'in_orario' => true,
                'cancellato' => false,
            ],
            [
                'azienda' => 'Trenord',
                'stazione_partenza' => 'Brescia',
                'stazione_arrivo' => 'Milano Centrale',
                'orario_partenza' => '16:20:00',
                'orario_arrivo' => '17:30:00',
                'codice_treno' => 'TN9009',
                'totale_carrozze' => 6,
                'in_orario' => false,
                'cancellato' => true,
            ],
            [
                'azienda' => 'Trenitalia',
                'stazione_partenza' => 'Roma Termini',
                'stazione_arrivo' => 'Napoli Centrale',
                'orario_partenza' => '18:00:00',
                'orario_arrivo' => '19:10:00',
                'codice_treno' => 'TR1010',
                'totale_carrozze' => 10,
                'in_orario' => true,
                'cancellato' => false,
            ],
        ]);
    }
}