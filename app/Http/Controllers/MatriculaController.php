<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matricula; // Importa Model para acessar o banco
use Illuminate\Validation\Rule;

class MatriculaController extends Controller
{
    public function criar()
    {
        // Apenas retorna a tela de cadastro (criar depois)
        return view('matriculas.criar'); 
    }

    public function salvar(Request $request)
    {
        // 1 Validação dos inputs
        $request->validate([
            'nome_aluno' => [
            'required',
            'string',
            'max:255',

            //O nome não pode se repetir no MESMO curso
            Rule::unique('matriculas')->where(function ($query) use ($request) {
                
            return $query->where('curso', $request->curso);
            })
        ],
            'curso' => 'required|string|max:255',
    ], [
        'nome_aluno.unique' => 'Este aluno já está matriculado neste curso!'
        ]);

        // 2 Geração do número sequencial
        $anoAtual = date('Y'); // Pega o ano atual

        // Busca a última matrícula que começa com o ano atual, em ordem decrescente
        $ultimaMatricula = Matricula::where('numero_matricula', 'like', $anoAtual . '%')
                                    ->orderBy('numero_matricula', 'desc')
                                    ->first();

        if ($ultimaMatricula) {
            // Se já existe, pega os últimos 4 dígitos, soma 1
            // Ex: substr("20260009", 4) pega "0009". (int) transforma em 9. + 1 = 10.
            $ultimoNumero = (int) substr($ultimaMatricula->numero_matricula, 4) + 1;
        } else {
            // Se for a primeira do ano, começa no 1
            $ultimoNumero = 1;
        }

        // Transforma o número em string com 4 dígitos (ex: 10 vira "0010")
        $numeroFormatado = str_pad($ultimoNumero, 4, '0', STR_PAD_LEFT);
        
        // Junta o ano com o número (ex: "2026" . "0010" = "20260010")
        $numeroFinal = $anoAtual . $numeroFormatado;

        // 3 Salva no banco de dados
        Matricula::create([
            'numero_matricula' => $numeroFinal,
            'nome_aluno' => $request->nome_aluno,
            'curso' => $request->curso,
        ]);

        // 4 Redireciona de volta com mensagem de sucesso
        return redirect()->back()->with('sucesso', 'Matrícula ' . $numeroFinal . ' realizada com sucesso!');
    }

    // Método para listar todas as matrículas
    public function listar()
    {
        $matriculas = Matricula::all(); // Pega tudo do banco
        return view('matriculas.dashboard', compact('matriculas'));
    }

    //Método para deletar uma matrícula
    public function deletar($id)
    {
        $matricula = Matricula::findOrFail($id);
        $matricula->delete();

        return redirect('/dashboard')->with('sucesso', 'Matrícula removida com sucesso!');
    }
}
