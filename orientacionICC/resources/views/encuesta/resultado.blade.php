<!-- resources/views/encuesta/resultado.blade.php -->
@extends('layouts.app')

@section('content')
<div class="glass-card animate__animated animate__fadeIn">
    <!-- Encabezado con confeti animado -->
    <div class="text-center mb-5 position-relative">
        <div class="confeti position-absolute top-0 start-0 w-100 h-100" style="pointer-events: none;">
            <span style="position: absolute; top: 10%; left: 10%; animation: confeti 3s infinite;">🎉</span>
            <span style="position: absolute; top: 20%; right: 15%; animation: confeti 3.5s infinite;">✨</span>
            <span style="position: absolute; bottom: 30%; left: 20%; animation: confeti 4s infinite;">⭐</span>
            <span style="position: absolute; top: 40%; right: 25%; animation: confeti 3.2s infinite;">🎊</span>
        </div>
        
        <h1 class="display-3 fw-bold mb-3 animate__animated animate__bounceIn">
            🎉 ¡Felicidades!
        </h1>
        <p class="lead fs-2 mb-2 animate__animated animate__fadeInUp">{{ $estudiante->nombre }}</p>
        <p class="fs-5 text-light animate__animated animate__fadeInUp animate__delay-1s">
            Has completado tu orientación vocacional
        </p>
    </div>

    <!-- Tarjeta de información del estudiante -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <div class="card bg-transparent border-light animate__animated animate__fadeInUp animate__delay-1s">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-person-badge-fill me-2"></i>
                                <strong>Número de Identidad:</strong>
                            </p>
                            <p class="ps-4">{{ $estudiante->numero_identidad }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-building me-2"></i>
                                <strong>Colegio de Procedencia:</strong>
                            </p>
                            <p class="ps-4">{{ $estudiante->colegio }}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <p class="mb-2">
                                <i class="bi bi-calendar me-2"></i>
                                <strong>Fecha de evaluación:</strong>
                            </p>
                            <p class="ps-4">{{ $estudiante->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resultados principales -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4 animate__animated animate__fadeInUp">
                <i class="bi bi-graph-up-arrow me-2"></i>
                Tus Áreas de Mayor Interés
            </h2>
            
            <div class="row justify-content-center">
                @foreach($topCategorias as $categoria => $puntaje)
                <div class="col-md-4 mb-4 animate__animated animate__fadeInUp" 
                     style="animation-delay: {{ $loop->iteration * 0.3 }}s">
                    <div class="card h-100 bg-transparent border-0 resultado-card">
                        <div class="card-body text-center p-4">
                            @switch($categoria)
                                @case('programacion')
                                    <div class="icono-resultado mb-3">👨‍💻</div>
                                    <h3 class="h4 mb-3">Programación</h3>
                                    <div class="puntaje-circle mb-3">
                                        <span class="display-6">{{ $puntaje }}</span>
                                        <small>/2</small>
                                    </div>
                                    <p class="recomendacion">
                                        ¡Tienes una mente lógica y analítica! La programación es perfecta para crear soluciones innovadoras.
                                    </p>
                                    @break
                                    
                                @case('redes')
                                    <div class="icono-resultado mb-3">🌐</div>
                                    <h3 class="h4 mb-3">Redes</h3>
                                    <div class="puntaje-circle mb-3">
                                        <span class="display-6">{{ $puntaje }}</span>
                                        <small>/2</small>
                                    </div>
                                    <p class="recomendacion">
                                        Te apasiona cómo se conecta el mundo. Las redes son el camino para ser el arquitecto de internet.
                                    </p>
                                    @break
                                    
                                @case('base_datos')
                                    <div class="icono-resultado mb-3">📊</div>
                                    <h3 class="h4 mb-3">Base de Datos</h3>
                                    <div class="puntaje-circle mb-3">
                                        <span class="display-6">{{ $puntaje }}</span>
                                        <small>/2</small>
                                    </div>
                                    <p class="recomendacion">
                                        Tienes habilidades para organizar información. Las bases de datos son el corazón de las aplicaciones.
                                    </p>
                                    @break
                                    
                                @case('analisis_datos')
                                    <div class="icono-resultado mb-3">📈</div>
                                    <h3 class="h4 mb-3">Análisis de Datos</h3>
                                    <div class="puntaje-circle mb-3">
                                        <span class="display-6">{{ $puntaje }}</span>
                                        <small>/2</small>
                                    </div>
                                    <p class="recomendacion">
                                        Sabes encontrar patrones donde otros solo ven números. El análisis de datos es el futuro.
                                    </p>
                                    @break
                                    
                                @case('electronica')
                                    <div class="icono-resultado mb-3">⚡</div>
                                    <h3 class="h4 mb-3">Electrónica</h3>
                                    <div class="puntaje-circle mb-3">
                                        <span class="display-6">{{ $puntaje }}</span>
                                        <small>/2</small>
                                    </div>
                                    <p class="recomendacion">
                                        Te fascina cómo funcionan las cosas. La electrónica te permite dar vida a tus ideas.
                                    </p>
                                    @break
                                    
                                @case('programacion_web')
                                    <div class="icono-resultado mb-3">🖥️</div>
                                    <h3 class="h4 mb-3">Programación Web</h3>
                                    <div class="puntaje-circle mb-3">
                                        <span class="display-6">{{ $puntaje }}</span>
                                        <small>/2</small>
                                    </div>
                                    <p class="recomendacion">
                                        Tienes ojo para el diseño y la funcionalidad. La web es tu lienzo para crear experiencias increíbles.
                                    </p>
                                    @break
                                    
                                @default
                                    <div class="icono-resultado mb-3">🎯</div>
                                    <h3 class="h4 mb-3">{{ ucfirst(str_replace('_', ' ', $categoria)) }}</h3>
                                    <div class="puntaje-circle mb-3">
                                        <span class="display-6">{{ $puntaje }}</span>
                                        <small>/2</small>
                                    </div>
                                    <p class="recomendacion">
                                        ¡Excelente elección! Esta área tiene mucho potencial para ti.
                                    </p>
                            @endswitch
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Gráfico detallado de todas las áreas -->
    <div class="row mb-5">
        <div class="col-md-8 mx-auto">
            <div class="card bg-transparent border-light animate__animated animate__fadeInUp animate__delay-2s">
                <div class="card-body">
                    <h3 class="text-center mb-4">Análisis Detallado por Área</h3>
                    
                    @foreach($categorias as $categoria => $puntaje)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold">
                                @switch($categoria)
                                    @case('programacion') 👨‍💻 Programación @break
                                    @case('redes') 🌐 Redes @break
                                    @case('base_datos') 📊 Base de Datos @break
                                    @case('analisis_datos') 📈 Análisis de Datos @break
                                    @case('electronica') ⚡ Electrónica @break
                                    @case('programacion_web') 🖥️ Programación Web @break
                                    @default {{ ucfirst($categoria) }}
                                @endswitch
                            </span>
                            <span class="badge bg-primary">{{ $puntaje }}/2</span>
                        </div>
                        
                        <div class="progress" style="height: 25px;">
                            @php
                                $porcentaje = ($puntaje / 2) * 100;
                                $color = 'bg-success';
                                if($porcentaje <= 33) $color = 'bg-warning';
                                elseif($porcentaje <= 66) $color = 'bg-info';
                                else $color = 'bg-success';
                            @endphp
                            <div class="progress-bar {{ $color }} progress-bar-striped progress-bar-animated" 
                                 role="progressbar" 
                                 style="width: {{ $porcentaje }}%;"
                                 aria-valuenow="{{ $porcentaje }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                {{ number_format($porcentaje, 0) }}%
                            </div>
                        </div>
                        
                        <!-- Barra de íconos de respuestas -->
                        <div class="d-flex gap-2 mt-2">
                            @for($i = 1; $i <= 2; $i++)
                                @if($i <= $puntaje)
                                    <span class="badge bg-success" title="Respondió Sí">
                                        👍 Pregunta {{ $i }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary" title="No respondió afirmativamente">
                                        ⭕ Pregunta {{ $i }}
                                    </span>
                                @endif
                            @endfor
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recomendación final -->
    <div class="row mb-5">
        <div class="col-md-10 mx-auto">
            <div class="card bg-gradient text-white animate__animated animate__fadeInUp animate__delay-3s">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">
                        <i class="bi bi-star-fill me-2"></i>
                        Recomendación Personalizada
                    </h3>
                    
                    @php
                        $principal = array_key_first($topCategorias);
                        $segunda = array_key_next($topCategorias) ?? null;
                        $tercera = array_key_next($topCategorias, 2) ?? null;
                    @endphp
                    
                    <p class="fs-5 text-center">
                        Basado en tus respuestas, tienes una fuerte afinidad con 
                        <strong class="text-warning">
                            @switch($principal)
                                @case('programacion') la Programación @break
                                @case('redes') las Redes @break
                                @case('base_datos') las Bases de Datos @break
                                @case('analisis_datos') el Análisis de Datos @break
                                @case('electronica') la Electrónica @break
                                @case('programacion_web') la Programación Web @break
                                @default esta área
                            @endswitch
                        </strong>.
                    </p>
                    
                    @if($segunda || $tercera)
                    <p class="fs-5 text-center">
                        También muestras interés en 
                        @if($segunda)
                            <strong class="text-info">
                                @switch($segunda)
                                    @case('programacion') Programación @break
                                    @case('redes') Redes @break
                                    @case('base_datos') Base de Datos @break
                                    @case('analisis_datos') Análisis de Datos @break
                                    @case('electronica') Electrónica @break
                                    @case('programacion_web') Programación Web @break
                                @endswitch
                            </strong>
                        @endif
                        @if($tercera)
                            y <strong class="text-info">
                                @switch($tercera)
                                    @case('programacion') Programación @break
                                    @case('redes') Redes @break
                                    @case('base_datos') Base de Datos @break
                                    @case('analisis_datos') Análisis de Datos @break
                                    @case('electronica') Electrónica @break
                                    @case('programacion_web') Programación Web @break
                                @endswitch
                            </strong>
                        @endif.
                    </p>
                    @endif
                    
                    <div class="text-center mt-4">
                        <p class="mb-0">¡Todas estas áreas son parte fundamental de la carrera ICC!</p>
                        <p class="small opacity-75">Recuerda que esto es solo una orientación, lo más importante es tu dedicación y pasión.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="text-center mt-5 animate__animated animate__fadeInUp animate__delay-4s">
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('encuesta.index') }}" class="btn btn-glow btn-lg">
                <i class="bi bi-arrow-repeat me-2"></i>
 Realizar otra encuesta
            </a>
            
            <button onclick="window.print()" class="btn btn-outline-light btn-lg">
                <i class="bi bi-printer me-2"></i>
                Imprimir resultados
            </button>
            
            <button onclick="compartirResultados()" class="btn btn-outline-light btn-lg">
                <i class="bi bi-share me-2"></i>
                Compartir
            </button>
        </div>
        
        <p class="mt-4 text-light opacity-75 small">
            <i class="bi bi-info-circle me-1"></i>
            Tus respuestas han sido guardadas exitosamente. Puedes consultar tus resultados en cualquier momento.
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Animación de las barras de progreso
    $('.progress-bar').each(function() {
        let width = $(this).css('width');
        $(this).css('width', '0%');
        setTimeout(() => {
            $(this).css('width', width);
        }, 500);
    });

    // Efecto de contador en los puntajes
    $('.puntaje-circle .display-6').each(function() {
        let $this = $(this);
        let valorFinal = parseInt($this.text());
        $({ count: 0 }).animate({ count: valorFinal }, {
            duration: 1500,
            easing: 'swing',
            step: function() {
                $this.text(Math.floor(this.count));
            },
            complete: function() {
                $this.text(valorFinal);
            }
        });
    });

    // Animación de las tarjetas al hacer scroll
    $(window).on('scroll', function() {
        $('.resultado-card').each(function() {
            if ($(this).offset().top < $(window).scrollTop() + $(window).height() - 100) {
                $(this).addClass('animate__fadeInUp');
            }
        });
    });

    // Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Función para compartir resultados
function compartirResultados() {
    let texto = "🎓 Mis resultados de orientación vocacional ICC:\n\n";
    @foreach($topCategorias as $categoria => $puntaje)
        @switch($categoria)
            @case('programacion')
                texto += "👨‍💻 Programación: {{ $puntaje }}/2\n";
                @break
            @case('redes')
                texto += "🌐 Redes: {{ $puntaje }}/2\n";
                @break
            @case('base_datos')
                texto += "📊 Base de Datos: {{ $puntaje }}/2\n";
                @break
            @case('analisis_datos')
                texto += "📈 Análisis de Datos: {{ $puntaje }}/2\n";
                @break
            @case('electronica')
                texto += "⚡ Electrónica: {{ $puntaje }}/2\n";
                @break
            @case('programacion_web')
                texto += "🖥️ Programación Web: {{ $puntaje }}/2\n";
                @break
        @endswitch
    @endforeach
    
    if (navigator.share) {
        navigator.share({
            title: 'Mis resultados de orientación vocacional',
            text: texto,
            url: window.location.href,
        })
        .catch((error) => {
            copiarAlPortapapeles(texto);
        });
    } else {
        copiarAlPortapapeles(texto);
    }
}

// Función para copiar al portapapeles
function copiarAlPortapapeles(texto) {
    navigator.clipboard.writeText(texto).then(function() {
        alert('✅ Resultados copiados al portapapeles');
    }, function() {
        alert('❌ No se pudo copiar. Puedes seleccionar y copiar manualmente.');
    });
}

// Efecto de confeti mejorado
function lanzarConfeti() {
    // Puedes agregar una librería de confeti si quieres
    // Por ejemplo: canvas-confetti
    if (typeof confetti !== 'undefined') {
        confetti({
            particleCount: 100,
            spread: 70,
            origin: { y: 0.6 }
        });
    }
}

// Llamar al confeti después de cargar
setTimeout(lanzarConfeti, 1000);
</script>

<!-- Estilos adicionales específicos para resultados -->
<style>
@keyframes confeti {
    0% { transform: translateY(-100px) rotate(0deg); opacity: 0; }
    50% { opacity: 1; }
    100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
}

.resultado-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
}

.resultado-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.5s ease;
}

.resultado-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    border-color: rgba(255,255,255,0.5);
}

.resultado-card:hover::before {
    opacity: 1;
}

.icono-resultado {
    font-size: 4rem;
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

.puntaje-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(102, 126, 234, 0); }
    100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0); }
}

.puntaje-circle span {
    color: white;
    font-weight: bold;
}

.puntaje-circle small {
    color: rgba(255,255,255,0.8);
    font-size: 0.8rem;
    margin-top: 5px;
}

.recomendacion {
    font-size: 0.95rem;
    line-height: 1.6;
    color: rgba(255,255,255,0.9);
}

.bg-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Estilos para impresión */
@media print {
    body {
        background: white !important;
        color: black !important;
    }
    
    .glass-card {
        background: white !important;
        color: black !important;
        box-shadow: none !important;
    }
    
    .btn-glow, .btn-outline-light {
        display: none !important;
    }
    
    .confeti {
        display: none !important;
    }
    
    .resultado-card {
        background: #f8f9fa !important;
        color: black !important;
        border: 1px solid #dee2e6 !important;
    }
    
    .puntaje-circle {
        background: #6c757d !important;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .display-3 {
        font-size: 2.5rem;
    }
    
    .icono-resultado {
        font-size: 3rem;
    }
    
    .puntaje-circle {
        width: 60px;
        height: 60px;
    }
    
    .puntaje-circle .display-6 {
        font-size: 1.5rem;
    }
}
</style>

<!-- Agregar librería de confeti opcional -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1"></script>
@endsection