<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Leito extends Model
{
    protected $table = 'leito';
    public $timestamps = false;
    protected $appends = ['bl_status_ocupacao'];
    protected $fillable = [
        'nr_leito',
        'nr_cpf',
    ];


    protected function nrLeito(): Attribute
    {
        return Attribute::make(
            // Garante que ao ler do banco, o valor venha em maiúsculas
            get: fn ($value) => strtoupper($value),

            // Garante que antes de salvar no banco, o valor seja convertido para maiúsculas
            set: fn ($value) => strtoupper($value),
        );
    }
    
    
    protected function blStatusOcupacao(): Attribute
    {
        return Attribute::make(
            // A lógica agora depende apenas da existência do CPF
            get: fn () => !empty($this->nr_cpf) ? 'ocupado' : 'vago',
        );

        /*return Attribute::make(
            // Accessor: No banco (boolean) -> Na aplicação (string)
            get: fn ($value) => $value ? 'ocupado' : 'vago',

            // Mutator: Na aplicação (string) -> No banco (boolean)
            set: function ($value) {
                // Se já for booleano ou 1, ou se for a string 'ocupado'
                if ($value === true || $value === 1 || $value === '1' || $value === 'ocupado') {
                    return true;
                }
                return false;
            }
        );*/
    }

    protected function nrCpf(): Attribute
    {
        return Attribute::make(
            // Ao sair do banco: Formata 12345678901 em 123.456.789-01
            get: fn ($value) => preg_replace("/(\d{3})(\d{3})(\d{3})(\d{2})/", "$1.$2.$3-$4", $value),

            // Ao salvar no banco: Remove tudo que não for número (ponto, traço, etc)
            set: fn ($value) => preg_replace('/[^0-9]/', '', $value),
        );
    }
}