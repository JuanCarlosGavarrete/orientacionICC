@extends('layouts.app')

@section('content')
<div class="glass-card animate__animated animate__fadeIn">
    <!-- Encabezado RESPONSIVE -->
    <div class="text-center mb-4 mb-md-5">
        <div class="d-flex justify-content-center">
            <span class="badge bg-warning text-dark p-2 p-md-3 fs-6 fs-md-4 fs-lg-3" 
                  style="white-space: normal; word-break: break-word; max-width: 100%;">
                🎓 ORIENTACIÓN VOCACIONAL ICC
            </span>
        </div>
        <p class="lead mt-3 fs-6 fs-md-5">Descubre tu afinidad con las diferentes áreas de la carrera</p>
        
        <!-- Badges de categorías responsive -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
            <span class="badge-categoria">Programación</span>
            <span class="badge-categoria">Redes</span>
            <span class="badge-categoria">Base de Datos</span>
            <span class="badge-categoria">Análisis de Datos</span>
            <span class="badge-categoria">Electrónica</span>
            <span class="badge-categoria">Programación Web</span>
        </div>
    </div>

    <!-- Mostrar errores de validación -->
    @if($errors->any())
        <div class="alert alert-danger alert-custom alert-dismissible fade show animate__animated animate__shakeX" role="alert">
            <strong>¡Error!</strong> Por favor corrige los siguientes errores:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Formulario principal -->
    <form action="{{ route('encuesta.store') }}" method="POST" id="encuestaForm">
        @csrf
        
        <!-- Datos del estudiante - RESPONSIVE -->
        <div class="row mb-5 g-3 g-md-4">
            <div class="col-12 mb-3">
                <h3 class="border-bottom pb-2 fs-4 fs-md-3">
                    <i class="bi bi-person-fill"></i> Datos del Estudiante
                </h3>
            </div>
            
            <div class="col-12 col-md-4">
                <label for="nombre" class="form-label fw-bold small">Nombre Completo</label>
                <div class="input-group input-group-sm input-group-md">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" 
                           class="form-control form-control-sm form-control-md @error('nombre') is-invalid @enderror" 
                           id="nombre"
                           name="nombre" 
                           placeholder="Nombre completo" 
                           value="{{ old('nombre') }}" 
                           required>
                </div>
                @error('nombre')
                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-12 col-md-4">
                <label for="numero_identidad" class="form-label fw-bold small">Número de Identidad</label>
                <div class="input-group input-group-sm input-group-md">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-card-text"></i>
                    </span>
                    <input type="text" 
                           class="form-control form-control-sm form-control-md @error('numero_identidad') is-invalid @enderror" 
                           id="numero_identidad"
                           name="numero_identidad" 
                           placeholder="0801-2000-12345" 
                           value="{{ old('numero_identidad') }}" 
                           required>
                </div>
                @error('numero_identidad')
                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-12 col-md-4">
                <label for="colegio" class="form-label fw-bold small">Colegio</label>
                <div class="input-group input-group-sm input-group-md">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-building"></i>
                    </span>
                    <input type="text" 
                           class="form-control form-control-sm form-control-md @error('colegio') is-invalid @enderror" 
                           id="colegio"
                           name="colegio" 
                           placeholder="Instituto San José" 
                           value="{{ old('colegio') }}" 
                           required>
                </div>
                @error('colegio')
                    <div class="invalid-feedback d-block small">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Preguntas - RESPONSIVE -->
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="border-bottom pb-2 fs-4 fs-md-3">
                    <i class="bi bi-question-circle-fill"></i> Cuestionario Vocacional
                </h3>
                <p class="text-muted small">Responde cada pregunta. No hay respuestas correctas o incorrectas.</p>
            </div>
        </div>

        @foreach($preguntas as $index => $pregunta)
        <div class="question-card animate__animated animate__fadeIn p-3 p-md-4" 
             style="animation-delay: {{ $index * 0.1 }}s"
             data-categoria="{{ $pregunta['categoria'] }}">
            
            <div class="row align-items-center">
                <div class="col-12 col-md-8">
                    <div class="d-flex flex-wrap align-items-center mb-2 mb-md-0 gap-2">
                        <span class="badge-categoria small">
                            @switch($pregunta['categoria'])
                                @case('programacion')
                                    👨‍💻 Programación
                                    @break
                                @case('redes')
                                    🌐 Redes
                                    @break
                                @case('base_datos')
                                    📊 Base de Datos
                                    @break
                                @case('analisis_datos')
                                    📈 Análisis de Datos
                                    @break
                                @case('electronica')
                                    ⚡ Electrónica
                                    @break
                                @case('programacion_web')
                                    🖥️ Programación Web
                                    @break
                                @default
                                    📌 {{ ucfirst(str_replace('_', ' ', $pregunta['categoria'])) }}
                            @endswitch
                        </span>
                        <span class="pregunta-numero small">Pregunta {{ $loop->iteration }}/12</span>
                    </div>
                    <p class="pregunta-texto mb-0 mt-2 mt-md-1 fs-6 fs-md-5">
                        <strong>{{ $pregunta['texto'] }}</strong>
                    </p>
                </div>
                
                <div class="col-12 col-md-4 mt-3 mt-md-0">
                    <div class="d-flex flex-wrap justify-content-start justify-content-md-end gap-2 gap-md-3">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input respuesta-radio" 
                                   type="radio" 
                                   name="respuestas[{{ $pregunta['texto'] }}]" 
                                   id="si_{{ $index }}" 
                                   value="si"
                                   {{ old('respuestas.'.$pregunta['texto']) == 'si' ? 'checked' : '' }}
                                   required>
                            <label class="form-check-label small" for="si_{{ $index }}">
                                <span class="respuesta-icon">👍</span> Sí
                            </label>
                        </div>
                        
                        <div class="form-check form-check-inline">
                            <input class="form-check-input respuesta-radio" 
                                   type="radio" 
                                   name="respuestas[{{ $pregunta['texto'] }}]" 
                                   id="no_{{ $index }}" 
                                   value="no"
                                   {{ old('respuestas.'.$pregunta['texto']) == 'no' ? 'checked' : '' }}>
                            <label class="form-check-label small" for="no_{{ $index }}">
                                <span class="respuesta-icon">👎</span> No
                            </label>
                        </div>
                        
                        <div class="form-check form-check-inline">
                            <input class="form-check-input respuesta-radio" 
                                   type="radio" 
                                   name="respuestas[{{ $pregunta['texto'] }}]" 
                                   id="talvez_{{ $index }}" 
                                   value="talvez"
                                   {{ old('respuestas.'.$pregunta['texto']) == 'talvez' ? 'checked' : '' }}>
                            <label class="form-check-label small" for="talvez_{{ $index }}">
                                <span class="respuesta-icon">🤔</span> Tal vez
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        <!-- BARRA DE PROGRESO RESPONSIVE -->
        <div class="progress-container mt-4 mt-md-5 mb-4 p-3 p-md-4">
            <div class="d-flex justify-content-between mb-2 small">
                <span><i class="bi bi-pie-chart-fill me-2"></i>Progreso</span>
                <span id="progreso-texto" class="fw-bold">0/{{ count($preguntas) }}</span>
            </div>
            <div class="progress" style="height: 12px; background: rgba(255,255,255,0.2);">
                <div id="barra-progreso" 
                     class="progress-bar progress-bar-striped progress-bar-animated" 
                     role="progressbar" 
                     style="width: 0%;" 
                     aria-valuenow="0" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                </div>
            </div>
            <div class="text-end mt-2">
                <small id="preguntas-restantes" class="text-light opacity-75 small"></small>
            </div>
        </div>

        <!-- BOTONES RESPONSIVE -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-3 mt-4 mt-md-5">
            <button type="button" class="btn btn-outline-light btn-sm btn-md py-2 py-md-3" id="limpiarTodo">
                <i class="bi bi-eraser-fill me-2"></i> Limpiar todo
            </button>
            
            <button type="submit" class="btn btn-glow btn-sm btn-md py-2 py-md-3" id="btnEnviar">
                <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true" id="spinner"></span>
                <span id="textoBoton">🚀 Ver Resultados</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // ============================================
    // VARIABLES
    // ============================================
    let totalPreguntas = {{ count($preguntas) }};
    
    // ============================================
    // FUNCIÓN: Actualizar progreso
    // ============================================
    function actualizarProgreso() {
    let preguntasRespondidas = new Set();

    $('.respuesta-radio:checked').each(function() {
        preguntasRespondidas.add($(this).attr('name'));
    });

    let respondidas = preguntasRespondidas.size;
    let porcentaje = (respondidas / totalPreguntas) * 100;
    let restantes = totalPreguntas - respondidas;

    $('#barra-progreso').css('width', porcentaje + '%');
    $('#barra-progreso').attr('aria-valuenow', porcentaje);
    $('#progreso-texto').text(respondidas + '/' + totalPreguntas);

    if (restantes > 0) {
        $('#preguntas-restantes').text('Te faltan ' + restantes + ' pregunta(s)');
    } else {
        $('#preguntas-restantes').text('¡Completaste!');
    }
}
    
    // ============================================
    // EVENTO: Cambio en respuestas
    // ============================================
    $('.respuesta-radio').on('change', function() {
        actualizarProgreso();
        
        // Animación en la tarjeta
        $(this).closest('.question-card').addClass('animate__pulse');
        setTimeout(() => {
            $(this).closest('.question-card').removeClass('animate__pulse');
        }, 300);
    });
    
    // ============================================
    // EVENTO: Botón Limpiar
    // ============================================
    $('#limpiarTodo').on('click', function() {
        if(confirm('¿Limpiar todas las respuestas?')) {
            $('.respuesta-radio').prop('checked', false);
            actualizarProgreso();
        }
    });
    
    // ============================================
    // EVENTO: Enviar formulario
    // ============================================
    $('#encuestaForm').on('submit', function(e) {
        let respondidas = $('.respuesta-radio:checked').length;
        
        if (respondidas < totalPreguntas) {
            e.preventDefault();
            alert('Responde todas las preguntas');
            return false;
        }
    });
    
    // ============================================
    // INICIALIZAR
    // ============================================
    actualizarProgreso();
});
</script>

<style>
/* Estilos responsive */
.badge-categoria {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.3px;
    white-space: nowrap;
}

@media (min-width: 768px) {
    .badge-categoria {
        padding: 5px 15px;
        font-size: 0.85rem;
        border-radius: 20px;
    }
}

.pregunta-numero {
    background: rgba(255,255,255,0.2);
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
}

@media (min-width: 768px) {
    .pregunta-numero {
        padding: 3px 10px;
        font-size: 0.8rem;
        border-radius: 15px;
    }
}

.pregunta-texto {
    font-size: 0.9rem;
    line-height: 1.4;
}

@media (min-width: 768px) {
    .pregunta-texto {
        font-size: 1.1rem;
    }
}

.respuesta-icon {
    font-size: 1rem;
    margin-right: 3px;
}

@media (min-width: 768px) {
    .respuesta-icon {
        font-size: 1.2rem;
        margin-right: 5px;
    }
}

.form-check-label {
    font-size: 0.8rem;
}

@media (min-width: 768px) {
    .form-check-label {
        font-size: 0.9rem;
    }
}

.progress-container {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 15px;
}

.btn-glow {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-outline-light {
    border: 2px solid rgba(255,255,255,0.5);
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
}

@media (min-width: 768px) {
    .btn-glow, .btn-outline-light {
        width: auto;
        padding: 12px 30px;
    }
}

.btn-glow:hover, .btn-outline-light:hover {
    transform: translateY(-2px);
}
</style>
@endpush