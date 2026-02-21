<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Datos | Docker PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Fondo negro con degradado sutil, igual que el index */
        body { 
            background: linear-gradient(135deg, #0a0a0a 0%, #222222 100%); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            min-height: 100vh;
            padding: 40px 0;
        }
        /* Contenedor blanco con sombra naranja */
        .report-card { 
            background: #ffffff; 
            border-radius: 15px; 
            border: 2px solid #000000; 
            box-shadow: 0 15px 40px rgba(255, 102, 0, 0.25); 
            overflow: hidden; 
        }
        /* Encabezado Naranja con línea negra */
        .header-accent { 
            background: linear-gradient(90deg, #ff6600 0%, #ff8c33 100%); 
            color: white; 
            padding: 25px; 
            border-bottom: 5px solid #000000;
        }
        /* Estilos de las etiquetas (Naranja) y los valores (Negro) */
        .label-style { color: #ff6600; font-size: 0.85rem; text-transform: uppercase; font-weight: bold; margin-bottom: 2px; }
        .label-style i { color: #000000; margin-right: 5px; }
        .value-style { color: #212529; font-size: 1.1rem; border-bottom: 1px solid #e0e0e0; margin-bottom: 15px; padding-bottom: 5px; font-weight: 500; }
        .color-preview { width: 40px; height: 20px; display: inline-block; border-radius: 4px; border: 1px solid #000; vertical-align: middle; margin-right: 8px;}
        
        /* Botón de regreso */
        .btn-custom { 
            background-color: #000000; 
            color: #ff6600; 
            border: 2px solid #000000;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .btn-custom:hover { 
            background-color: #ff6600; 
            color: #ffffff; 
            border-color: #ff6600;
            box-shadow: 0 5px 15px rgba(255,102,0,0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 report-card p-0">
                <div class="header-accent text-center">
                    <h2><i class="bi bi-hdd-rack-fill"></i> Reporte de Recepción</h2>
                    <p class="mb-0">Datos procesados exitosamente en el contenedor</p>
                </div>
                
                <div class="p-4 p-md-5">
                    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <p class="label-style"><i class="bi bi-person-badge"></i> Usuario</p>
                                <p class="value-style"><?php echo htmlspecialchars($_POST['nombre']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="label-style"><i class="bi bi-envelope-at"></i> Email</p>
                                <p class="value-style"><?php echo htmlspecialchars($_POST['email']); ?></p>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-4">
                                <p class="label-style"><i class="bi bi-calendar-check"></i> Nacimiento</p>
                                <p class="value-style"><?php echo $_POST['fecha'] ? $_POST['fecha'] : 'No especificada'; ?></p>
                            </div>
                            <div class="col-md-4">
                                <p class="label-style"><i class="bi bi-123"></i> Edad</p>
                                <p class="value-style"><?php echo $_POST['edad'] ? $_POST['edad'] . ' años' : 'No especificada'; ?></p>
                            </div>
                            <div class="col-md-4">
                                <p class="label-style"><i class="bi bi-palette"></i> Color</p>
                                <p class="value-style">
                                    <span class="color-preview" style="background:<?php echo $_POST['color']; ?>;"></span>
                                    <span class="text-uppercase" style="font-size: 0.9rem;"><?php echo $_POST['color']; ?></span>
                                </p>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <p class="label-style"><i class="bi bi-mortarboard"></i> Nivel Académico</p>
                                <p class="value-style"><?php echo $_POST['estudios']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="label-style"><i class="bi bi-gender-ambiguous"></i> Género</p>
                                <p class="value-style"><?php echo $_POST['genero']; ?></p>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <p class="label-style"><i class="bi bi-cpu"></i> Intereses Tecnológicos</p>
                                <div class="value-style fw-bold" style="color: #ff6600;">
                                    <?php 
                                        if(isset($_POST['intereses'])) {
                                            echo implode(" | ", $_POST['intereses']);
                                        } else {
                                            echo "<span class='text-muted'>Ninguno seleccionado</span>";
                                        }
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <p class="label-style"><i class="bi bi-graph-up"></i> Satisfacción (0-100)</p>
                                <div class="value-style">
                                    <div class="progress mt-2" style="height: 20px; border: 1px solid #000;">
                                        <div class="progress-bar" role="progressbar" style="background-color: #ff6600; width: <?php echo $_POST['rango']; ?>%;" aria-valuenow="<?php echo $_POST['rango']; ?>" aria-valuemin="0" aria-valuemax="100">
                                            <?php echo $_POST['rango']; ?>%
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <p class="label-style"><i class="bi bi-chat-square-text"></i> Comentarios</p>
                            <div class="p-3 bg-light border border-dark rounded" style="min-height: 80px;">
                                <?php echo $_POST['comentarios'] ? nl2br(htmlspecialchars($_POST['comentarios'])) : '<span class="text-muted fst-italic">Sin comentarios adicionales.</span>'; ?>
                            </div>
                        </div>

                    <?php else: ?>
                        <div class="alert alert-danger border-dark fw-bold text-center">
                            <i class="bi bi-exclamation-triangle-fill"></i> Error: No se recibieron datos del formulario.
                        </div>
                    <?php endif; ?>

                    <div class="text-center mt-5">
                        <a href="index.html" class="btn btn-custom px-5 py-2 rounded-pill">
                            <i class="bi bi-arrow-left-circle-fill me-2"></i> Capturar Nuevo Registro
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>