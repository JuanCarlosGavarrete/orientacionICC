<!-- resources/views/encuesta/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="glass-card animate__animated animate__fadeIn">
    <!-- Encabezado -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold mb-3">
            <span class="badge bg-warning text-dark p-3">
                🎓 ORIENTACIÓN VOCACIONAL ICC
            </span>
        </h1>
        <p class="lead">Descubre tu afinidad con las diferentes áreas de la carrera</p>
        <div class="mt-3">
            <span class="badge-category">Programación</span>
            <span class="badge-category">Redes</span>
            <span class="badge-category">Base de Datos</span>
            <span class="badge-category">Análisis de Datos</span>
            <span class="badge-category">Electrónica</span>
            <span class="badge-category">Programación Web</span>
        </div>
    </div>

    <!-- Mostrar errores de validación -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert">
            <strong>¡Error!</strong> Por favor corrige los siguientes errores:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Formulario principal -->
    <form action="{{ route('encuesta.store') }}" method="POST" id="encuestaForm">
        @csrf
        
        <!-- Datos del estudiante -->
        <div class="row mb-5 g-4">
            <div class="col-md-12 mb-3">
                <h3 class="border-bottom pb-2">
                    <i class="bi bi-person-fill"></i> Datos del Estudiante
                </h3>
            </div>
            
            <div class="col-md-4">
                <label for="nombre" class="form-label fw-bold">Nombre Completo</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" 
                           class="form-control @error('nombre') is-invalid @enderror" 
                           id="nombre"
                           name="nombre" 
                           placeholder="Ej: Juan Carlos Gavarrete Núñez" 
                           value="{{ old('nombre') }}" 
                           required>
                </div>
                @error('nombre')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-4">
                <label for="numero_identidad" class="form-label fw-bold">Número de Identidad</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-card-text"></i>
                    </span>
                    <input type="text" 
                           class="form-control @error('numero_identidad') is-invalid @enderror" 
                           id="numero_identidad"
                           name="numero_identidad" 
                           placeholder="Ej: 0105-2005-00518" 
                           value="{{ old('numero_identidad') }}" 
                           required>
                </div>
                @error('numero_identidad')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-4">
                <label for="colegio" class="form-label fw-bold">Colegio de Procedencia</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="bi bi-building"></i>
                    </span>
                    <input type="text" 
                           class="form-control @error('colegio') is-invalid @enderror" 
                           id="colegio"
                           name="colegio" 
                           placeholder="Ej: Instituto San José" 
                           value="{{ old('colegio') }}" 
                           required>
                </div>
                @error('colegio')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Preguntas -->
        <div class="row mb-4">
            <div class="col-md-12">
                <h3 class="border-bottom pb-2">
                    <i class="bi bi-question-circle-fill"></i> Cuestionario Vocacional
                </h3>
                <p class="text-muted">Responde cada pregunta con honestidad. No hay respuestas correctas o incorrectas.</p>
            </div>
        </div>

        @foreach($preguntas as $index => $pregunta)
        <div class="question-card animate__animated animate__fadeIn" 
             style="animation-delay: {{ $index * 0.1 }}s"
             data-categoria="{{ $pregunta['categoria'] }}">
            
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center mb-2 mb-md-0">
                        <span class="badge-categoria me-2">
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
                        <span class="pregunta-numero">Pregunta {{ $loop->iteration }}</span>
                    </div>
                    <p class="pregunta-texto mb-0">
                        <strong>{{ $pregunta['texto'] }}</strong>
                    </p>
                </div>
                
                <div class="col-md-4">
                    <div class="d-flex justify-content-md-end gap-3 mt-3 mt-md-0">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" 
                                   type="radio" 
                                   name="respuestas[{{ $pregunta['texto'] }}]" 
                                   id="si_{{ $index }}" 
                                   value="si"
                                   {{ old('respuestas.'.$pregunta['texto']) == 'si' ? 'checked' : '' }}
                                   required>
                            <label class="form-check-label" for="si_{{ $index }}">
                                <span class="respuesta-icon">👍</span> Sí
                            </label>
                        </div>
                        
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" 
                                   type="radio" 
                                   name="respuestas[{{ $pregunta['texto'] }}]" 
                                   id="no_{{ $index }}" 
                                   value="no"
                                   {{ old('respuestas.'.$pregunta['texto']) == 'no' ? 'checked' : '' }}>
                            <label class="form-check-label" for="no_{{ $index }}">
                                <span class="respuesta-icon">👎</span> No
                            </label>
                        </div>
                        
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" 
                                   type="radio" 
                                   name="respuestas[{{ $pregunta['texto'] }}]" 
                                   id="talvez_{{ $index }}" 
                                   value="talvez"
                                   {{ old('respuestas.'.$pregunta['texto']) == 'talvez' ? 'checked' : '' }}>
                            <label class="form-check-label" for="talvez_{{ $index }}">
                                <span class="respuesta-icon">🤔</span> Tal vez
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        <!-- Barra de progreso -->
        <div class="progress-container mt-5 mb-4">
            <div class="d-flex justify-content-between mb-2">
                <span>Progreso de la encuesta</span>
                <span id="progreso-texto">0/{{ count($preguntas) }}</span>
            </div>
            <div class="progress" style="height: 10px;">
                <div id="barra-progreso" 
                     class="progress-bar" 
                     role="progressbar" 
                     style="width: 0%;" 
                     aria-valuenow="0" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                </div>
            </div>
        </div>

        <!-- Botones -->
        <div class="d-flex justify-content-between align-items-center mt-5">
            <button type="button" class="btn btn-outline-light" id="limpiarTodo">
                <i class="bi bi-eraser"></i> Limpiar todo
            </button>
            
            <button type="submit" class="btn btn-glow btn-lg" id="btnEnviar">
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="spinner"></span>
                <span id="textoBoton">🚀 Ver Resultados</span>
            </button>
        </div>
    </form>
</div>

<!-- Modal de confirmación -->
<div class="modal fade" id="confirmarModal" tabindex="-1" aria-labelledby="confirmarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="confirmarModalLabel">⚠️ Confirmar envío</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de enviar tus respuestas?</p>
                <p class="mb-0" id="resumenRespuestas"></p>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmarEnvio">Sí, enviar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de error -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-danger">❌ Error</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="errorMensaje">
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Variables
    let totalPreguntas = {{ count($preguntas) }};
    let respuestasCompletadas = new Array(totalPreguntas).fill(false);
    
    // Actualizar barra de progreso
    function actualizarProgreso() {
        let respondidas = $('input[type="radio"]:checked').length;
        let porcentaje = (respondidas / totalPreguntas) * 100;
        
        $('#barra-progreso').css('width', porcentaje + '%');
        $('#barra-progreso').attr('aria-valuenow', porcentaje);
        $('#progreso-texto').text(respondidas + '/' + totalPreguntas);
        
        if (respondidas === totalPreguntas) {
            $('#barra-progreso').addClass('bg-success');
            $('#btnEnviar').addClass('animate__animated animate__pulse animate__infinite');
        } else {
            $('#barra-progreso').removeClass('bg-success');
            $('#btnEnviar').removeClass('animate__animated animate__pulse animate__infinite');
        }
    }

    // Evento cuando se selecciona una respuesta
    $('input[type="radio"]').on('change', function() {
        actualizarProgreso();
        
        // Animación en la tarjeta
        $(this).closest('.question-card').addClass('animate__pulse');
        setTimeout(() => {
            $(this).closest('.question-card').removeClass('animate__pulse');
        }, 500);
    });

    // Botón limpiar todo
    $('#limpiarTodo').on('click', function() {
        if (confirm('¿Estás seguro de limpiar todas tus respuestas?')) {
            $('input[type="radio"]').prop('checked', false);
            actualizarProgreso();
            
            // Animación
            $('.question-card').addClass('animate__shakeX');
            setTimeout(() => {
                $('.question-card').removeClass('animate__shakeX');
            }, 500);
        }
    });

    // Validar antes de enviar
    $('#encuestaForm').on('submit', function(e) {
        e.preventDefault();
        
        let respondidas = $('input[type="radio"]:checked').length;
        
        if (respondidas < totalPreguntas) {
            let faltantes = totalPreguntas - respondidas;
            $('#errorMensaje').html(`
                <p class="mb-0">❌ Te faltan <strong>${faltantes}</strong> pregunta(s) por responder.</p>
                <p class="mb-0 mt-2">Por favor completa todas las preguntas antes de continuar.</p>
            `);
            
            // Resaltar preguntas sin responder
            $('.question-card').each(function() {
                if ($(this).find('input[type="radio"]:checked').length === 0) {
                    $(this).css('border', '2px solid #dc3545');
                    setTimeout(() => {
                        $(this).css('border', '');
                    }, 3000);
                }
            });
            
            let modal = new bootstrap.Modal(document.getElementById('errorModal'));
            modal.show();
            return false;
        }
        
        // Contar respuestas por categoría
        let categorias = {
            programacion: 0,
            redes: 0,
            base_datos: 0,
            analisis_datos: 0,
            electronica: 0,
            programacion_web: 0
        };
        
        $('.question-card').each(function() {
            let categoria = $(this).data('categoria');
            let respuesta = $(this).find('input[type="radio"]:checked').val();
            if (respuesta === 'si') {
                categorias[categoria]++;
            }
        });
        
        // Mostrar resumen
        let resumen = '<strong>Resumen de tus respuestas:</strong><br>';
        for (let [cat, valor] of Object.entries(categorias)) {
            if (valor > 0) {
                let nombreCat = {
                    'programacion': 'Programación',
                    'redes': 'Redes',
                    'base_datos': 'Base de Datos',
                    'analisis_datos': 'Análisis de Datos',
                    'electronica': 'Electrónica',
                    'programacion_web': 'Programación Web'
                }[cat];
                resumen += `• ${nombreCat}: ${valor} intereses<br>`;
            }
        }
        
        $('#resumenRespuestas').html(resumen);
        
        let modal = new bootstrap.Modal(document.getElementById('confirmarModal'));
        modal.show();
    });

    // Confirmar envío
    $('#confirmarEnvio').on('click', function() {
        let modal = bootstrap.Modal.getInstance(document.getElementById('confirmarModal'));
        modal.hide();
        
        // Mostrar spinner
        $('#spinner').removeClass('d-none');
        $('#textoBoton').text('Enviando...');
        $('#btnEnviar').prop('disabled', true);
        
        // Enviar el formulario
        document.getElementById('encuestaForm').submit();
    });

    // Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Inicializar progreso con valores antiguos si existen
    actualizarProgreso();

    // Efecto hover en tarjetas
    $('.question-card').hover(
        function() { $(this).css('transform', 'translateX(10px)'); },
        function() { $(this).css('transform', 'translateX(0)'); }
    );

    // Animación al hacer scroll
    $(window).on('scroll', function() {
        $('.question-card').each(function() {
            if ($(this).offset().top < $(window).scrollTop() + $(window).height() - 100) {
                $(this).addClass('animate__fadeIn');
            }
        });
    });
});

// Prevenir envío con Enter
$(document).on('keypress', 'input[type="text"]', function(e) {
    if (e.which === 13) {
        e.preventDefault();
        return false;
    }
});
</script>

<!-- Estilos adicionales específicos para esta vista -->
<style>
.badge-categoria {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.pregunta-numero {
    background: rgba(255,255,255,0.2);
    padding: 3px 10px;
    border-radius: 15px;
    font-size: 0.8rem;
}

.pregunta-texto {
    font-size: 1.1rem;
    margin-top: 8px;
}

.respuesta-icon {
    font-size: 1.2rem;
    margin-right: 5px;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.progress-container {
    background: rgba(255,255,255,0.1);
    padding: 15px;
    border-radius: 10px;
    backdrop-filter: blur(5px);
}

.btn-outline-light:hover {
    background: rgba(255,255,255,0.2);
    color: white;
}

.modal-content {
    border: 1px solid rgba(255,255,255,0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .question-card {
        padding: 15px;
    }
    
    .pregunta-texto {
        font-size: 1rem;
    }
    
    .badge-categoria {
        font-size: 0.75rem;
        padding: 3px 10px;
    }
}
</style>
@endsection