<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Respuesta;
use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    /**
     * Muestra el formulario de la encuesta
     */
    public function index()
    {
        // Definir las preguntas aquí para pasarlas a la vista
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
        
        // Pasar las preguntas a la vista
        return view('encuesta.index', compact('preguntas'));
    }

    /**
     * Guarda las respuestas de la encuesta
     */
    public function store(Request $request)
    {
        // Validar los datos
        $request->validate([
            'nombre' => 'required|string|max:100',
            'numero_identidad' => 'required|string|max:20|unique:estudiantes,numero_identidad',
            'colegio' => 'required|string|max:150',
            'respuestas' => 'required|array|min:12'
        ]);

        // Guardar estudiante
        $estudiante = Estudiante::create([
            'nombre' => $request->nombre,
            'numero_identidad' => $request->numero_identidad,
            'colegio' => $request->colegio
        ]);

        // Guardar respuestas
        foreach ($request->respuestas as $pregunta => $respuesta) {
            Respuesta::create([
                'estudiante_id' => $estudiante->id,
                'pregunta' => $pregunta,
                'respuesta' => $respuesta,
                'categoria' => $this->getCategoriaFromPregunta($pregunta)
            ]);
        }

        return redirect()->route('encuesta.resultado', $estudiante->id)
            ->with('success', '¡Encuesta completada exitosamente!');
    }

    /**
     * Muestra los resultados de la encuesta
     */
    public function resultado($id)
    {
        $estudiante = Estudiante::with('respuestas')->findOrFail($id);
        
        // Inicializar todas las categorías en 0
        $categorias = [
            'programacion' => 0,
            'redes' => 0,
            'base_datos' => 0,
            'analisis_datos' => 0,
            'electronica' => 0,
            'programacion_web' => 0
        ];

        // Contar respuestas positivas por categoría
        foreach ($estudiante->respuestas as $respuesta) {
            if ($respuesta->respuesta === 'si') {
                if (isset($categorias[$respuesta->categoria])) {
                    $categorias[$respuesta->categoria]++;
                }
            }
        }

        // Ordenar de mayor a menor
        arsort($categorias);
        
        // Obtener las 3 principales
        $topCategorias = array_slice($categorias, 0, 3, true);

        return view('encuesta.resultado', compact('estudiante', 'topCategorias', 'categorias'));
    }

    /**
     * Obtiene la categoría de una pregunta basada en su contenido
     */
    private function getCategoriaFromPregunta($pregunta)
    {
        $pregunta = strtolower($pregunta);
        
        if (strpos($pregunta, 'código') !== false || 
            strpos($pregunta, 'problemas') !== false || 
            strpos($pregunta, 'aplicaciones') !== false) {
            return 'programacion';
        }
        
        if (strpos($pregunta, 'dispositivos') !== false || 
            strpos($pregunta, 'redes') !== false || 
            strpos($pregunta, 'internet') !== false) {
            return 'redes';
        }
        
        if (strpos($pregunta, 'organizar') !== false || 
            strpos($pregunta, 'información') !== false || 
            strpos($pregunta, 'estructuras') !== false) {
            return 'base_datos';
        }
        
        if (strpos($pregunta, 'patrones') !== false || 
            strpos($pregunta, 'tendencias') !== false || 
            strpos($pregunta, 'decisiones') !== false) {
            return 'analisis_datos';
        }
        
        if (strpos($pregunta, 'circuitos') !== false || 
            strpos($pregunta, 'componentes') !== false || 
            strpos($pregunta, 'microcontroladores') !== false) {
            return 'electronica';
        }
        
        if (strpos($pregunta, 'interfaces') !== false || 
            strpos($pregunta, 'web') !== false || 
            strpos($pregunta, 'diseño') !== false) {
            return 'programacion_web';
        }
        
        // Fallback seguro
        return 'programacion';
    }
}