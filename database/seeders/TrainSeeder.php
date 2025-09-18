<?php

namespace Database\Seeders;
use App\Models\Train;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Generator as Faker;

class TrainSeeder extends Seeder
{
    public function run(Faker $faker): void
    {
       
        for($i=0; $i<200;$i++){
            
            $newTrain = new Train();

            $newTrain->azienda=$faker->company();
            $newTrain->stazione_partenza=$faker->city();
            $newTrain->stazione_arrivo=$faker->city();
            $newTrain->orario_partenza=$faker->time();
            $newTrain->orario_arrivo=$faker->time();
            $newTrain->codice_treno=$faker->bothify('????####');
            $newTrain->totale_carrozze=$faker->numberBetween(10,200);
            $newTrain->in_orario=$faker->numberBetween(0,1);
            $newTrain->cancellato=$faker->numberBetween(0,1);

            $newTrain->save();






            

        }


    }
}