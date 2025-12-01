<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrevista extends Model
{
    use HasFactory;

    protected $table="entrevistas";
    
    protected $fillable = [
        'status_id',
        'corpo_id',
        'entrevistado_por',
        'estado_civil', 
        'cor', 
        'pai',
        'mae',
        'telefone',
        'naturalidade',
        'escolaridade_corpo',
        'escolaridade_corpo_serie',
        'documento_identificacao',
        'num_documento',
        'ocupacao_id',
        'aposentado',
        'data_nascimento_mae',
        'obito_fetal',
        'ocupacao_mae_id',
        'aposentado_mae',
        'escolaridade_mae',
        'tipo_de_parto',
        'morte_relacao_parto',
        'nm',
        'nv',
        'tempo_gestacao',
        'endereco_mae_id',
        'outros_beneficios',
        'digitador_id',
        'cod_cbo',
    ]; 
    protected $guarded = ['id', 'created_at', 'update_at', 'deleted_at'];

}
