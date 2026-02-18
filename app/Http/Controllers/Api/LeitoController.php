<?php

namespace App\Http\Controllers\Api;


use App\Models\Leito;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\Validator;

class LeitoController extends Controller
{
    /**
     * 
     * URL:  /all/NULL
     * - Listagem de leitos com seu respectivo status de ocupação
    */
    public function index(): JsonResponse
    {
        return response()->json([
            'status'  => 'success',
            'message' => 'Listagem de leitos com seu respectivo status de ocupação.',
            'data'    => Leito::all()
        ], 200);
    }


    /**
     * 
     * 
     * URL: /add/{id}/{cpf}
     * -Incluir um paciente em um leito
     */
    public function create(String  $id, String  $cpf): JsonResponse
    {
        
        try {

            $validator = Validator::make(['id' => $id, 'cpf' => $cpf], [
                'id'  => 'required|regex:/^[A-Za-z]\d{2}$/',
                'cpf' => 'required|min:11'
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => 'Formato inválido, ver parametro(s).'], 422);
            }


            //Identifica se ja existe no banco algum dos dois registros.
            $leitos = Leito::where('nr_leito', strtoupper($id)) 
                         ->orWhere('nr_cpf'  , preg_replace('/[^0-9]/', '', $cpf))
                         ->get();

            if ($leitos->count() > 0){
                $message = '';
                foreach ($leitos as $value) {
                    $id  = strtoupper($id);
                    if( $value->nr_leito == $id ){
                        $message.= 'O Leito de número ('.$id.') já foi cadastrado, verifique a disponibilidade. ';
                    }
                    if( $value->nr_cpf == $cpf  && $leitos->count() >1){
                        $id  = strtoupper($value->nr_leito);
                        $cpf = preg_replace('/[^0-9]/', '', $cpf);
                        $cpf = preg_replace("/(\d{3})(\d{3})(\d{3})(\d{2})/", "$1.$2.$3-$4", $cpf );
                        $message.= 'O paciente de CPF ('.$cpf.') já possui o leito ('.$id.') vinculado. ';
                    }
                }
                return response()->json([
                    'status'  => 'error',
                    'message' => $message
                ], 404);                
            }

            $id    = strtoupper($id);
            $cpf   = preg_replace('/[^0-9]/', '', $cpf);
            $leito = Leito::create(['nr_leito' => $id, 'nr_cpf' => $cpf]);
            return response()->json([
                'status'  => 'success',
                'message' => 'O paciente de CPF ('.$leito->nr_leito.') foi incluido ao leito ('.$leito->nr_cpf.')',
                'data'    => $leito
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Falha ao carregar as informações.'
            ], 500);
        }        
    }


    /**
     * 
     * URL: /sit/{id_cpf}
     * -Descobrir o status de ocupação de um leito
     * -Descobrir o leito de um paciente a partir do CPF
     */
    public function show(String  $id_cpf): JsonResponse 
    {

        $validator = Validator::make(['identificador' => $id_cpf], [
            'identificador' => 'required|regex:/^([A-Za-z]\d{2}|\d{11})$/'
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => 'Formato inválido, ver parametro(s).'], 422);
        }
        
        
        $leito = Leito::where('nr_leito', strtoupper($id_cpf)) 
                    ->orWhere('nr_cpf'  , preg_replace('/[^0-9]/', '', $id_cpf))
                    ->first();

        if (!$leito) {
            return response()->json([
                'status'  => 'error',
                'message' => "Leito ou Paciente não encontrado com o identificador: $id_cpf"
            ], 404);
        }

        return response()->json(['status'=> 'success','data' => $leito],200);
    }


    /**
     * 
     * URL: /mov/{id}/{cpf}
     * - Transferir um paciente para outro leito
     */
    public function update(String  $id, String  $cpf): JsonResponse
    {
        try {
            $validator = Validator::make(['id' => $id, 'cpf' => $cpf], [
                'id'  => 'required|regex:/^[A-Za-z]\d{2}$/',
                'cpf' => 'required|min:11'
            ]);
            if ($validator->fails()) {
                return response()->json(['error' => 'Formato inválido, ver parametro(s).'], 422);
            }


            $id         = strtoupper($id);
            $cpfLimpo   = preg_replace('/[^0-9]/', '', $cpf);
            $paciente   = Leito::where('nr_cpf'  , $cpfLimpo)->first();
            $leitoAtual = Leito::where('nr_leito', $id      )->first();
            
            if(!$paciente){
                return response()->json([
                    'status'  => 'error',
                    'message' => 'O paciente de CPF ('.$cpf.') não foi encontrado.'
                ], 404);
            }
            if(!$leitoAtual){
                return response()->json([
                    'status'  => 'error',
                    'message' => 'O leito de numero ('.$id.') não foi encontrado.'
                ], 404);
            }
            if( strlen($leitoAtual->nr_cpf)>0){
                return response()->json([
                    'status'  => 'error',
                    'message' => 'O leito de numero ('.$id.') ainda está ocupado.'
                ], 422);
            }
            if( $leitoAtual->nr_leito == $paciente->nr_leito){
                return response()->json([
                    'status'  => 'error',
                    'message' => 'O paciente de CPF ('.$cpf.') já esta registrado no leito ('.$id.').'
                ], 422);
            }


            DB::beginTransaction();
            // 2. Libera o leito antigo
            Leito::where('nr_leito', $paciente->nr_leito)->update(['nr_cpf' => null]);

            // 1. Ocupa o novo leito
            Leito::where('nr_leito', $leitoAtual->nr_leito)->update(['nr_cpf' => $cpfLimpo]);

            DB::commit();            

            return response()->json(['message' => 'Sucesso na troca de leito - paciente de CPF ('.$cpf.'), novo leito ('.$id.')'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Falha ao carregar as informações.'.$e->getMessage()
            ], 500);
        } 
    }


    /**
     * 
     * 
     * URL: /rem/{id}
     * -Desocupar um leito
     */
    public function destroy(String $id): JsonResponse
    {
        try {

            $validator = Validator::make(['id' => $id], ['id' => 'required|regex:/^[A-Za-z]\d{2}$/']);
            if ($validator->fails()) {
                return response()->json(['error' => 'Formato inválido, ver parametro(s).'], 422);
            }

            $id = strtoupper($id);
            $rows = Leito::where('nr_leito', $id  )
                        ->update(['nr_cpf'=> null]);

            if ($rows === 0) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'O Leito ('.$id.') não foi encontrado.'
                ], 404);
            }
            return response()->json([
                'status'  => 'success',
                'message' => 'O Leito ('.$id.') foi desocupado pelo paciente.',
                'data'    => $id
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Falha ao carregar as informações.'
            ], 500);
        }     
    }


    public function none(): JsonResponse
    {
        return response()->json([
            'status'  => 'success',
            'mensagem'=> 'Leia o README para mais informacoes. ',
            'opcao_1' => '[Lista todos           - /all/null      ] ',
            'opcao_2' => '[Adiciona paciente     - /add/{id}/{cpf}] ',
            'opcao_3' => '[Move o paciente       - /mov/{id}/{cpf}] ',
            'opcao_4' => '[Remove o paciente     - /rem/{id}      ] ',
            'opcao_5' => '[Pesquisa p/ id ou cpf - /sit/{id_cpf}  ] '
        ], 200); 
    }


}
