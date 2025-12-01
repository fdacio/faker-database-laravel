<?php

namespace Database\Seeders;

use App\Models\Entrevista;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;
use Faker\Factory as FakerFactory;

class EntrevistasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(Faker $faker)
    {
        // Faker BR
        $fakerBR = FakerFactory::create('pt_BR');
        $fakerBR->addProvider(new \Faker\Provider\pt_BR\Person($fakerBR));
        //$faker->addProvider(new \Faker\Provider\pt_BR\Person($faker));
        //$faker->addProvider(new \Faker\Provider\pt_BR\Address($faker));
        $fakerBR->addProvider(new \Faker\Provider\pt_BR\PhoneNumber($faker));

        // Faker EN (somente para nomes)
        $fakerEN = FakerFactory::create('en_US');

        Entrevista::chunk(100, function ($entrevistas) use ($fakerBR, $fakerEN) {
            foreach ($entrevistas as $entrevista) {
                $updates[] = [
                    'id'   => $entrevista->id,
                    'pai' => $fakerEN->name(),
                    'mae'  => $fakerEN->name(),
                    'telefone' => $fakerBR->phoneNumber(),
                    'num_documento' => $fakerBR->numberBetween(10000000000, 90000000000),
                ];
            }

            // atualiza bloco por bloco
            foreach ($updates as $update) {
                Entrevista::where('id', $update['id'])
                    ->update([
                        'pai' => $update['pai'],
                        'mae'  => $update['mae'],
                        'telefone'   => $update['telefone'],
                        'num_documento'   => $update['num_documento'],
                    ]);
            }
        });
    }
}
