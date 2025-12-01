<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Corpo extends Model
{
    use HasFactory;

    protected $table="corpos";
        protected $fillable = [
        'nome',
        'laudo',
        'entrevista_id',
        'num_vo',
        'ano_vo',
        'status',
        'status_anterior',
        'sexo',
        'rg',
        'orgao_emissor',
        'estado_rg',
        'cpf',
        'endereco_corpo_id',
        'data_nascimento',
        'data_entrada',
        'data_obito',
        'local_obito',
        'situacao',
        'endereco_obito_id',
        'meio_transporte',
        'meio_transporte_outro',
        'funeraria_id',
        'funeraria_retirada_id',
        'responsavel_entrega_id',
        'responsavel_corpo_id',
        'necrotomista_id',
        'corpoSera',
        'pertences',
        'cadastradoPor',
        'encaminhar_liga',
        'pendencias',
        'observacoes',
        'medico_externo',
        'estabelecimento_obito',
        'cnes_estabelecimento',
        'natimorto',
        'encaminhar_itep',
        'nacionalidade',
        'tipo_documento',
        'numero_documento',
        'destino_do_corpo',
        'data_finalizacao',
        'data_recebimento',
        'digitador_id',
        'justificativa',
        'estabelecimento_destino',
    ];
    protected $guarded = ['id', 'created_at', 'update_at', 'deleted_at'];

}
