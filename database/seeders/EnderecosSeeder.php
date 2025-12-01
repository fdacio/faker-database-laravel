<?php

namespace Database\Seeders;

use App\Models\Endereco;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;
use Faker\Factory as FakerFactory;

class EnderecosSeeder extends Seeder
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
        $fakerBR->addProvider(new \Faker\Provider\pt_BR\Address($fakerBR));
        //$faker->addProvider(new \Faker\Provider\pt_BR\PhoneNumber($faker));

        // Faker EN (somente para nomes)
        $fakerEN = FakerFactory::create('en_US');

        Endereco::chunk(100, function ($enderecos) use ($fakerBR, $fakerEN) {
            foreach ($enderecos as $endereco) {
                $updates[] = [
                    'id'   => $endereco->id,
                    'numero'    => $fakerBR->numberBetween(10000, 90000),  // número aleatório
                    'complemento' => isset($endereco->complemento) ? $fakerBR->randomElement([
                        'Apto',
                        'Bloco',
                        'Casa',
                        'Fundos',
                        'Sala',
                        'Galpão'
                    ]) . ' ' . $fakerBR->numberBetween(1, 500) : '',

                ];
            }

            // atualiza bloco por bloco
            foreach ($updates as $update) {
                Endereco::where('id', $update['id'])
                    ->update([
                        'numero' => $update['numero'],
                        'complemento'  => $update['complemento'],
                    ]);
            }
        });
    }
}
