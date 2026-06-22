<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Operacion; // Importante para conectar con la base de datos

class CalculadoraController extends Controller
{
    public function index()
    {
        return view('calculadora');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'numero1' => 'required|numeric',
            'numero2' => 'required|numeric',
            'operacion' => 'required|in:suma,resta,multiplicacion,division,modulo',
        ]);

        $numero1 = $request->input('numero1');
        $numero2 = $request->input('numero2');
        $operacion = $request->input('operacion');

        $simbolos = [
            'suma' => '+',
            'resta' => '-',
            'multiplicacion' => '*',
            'division' => '/',
            'modulo' => '%'
        ];
        $simbolo = $simbolos[$operacion] ?? '';

        switch ($operacion) {
            case 'suma':
                $resultado = $numero1 + $numero2;
                break;
            case 'resta':
                $resultado = $numero1 - $numero2;
                break;
            case 'multiplicacion':
                $resultado = $numero1 * $numero2;
                break;
            case 'division':
                if ($numero2 == 0) {
                    return back()->withInput()->with('error', 'No se puede dividir entre cero.');
                }
                $resultado = $numero1 / $numero2;
                break;
            case 'modulo':
                if ($numero2 == 0) {
                    return back()->withInput()->with('error', 'No se puede dividir entre cero.');
                }
                $resultado = $numero1 % $numero2;
                break;
        }

        // Ejercicio 5: Guardar de forma automática en la base de datos
        Operacion::create([
            'numero1' => $numero1,
            'simbolo' => $simbolo,
            'numero2' => $numero2,
            'resultado' => $resultado
        ]);

        return view('calculadora', compact('resultado', 'simbolo', 'numero1', 'numero2'));
    }

    // Ejercicio 6: Método para obtener los datos del historial
    public function historial()
    {
        $operaciones = Operacion::latest()->get();
        return view('historial', compact('operaciones'));
    }
}