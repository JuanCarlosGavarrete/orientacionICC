<?php
// app/Http/Controllers/EncuestaController.php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Respuesta;
use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    public function index()
    {
        $preguntas = [
            ['categoria' => 'programacion', 'texto' => '¿Te gusta resolver problemas complejos mediante código?'],
            ['categoria' => 'programacion', 'texto' => '¿Disfrutas creando aplicaciones o sitios web?'],
            ['categoria' => 'redes', 'texto' => '¿Te interesa saber cómo se comunican los dispositivos en internet?'],
            ['categoria' => 'redes', 'texto' => '¿Te gustaría configurar y mantener redes de computadoras?'],
            ['categoria' => 'base_datos', 'texto' => '¿Te atrae la idea de organizar y gestionar grandes cantidades de información?'],
            ['categoria' => 'base_datos', 'texto' => '¿Disfrutas diseñar estructuras para almacenar datos?'],
            ['categoria' => 'analisis_datos', 'texto' => '¿Te gusta encontrar patrones y tendencias en los datos?'],
            ['categoria' => 'analisis_datos', 'texto' => '¿Te interesa usar datos para tomar decisiones?'],
            ['categoria' => 'electronica', 'texto' => '¿Te fascina cómo funcionan los circuitos y componentes electrónicos?'],
            ['categoria' => 'electronica', 'texto' => '¿Te gustaría programar microcontroladores como Arduino?'],
            ['categoria' => 'programacion_web', 'texto' => '¿Disfrutas creando interfaces web interactivas?'],
            ['categoria' => 'programacion_web', 'texto' => '¿Te gusta el diseño y la experiencia de usuario en sitios web?'],
        ];
        
        return view('encuesta.index', compact('preguntas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'numero_identidad' => 'required|string|max:20|unique:estudiantes,numero_identidad',
            'colegio' => 'required|string|max:150',
            'respuestas' => 'required|array'
        ]);

        $estudiante = Estudiante::create([
            'nombre' => $request->nombre,
            'numero_identidad' => $request->numero_identidad,
            'colegio' => $request->colegio
        ]);

        foreach ($request->respuestas as $pregunta => $respuesta) {
            Respuesta::create([
                'estudiante_id' => $estudiante->id,
                'pregunta' => $pregunta,
                'respuesta' => $respuesta,
                'categoria' => $this->getCategoria($pregunta)
            ]);
        }

        return redirect()->route('encuesta.resultado', $estudiante->id)
            ->with('success', '¡Encuesta completada!');
    }

    public function resultado($id)
    {
        $estudiante = Estudiante::with('respuestas')->findOrFail($id);
        
        $categorias = [
            'programacion' => 0,
            'redes' => 0,
            'base_datos' => 0,
            'analisis_datos' => 0,
            'electronica' => 0,
            'programacion_web' => 0
        ];

        foreach ($estudiante->respuestas as $respuesta) {
            if ($respuesta->respuesta === 'si') {
                $categorias[$respuesta->categoria]++;
            }
        }

        arsort($categorias);
        $topCategorias = array_slice($categorias, 0, 3, true);

        return view('encuesta.resultado', compact('estudiante', 'topCategorias', 'categorias'));
    }

    private function getCategoria($pregunta)
    {
        if (strpos($pregunta, 'código') !== false) return 'programacion';
        if (strpos($pregunta, 'dispositivos') !== false) return 'redes';
        if (strpos($pregunta, 'organizar') !== false) return 'base_datos';
        if (strpos($pregunta, 'patrones') !== false) return 'analisis_datos';
        if (strpos($pregunta, 'circuitos') !== false) return 'electronica';
        if (strpos($pregunta, 'interfaces') !== false) return 'programacion_web';
        return 'general';
    }
}