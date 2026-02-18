<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LeitoController; 


Route::get('/',                           [LeitoController::class, 'none'   ]);  //Nenhuma acao
Route::get('/all/{ignore?}',              [LeitoController::class, 'index'  ]);  //Listagem de leitos com seu respectivo status de ocupação
Route::get('/add/{id}/{cpf}/{ignore?}',   [LeitoController::class, 'create' ]);  //Incluir um paciente em um leito
Route::get('/mov/{id}/{cpf}/{ignore?}',   [LeitoController::class, 'update' ]);  //Transferir um paciente para outro leito
Route::get('/rem/{id}/{ignore?}',         [LeitoController::class, 'destroy']);  //Desocupar um leito
Route::get('/sit/{id_cpf}/{ignore?}',     [LeitoController::class, 'show'   ]);  //->where('id_cpf', '([0-9]{11}|[a-zA-Z][0-9]{2})');
    //Descobrir o status de ocupação de um leito/Descobrir o leito de um paciente a partir do CPF
    // Explicação do Regex:
    // [0-9]{11} -> Aceita exatamente 11 números (CPF)
    // |         -> OU
    // [A-Z][0-9]{2} -> Aceita uma letra maiúscula seguida de dois números (LNN)
Route::fallback(function(){
    return response()->json(['message' => 'Rota não encontrada.'], 404);
});