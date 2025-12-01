<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Endereco extends Model
{
    use HasFactory;

    protected $table="enderecos";
    protected $fillable = ['cep','logradouro','bairro','cidade','estado','numero', 'complemento', 'corpo_id', 'pais','endereco_postal'];
    protected $guarded = ['id', 'created_at', 'update_at', 'deleted_at'];
}
