<?php
// Datos de ejemplo. En un aula real saldrían de la base de datos.
return [
    'estudiante' => ['nombre' => 'Estudiante Demo', 'correo' => 'estudiante@ejemplo.com'],

    'avisos' => [
        ['titulo' => 'Bienvenida al periodo', 'texto' => 'Tus cursos ya están disponibles en el menú Mis cursos.'],
        ['titulo' => 'Notas publicadas', 'texto' => 'Revisa tus calificaciones parciales en el menú Notas.'],
    ],

    'cursos' => [
        'marketing' => [
            'nombre' => 'Introducción al Marketing', 'avance' => 60,
            'lecciones' => ['Qué es el marketing', 'Público objetivo', 'La propuesta de valor'],
            'video' => [
                'titulo'  => 'Psicología del dinero',
                'minutos' => 5,
                'archivo' => 'assets/media/clases/psicologia-dinero.mp4',
                'portada' => 'assets/media/clases/psicologia-dinero.jpg',
            ],
            'tarea' => 'Describe el público objetivo de un negocio', 'nota_tarea' => 8.5, 'nota_examen' => 9.0,
        ],
        'ofimatica' => [
            'nombre' => 'Ofimática básica', 'avance' => 35,
            'lecciones' => ['Documentos de texto', 'Hojas de cálculo', 'Presentaciones'],
            'tarea' => 'Crea una hoja de cálculo con un presupuesto', 'nota_tarea' => 7.0, 'nota_examen' => 8.0,
        ],
        'digitales' => [
            'nombre' => 'Herramientas digitales', 'avance' => 10,
            'lecciones' => ['Correo electrónico', 'Almacenamiento en la nube', 'Videollamadas'],
            'tarea' => 'Comparte un archivo desde la nube', 'nota_tarea' => 9.5, 'nota_examen' => 8.5,
        ],
    ],
];
