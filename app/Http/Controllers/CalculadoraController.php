<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class CalculadoraController extends Controller
{

    public function indexContinua() 
    {
        $fita = DB::table('historico_calculos')->orderBy('id', 'asc')->get();
        $ultimoAcumulado = $fita->last()?->acumulado ?? 0;

        return view('calculadora_continua', compact('fita', 'ultimoAcumulado'));
    }

    public function calcularContinua(Request $request) 
    {
        $dados = $request->validate([
            'num' => 'required|numeric',
            'operacao' => 'required|in:soma,sub,mult,div'
        ], [
            'num.required' => 'O preenchimento do número é obrigatório!',
            'num.numeric'  => 'Digite exclusivamente números.'
        ]);

        $ultimoRegistro = DB::table('historico_calculos')->orderBy('id', 'desc')->first();
        $acumuladoAnterior = $ultimoRegistro ? $ultimoRegistro->acumulado : 0;
        
        $novoNumero = $dados['num'];
        $op = $dados['operacao'];
        $novoAcumulado = 0;

        if ($op == 'soma') {
            $novoAcumulado = $acumuladoAnterior + $novoNumero;
        } elseif ($op == 'sub') {
            $novoAcumulado = $acumuladoAnterior - $novoNumero;
        } elseif ($op == 'mult') {
            $novoAcumulado = $acumuladoAnterior * $novoNumero;
        } elseif ($op == 'div') {
            $novoAcumulado = $novoNumero != 0 ? ($acumuladoAnterior / $novoNumero) : $acumuladoAnterior;
        }

        DB::table('historico_calculos')->insert([
            'valor' => $novoNumero,
            'operacao' => $op,
            'acumulado' => $novoAcumulado,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/calculadora-continua');
    }
    public function limparContinua() 
    {
        DB::table('historico_calculos')->truncate();
        
        return redirect('/calculadora-continua');
    }
}