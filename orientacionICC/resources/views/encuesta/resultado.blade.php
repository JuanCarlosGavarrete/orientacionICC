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

    <!-- Tarjeta de información del estudiante (más compacta) -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <div class="info-card animate__animated animate__fadeInUp animate__delay-1s">
                <div class="row g-0">
                    <div class="col-md-6 border-end-md">
                        <div class="p-3 text-center">
                            <i class="bi bi-person-badge-fill fs-1 text-primary mb-2"></i>
                            <p class="small text-light mb-1">Número de Identidad</p>
                            <p class="fw-bold fs-5 mb-0">{{ $estudiante->numero_identidad }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 text-center">
                            <i class="bi bi-building fs-1 text-success mb-2"></i>
                            <p class="small text-light mb-1">Colegio de Procedencia</p>
                            <p class="fw-bold fs-5 mb-0">{{ $estudiante->colegio }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-light text-center py-2">
                    <i class="bi bi-calendar me-2"></i>
                    Fecha: {{ $estudiante->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>
    </div>

    <!-- GRÁFICA DE BARRAS MODERNA -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4 animate__animated animate__fadeInUp">
                <i class="bi bi-bar-chart-fill me-2"></i>
                Tus Áreas de Interés
            </h2>
            
            <div class="chart-container animate__animated animate__fadeInUp animate__delay-1s">
                @foreach($categorias as $categoria => $puntaje)
                @php
                    $porcentaje = ($puntaje / 2) * 100;
                    $color = '';
                    
                    switch($categoria) {
                        case 'programacion':
                            $color = '#667eea';
                            $icono = '👨‍💻';
                            $nombre = 'Programación';
                            break;
                        case 'redes':
                            $color = '#f093fb';
                            $icono = '🌐';
                            $nombre = 'Redes';
                            break;
                        case 'base_datos':
                            $color = '#f5576c';
                            $icono = '📊';
                            $nombre = 'Base de Datos';
                            break;
                        case 'analisis_datos':
                            $color = '#ffd200';
                            $icono = '📈';
                            $nombre = 'Análisis de Datos';
                            break;
                        case 'electronica':
                            $color = '#00b09b';
                            $icono = '⚡';
                            $nombre = 'Electrónica';
                            break;
                        case 'programacion_web':
                            $color = '#764ba2';
                            $icono = '🖥️';
                            $nombre = 'Programación Web';
                            break;
                        default:
                            $color = '#6c757d';
                            $icono = '📌';
                            $nombre = ucfirst(str_replace('_', ' ', $categoria));
                    }
                @endphp
                
                <div class="chart-item mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="chart-icon me-2">{{ $icono }}</span>
                            <span class="chart-label">{{ $nombre }}</span>
                        </div>
                        <span class="chart-value">{{ $puntaje }}/2 <small>({{ round($porcentaje) }}%)</small></span>
                    </div>
                    <div class="progress chart-progress">
                        <div class="progress-bar chart-bar" 
                             role="progressbar" 
                             style="width: 0%; background-color: {{ $color }};"
                             data-width="{{ $porcentaje }}%"
                             aria-valuenow="{{ $porcentaje }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        @for($i = 1; $i <= 2; $i++)
                            @if($i <= $puntaje)
                                <small class="text-success">✓ P{{ $i }}</small>
                            @else
                                <small class="text-secondary">○ P{{ $i }}</small>
                            @endif
                        @endfor
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recomendación Personalizada (estética mejorada) -->
    <div class="row mb-5">
        <div class="col-md-10 mx-auto">
            <div class="recomendacion-card animate__animated animate__fadeInUp animate__delay-2s">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">
                        <i class="bi bi-star-fill text-warning me-2"></i>
                        Recomendación Personalizada
                    </h3>
                    
                    @php
                        $categoriasPrincipales = array_keys($topCategorias);
                        $principal = $categoriasPrincipales[0] ?? '';
                        $segunda = $categoriasPrincipales[1] ?? '';
                        $tercera = $categoriasPrincipales[2] ?? '';
                        
                        $nombreCategoria = [
                            'programacion' => 'la Programación',
                            'redes' => 'las Redes',
                            'base_datos' => 'las Bases de Datos',
                            'analisis_datos' => 'el Análisis de Datos',
                            'electronica' => 'la Electrónica',
                            'programacion_web' => 'la Programación Web'
                        ];
                        
                        $iconoCategoria = [
                            'programacion' => '👨‍💻',
                            'redes' => '🌐',
                            'base_datos' => '📊',
                            'analisis_datos' => '📈',
                            'electronica' => '⚡',
                            'programacion_web' => '🖥️'
                        ];
                    @endphp
                    
                    <div class="text-center mb-4">
                        <span class="display-1">{{ $iconoCategoria[$principal] ?? '🎯' }}</span>
                    </div>
                    
                    <p class="fs-4 text-center mb-3">
                        Tu perfil se orienta fuertemente hacia 
                        <strong class="text-gradient">{{ $nombreCategoria[$principal] ?? 'esta área' }}</strong>
                    </p>
                    
                    @if(!empty($segunda))
                    <p class="fs-5 text-center text-light">
                        También tienes afinidad con 
                        <strong>{{ $iconoCategoria[$segunda] ?? '' }} {{ $nombreCategoria[$segunda] ?? $segunda }}</strong>
                        @if(!empty($tercera))
                            y <strong>{{ $iconoCategoria[$tercera] ?? '' }} {{ $nombreCategoria[$tercera] ?? $tercera }}</strong>
                        @endif
                    </p>
                    @endif
                    
                    <div class="text-center mt-4 p-3 bg-white bg-opacity-10 rounded">
                        <p class="mb-0">
                            <i class="bi bi-quote fs-1 text-warning"></i>
                        </p>
                        <p class="fst-italic fs-5">
                            @switch($principal)
                                @case('programacion')
                                    "Los programadores son los poetas del futuro. Tu lógica y creatividad te llevarán lejos."
                                    @break
                                @case('redes')
                                    "Las redes son el sistema nervioso del mundo digital. Serás el arquitecto de la comunicación global."
                                    @break
                                @case('base_datos')
                                    "Los datos son el nuevo petróleo. Tú sabes cómo organizarlos y darles valor."
                                    @break
                                @case('analisis_datos')
                                    "En un mundo de datos, tú encuentras las historias que otros no ven. Eres un detective digital."
                                    @break
                                @case('electronica')
                                    "De la teoría a la práctica, tú das vida a los circuitos. El hardware te necesita."
                                    @break
                                @case('programacion_web')
                                    "La web es tu lienzo y el código tu pincel. Crearás experiencias que miles disfrutarán."
                                    @break
                                @default
                                    "Tienes un perfil versátil. ¡Todas las áreas te esperan!"
                            @endswitch
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de acción con funcionalidad completa -->
    <div class="text-center mt-5 animate__animated animate__fadeInUp animate__delay-3s">
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('encuesta.index') }}" class="btn btn-glow btn-lg">
                <i class="bi bi-arrow-repeat me-2"></i>
                Realizar otra encuesta
            </a>
            
            <button onclick="window.print()" class="btn btn-outline-light btn-lg">
                <i class="bi bi-printer me-2"></i>
                Imprimir
            </button>
            
            <button onclick="compartirResultados()" class="btn btn-outline-light btn-lg" id="btnCompartir">
                <i class="bi bi-share me-2"></i>
                Compartir
            </button>
            
            <button onclick="descargarResultados()" class="btn btn-outline-light btn-lg">
                <i class="bi bi-download me-2"></i>
                Descargar
            </button>
        </div>
        
        <p class="mt-4 text-light opacity-75 small">
            <i class="bi bi-info-circle me-1"></i>
            Tus respuestas han sido guardadas exitosamente.
        </p>
    </div>
</div>

<!-- Modal para compartir -->
<div class="modal fade" id="compartirModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title">
                    <i class="bi bi-share-fill text-info me-2"></i>
                    Compartir resultados
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Cómo quieres compartir tus resultados?</p>
                
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary text-start" onclick="compartirWhatsApp()">
                        <i class="bi bi-whatsapp me-2"></i> WhatsApp
                    </button>
                    
                    <button class="btn btn-outline-info text-start" onclick="compartirFacebook()">
                        <i class="bi bi-facebook me-2"></i> Facebook
                    </button>
                    
                    <button class="btn btn-outline-success text-start" onclick="compartirTwitter()">
                        <i class="bi bi-twitter-x me-2"></i> Twitter/X
                    </button>
                    
                    <button class="btn btn-outline-light text-start" onclick="copiarAlPortapapeles()">
                        <i class="bi bi-clipboard me-2"></i> Copiar al portapapeles
                    </button>
                    
                    <button class="btn btn-outline-secondary text-start" onclick="compartirEmail()">
                        <i class="bi bi-envelope me-2"></i> Correo electrónico
                    </button>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de éxito al copiar -->
<div class="modal fade" id="copiadoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content bg-dark text-white">
            <div class="modal-body text-center py-4">
                <i class="bi bi-check-circle-fill text-success fs-1 mb-3"></i>
                <p class="mb-0">¡Copiado al portapapeles!</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ============================================
// ANIMACIÓN DE LAS BARRAS
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Animar las barras de progreso
    setTimeout(function() {
        let barras = document.querySelectorAll('.chart-bar');
        for (let i = 0; i < barras.length; i++) {
            let barra = barras[i];
            let width = barra.getAttribute('data-width');
            barra.style.width = width;
        }
    }, 500);
    
    // Efecto de contador en los valores
    let valores = document.querySelectorAll('.chart-value');
    for (let i = 0; i < valores.length; i++) {
        let valor = valores[i];
        let texto = valor.innerText;
        valor.style.opacity = '0';
        setTimeout(function() {
            valor.style.transition = 'opacity 1s';
            valor.style.opacity = '1';
        }, 1000);
    }
});

// ============================================
// FUNCIÓN PRINCIPAL PARA COMPARTIR
// ============================================
function compartirResultados() {
    let modal = new bootstrap.Modal(document.getElementById('compartirModal'));
    modal.show();
}

// ============================================
// GENERAR TEXTO DE RESULTADOS
// ============================================
function generarTextoResultados() {
    let texto = "🎓 *MIS RESULTADOS DE ORIENTACIÓN VOCACIONAL ICC* 🎓\n\n";
    texto += "👤 *Estudiante:* {{ $estudiante->nombre }}\n";
    texto += "🆔 *Identidad:* {{ $estudiante->numero_identidad }}\n";
    texto += "🏫 *Colegio:* {{ $estudiante->colegio }}\n";
    texto += "📅 *Fecha:* {{ $estudiante->created_at->format('d/m/Y') }}\n\n";
    texto += "📊 *RESULTADOS POR ÁREA:*\n";
    
    @foreach($categorias as $categoria => $puntaje)
        @switch($categoria)
            @case('programacion') texto += "👨‍💻 Programación: {{ $puntaje }}/2 ({{ round(($puntaje/2)*100) }}%)\n"; @break
            @case('redes') texto += "🌐 Redes: {{ $puntaje }}/2 ({{ round(($puntaje/2)*100) }}%)\n"; @break
            @case('base_datos') texto += "📊 Base de Datos: {{ $puntaje }}/2 ({{ round(($puntaje/2)*100) }}%)\n"; @break
            @case('analisis_datos') texto += "📈 Análisis de Datos: {{ $puntaje }}/2 ({{ round(($puntaje/2)*100) }}%)\n"; @break
            @case('electronica') texto += "⚡ Electrónica: {{ $puntaje }}/2 ({{ round(($puntaje/2)*100) }}%)\n"; @break
            @case('programacion_web') texto += "🖥️ Programación Web: {{ $puntaje }}/2 ({{ round(($puntaje/2)*100) }}%)\n"; @break
        @endswitch
    @endforeach
    
    texto += "\n✨ *ÁREAS DESTACADAS:*\n";
    @foreach($topCategorias as $categoria => $puntaje)
        @switch($categoria)
            @case('programacion') texto += "• 👨‍💻 Programación ({{ $puntaje }}/2)\n"; @break
            @case('redes') texto += "• 🌐 Redes ({{ $puntaje }}/2)\n"; @break
            @case('base_datos') texto += "• 📊 Base de Datos ({{ $puntaje }}/2)\n"; @break
            @case('analisis_datos') texto += "• 📈 Análisis de Datos ({{ $puntaje }}/2)\n"; @break
            @case('electronica') texto += "• ⚡ Electrónica ({{ $puntaje }}/2)\n"; @break
            @case('programacion_web') texto += "• 🖥️ Programación Web ({{ $puntaje }}/2)\n"; @break
        @endswitch
    @endforeach
    
    texto += "\n🔗 *Resultados completos:* " + window.location.href;
    
    return texto;
}

// ============================================
// FUNCIONES DE COMPARTIR POR REDES
// ============================================
function compartirWhatsApp() {
    let texto = generarTextoResultados();
    let url = "https://wa.me/?text=" + encodeURIComponent(texto);
    window.location.href = url; // más seguro
}

function compartirFacebook() {
    let url = encodeURIComponent(window.location.href);
    window.location.href = "https://www.facebook.com/sharer/sharer.php?u=" + url;
}

function compartirTwitter() {
    let texto = encodeURIComponent("Mira mis resultados de orientación vocacional");
    let url = encodeURIComponent(window.location.href);
    window.location.href = "https://twitter.com/intent/tweet?text=" + texto + "&url=" + url;
}

function compartirEmail() {
    let asunto = encodeURIComponent("Mis resultados de orientación vocacional ICC");
    let cuerpo = encodeURIComponent(generarTextoResultados());
    window.location.href = 'mailto:?subject=' + asunto + '&body=' + cuerpo;
    cerrarModalCompartir();
}

function copiarAlPortapapeles() {
    let texto = generarTextoResultados();

    if (navigator.clipboard) {
        navigator.clipboard.writeText(texto).then(() => {
            mostrarCopiado();
        });
    } else {
        // fallback
        let textarea = document.createElement("textarea");
        textarea.value = texto;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand("copy");
        document.body.removeChild(textarea);
        mostrarCopiado();
    }
}

function mostrarCopiado() {
    cerrarModalCompartir();

    let modal = new bootstrap.Modal(document.getElementById('copiadoModal'));
    modal.show();

    setTimeout(() => modal.hide(), 1500);
}

function cerrarModalCompartir() {
    let modal = bootstrap.Modal.getInstance(document.getElementById('compartirModal'));
    if (modal) {
        modal.hide();
    }
}

// ============================================
// DESCARGA DE RESULTADOS
// ============================================
function descargarResultados() {
    let texto = generarTextoResultados();
    let blob = new Blob([texto], { type: 'text/plain' });
    let url = window.URL.createObjectURL(blob);
    let a = document.createElement('a');
    
    a.href = url;
    a.download = 'resultados_icc_' + new Date().toISOString().slice(0,10) + '.txt';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

// ============================================
// CONFETTI
// ============================================
setTimeout(function() {
    if (typeof confetti !== 'undefined') {
        confetti({
            particleCount: 100,
            spread: 70,
            origin: { y: 0.6 }
        });
    }
}, 1000);
</script>

<style>
/* ============================================
   ESTILOS ESPECÍFICOS PARA RESULTADOS
   ============================================ */

/* Animación del confeti */
@keyframes confeti {
    0% { transform: translateY(-100px) rotate(0deg); opacity: 0; }
    50% { opacity: 1; }
    100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
}

/* Tarjeta de información compacta */
.info-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    border-color: rgba(255,255,255,0.3);
}

.border-end-md {
    border-right: 1px solid rgba(255,255,255,0.2);
}

.border-top-light {
    border-top: 1px solid rgba(255,255,255,0.2);
}

/* Estilos para la gráfica */
.chart-container {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 25px;
    padding: 30px;
    transition: all 0.3s ease;
}

.chart-container:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(255,255,255,0.2);
}

.chart-item {
    margin-bottom: 25px;
    padding: 10px;
    border-radius: 15px;
    transition: all 0.3s ease;
}

.chart-item:hover {
    background: rgba(255, 255, 255, 0.05);
    transform: translateX(10px);
}

.chart-icon {
    font-size: 1.5rem;
    filter: drop-shadow(0 2px 5px rgba(0,0,0,0.3));
}

.chart-label {
    font-size: 1.1rem;
    font-weight: 600;
    color: white;
}

.chart-value {
    font-size: 1.1rem;
    font-weight: 600;
    padding: 5px 15px;
    background: rgba(255,255,255,0.1);
    border-radius: 20px;
}

.chart-progress {
    height: 25px;
    background: rgba(255,255,255,0.1);
    border-radius: 15px;
    overflow: hidden;
    margin: 8px 0;
}

.chart-bar {
    border-radius: 15px;
    transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.chart-bar::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    animation: shine 2s infinite;
}

@keyframes shine {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Tarjeta de recomendación */
.recomendacion-card {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(118, 75, 162, 0.2) 100%);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 30px;
    overflow: hidden;
    transition: all 0.3s ease;
    position: relative;
}

.recomendacion-card::before {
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

.recomendacion-card:hover::before {
    opacity: 1;
}

.recomendacion-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.text-gradient {
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Botones de acción */
.btn-glow {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-glow::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.btn-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    color: white;
}

.btn-glow:hover::before {
    left: 100%;
}

.btn-outline-light {
    border: 2px solid rgba(255,255,255,0.5);
    color: white;
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline-light:hover {
    background: rgba(255,255,255,0.1);
    border-color: white;
    color: white;
    transform: translateY(-2px);
}

/* Modal personalizado */
.modal-content {
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 20px;
}

.modal-header {
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.modal-footer {
    border-top: 1px solid rgba(255,255,255,0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .display-3 {
        font-size: 2.5rem;
    }
    
    .border-end-md {
        border-right: none;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    
    .chart-container {
        padding: 15px;
    }
    
    .chart-label {
        font-size: 0.9rem;
    }
    
    .chart-value {
        font-size: 0.9rem;
        padding: 3px 10px;
    }
    
    .btn-glow, .btn-outline-light {
        padding: 10px 20px;
        font-size: 0.9rem;
    }
}
</style>

<!-- Agregar librería de confeti -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1"></script>
@endpush