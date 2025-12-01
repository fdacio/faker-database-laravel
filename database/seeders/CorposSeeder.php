<?php

namespace Database\Seeders;

use App\Models\Corpo;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;
use Faker\Factory as FakerFactory;

class CorposSeeder extends Seeder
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
        //$faker->addProvider(new \Faker\Provider\pt_BR\PhoneNumber($faker));
        
        // Faker EN (somente para nomes)
        $fakerEN = FakerFactory::create('en_US');

        Corpo::chunk(100, function ($corpos)use ($fakerBR, $fakerEN) {
            foreach ($corpos as $corpo) {
                $updates[] = [
                    'id'   => $corpo->id,
                    'nome' => $fakerEN->name(),
                    'cpf'  => $fakerBR->cpf(),
                    'rg'   => $this->gerarRG(),
                ];
            }

            // atualiza bloco por bloco
            foreach ($updates as $update) {
                Corpo::where('id', $update['id'])
                    ->update([
                        'nome' => $update['nome'],
                        'cpf'  => $update['cpf'],
                        'rg'   => $update['rg']
                    ]);
            }
        });
    }

        /**
     * Gerador simples de RG aleatório com DV
     */
    private function gerarRG()
    {
        $numeroBase = '';

        for ($i = 0; $i < 8; $i++) {
            $numeroBase .= random_int(0, 9);
        }

        $soma = 0;
        for ($i = 0; $i < 8; $i++) {
            $soma += intval($numeroBase[$i]) * (2 + $i);
        }

        $dv = 11 - ($soma % 11);
        if ($dv >= 10) {
            $dv = 0;
        }

        return $numeroBase . $dv;
    }

}
