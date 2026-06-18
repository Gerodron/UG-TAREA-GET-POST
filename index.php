<?php
$seccion = isset($_GET['seccion']) ? trim($_GET['seccion']) : '';
$secciones_validas = ['Inicio', 'Unidades', 'Contacto'];
$seccion_activa = in_array($seccion, $secciones_validas) ? $seccion : '';

$contenido_seccion = [
    'Inicio' => [
        'titulo' => 'Página de Inicio',
        'descripcion' => 'Bienvenido al portal académico de la institución. Aquí encontrarás noticias, avisos importantes y el calendario de actividades escolares para el presente ciclo lectivo.',
        'color' => '#6366f1'
    ],
    'Unidades' => [
        'titulo' => 'Unidades de Aprendizaje',
        'descripcion' => 'Explora los módulos de estudio de este semestre. Encontrarás recursos educativos digitales, guías didácticas e indicaciones de tareas prácticas sobre desarrollo web y tecnologías PHP.',
        'color' => '#ec4899'
    ],
    'Contacto' => [
        'titulo' => 'Área de Contacto',
        'descripcion' => '¿Tienes alguna duda o requerimiento técnico? Utiliza el formulario de la derecha para enviar tu mensaje directamente a la coordinación académica de la institución.',
        'color' => '#14b8a6'
    ]
];

$nombre_post = '';
$correo_post = '';
$mostrar_post_info = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nombre']) && isset($_POST['correo'])) {
        $nombre_post = htmlspecialchars(trim($_POST['nombre']), ENT_QUOTES, 'UTF-8');
        $correo_post = htmlspecialchars(trim($_POST['correo']), ENT_QUOTES, 'UTF-8');
        $mostrar_post_info = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Académico PHP - GET y POST</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="container nav-wrapper">
            <a href="index.php" class="logo">
                <svg class="svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/>
                </svg>
                EduPortal PHP
            </a>
            <nav>
                <ul>
                    <li>
                        <a href="index.php?seccion=Inicio" class="<?php echo $seccion_activa === 'Inicio' ? 'active' : ''; ?>">Inicio</a>
                    </li>
                    <li>
                        <a href="index.php?seccion=Unidades" class="<?php echo $seccion_activa === 'Unidades' ? 'active' : ''; ?>">Unidades</a>
                    </li>
                    <li>
                        <a href="index.php?seccion=Contacto" class="<?php echo $seccion_activa === 'Contacto' ? 'active' : ''; ?>">Contacto</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        
        <div class="hero-banner">
            <h1>Demostración de Métodos GET y POST</h1>
            <p>Proyecto práctico en PHP para el envío y recepción de parámetros HTTP en el lado del servidor.</p>
        </div>

        <div class="grid-layout">
            
            <section class="glass-card">
                <div class="card-header">
                    <div class="card-icon" style="background: rgba(99, 102, 241, 0.15); color: #818cf8;">G</div>
                    <h2 class="card-title">Navegación mediante Método GET</h2>
                </div>

                <?php if ($seccion_activa): ?>
                    <div class="get-status-badge">
                        <svg class="svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span>GET activo: Parámetros en URL detectados</span>
                    </div>
                    
                    <div class="get-section-result" style="border-left-color: <?php echo $contenido_seccion[$seccion_activa]['color']; ?>;">
                        <h3>
                            <svg class="svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/>
                            </svg>
                            Sección Seleccionada: <?php echo htmlspecialchars($seccion_activa); ?>
                        </h3>
                        <p><?php echo $contenido_seccion[$seccion_activa]['descripcion']; ?></p>
                    </div>

                    <div class="url-box">
                        <span class="label">URL Query String:</span>
                        <span class="value">?seccion=<?php echo htmlspecialchars($seccion_activa); ?></span>
                    </div>

                <?php else: ?>
                    <div class="get-status-badge" style="background: rgba(234, 179, 8, 0.1); border-color: rgba(234, 179, 8, 0.2); color: #facc15;">
                        <svg class="svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                            <line x1="12" y1="9" x2="12" y2="13"/>
                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                        <span>Sin sección GET activa</span>
                    </div>
                    
                    <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom: 1rem;">
                        Actualmente no se ha seleccionado ninguna sección del menú de navegación.
                    </p>
                    <p style="color: var(--text-secondary); line-height: 1.6;">
                        Por favor, haz clic en alguno de los enlaces en la parte superior derecha de la página (<strong>Inicio</strong>, <strong>Unidades</strong> o <strong>Contacto</strong>) para disparar una petición <code>GET</code> al servidor.
                    </p>
                <?php endif; ?>
            </section>

            <section class="glass-card">
                <div class="card-header">
                    <div class="card-icon" style="background: rgba(168, 85, 247, 0.15); color: #c084fc;">P</div>
                    <h2 class="card-title">Formulario mediante Método POST</h2>
                </div>

                <form action="index.php?seccion=Contacto" method="POST">
                    <div class="form-group">
                        <label for="nombre">Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Escribe tu nombre" required value="<?php echo $nombre_post; ?>">
                    </div>

                    <div class="form-group">
                        <label for="correo">Correo Electrónico</label>
                        <input type="email" id="correo" name="correo" class="form-control" placeholder="nombre@correo.com" required value="<?php echo $correo_post; ?>">
                    </div>

                    <button type="submit" class="btn-submit">Enviar por POST</button>
                </form>

                <?php if ($mostrar_post_info): ?>
                    <div class="post-success-card">
                        <h4>
                            <svg class="svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            Datos Recibidos Correctamente (POST)
                        </h4>
                        
                        <div class="post-data-item">
                            <span class="post-data-label">Nombre del usuario:</span>
                            <span class="post-data-val"><?php echo $nombre_post; ?></span>
                        </div>
                        
                        <div class="post-data-item">
                            <span class="post-data-label">Correo electrónico:</span>
                            <span class="post-data-val"><?php echo $correo_post; ?></span>
                        </div>

                        <div class="post-data-item" style="border-bottom: none;">
                            <span class="post-data-label">Método HTTP utilizado:</span>
                            <span class="post-data-val" style="color: #c084fc; font-weight: bold;">POST</span>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Portal Académico - Desarrollo Web</p>
            <p style="font-size: 0.75rem; opacity: 0.7;">Implementación Académica de Métodos GET y POST con PHP</p>
        </div>
    </footer>

</body>
</html>
