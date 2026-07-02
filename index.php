<?php
session_start();

$errores_login    = $_SESSION["errores_login"]    ?? [];
$errores_registro = $_SESSION["errores_registro"] ?? [];
$registro_exitoso = $_SESSION["registro_exitoso"] ?? "";
$correo_login     = $_SESSION["correo_login"]     ?? "";
$datos_registro   = $_SESSION["datos_registro"]   ?? [];

unset(
    $_SESSION["errores_login"],
    $_SESSION["errores_registro"],
    $_SESSION["registro_exitoso"],
    $_SESSION["correo_login"],
    $_SESSION["datos_registro"]
);

$modal_abrir = $_GET["modal"] ?? "";

$es_menor_de_edad = in_array("MENOR_DE_EDAD", $errores_registro);
$errores_registro = array_filter($errores_registro, fn($e) => $e !== "MENOR_DE_EDAD");

// Determina qué modal debe abrirse automáticamente al cargar la página
// (esto reemplaza la lógica que antes estaba mezclada dentro del <script>)
$modal_id_js = null;
if ($es_menor_de_edad) {
    $modal_id_js = "modalMenorEdad";
} elseif ($modal_abrir === "login" || !empty($errores_login) || !empty($registro_exitoso)) {
    $modal_id_js = "exampleModal";
} elseif ($modal_abrir === "registro" || !empty($errores_registro)) {
    $modal_id_js = "modalRegistro";
}

$lista_paises = [
    "Afghanistan","Albania","Algeria","Andorra","Angola","Argentina","Armenia","Australia","Austria","Azerbaijan",
    "Bahamas","Bahrain","Bangladesh","Belarus","Belgium","Belize","Benin","Bolivia","Bosnia and Herzegovina",
    "Botswana","Brazil","Brunei","Bulgaria","Burkina Faso","Burundi","Cambodia","Cameroon","Canada",
    "Cape Verde","Central African Republic","Chad","Chile","China","Colombia","Comoros","Congo","Costa Rica",
    "Croatia","Cuba","Cyprus","Czech Republic","Denmark","Djibouti","Dominican Republic","Ecuador","Egypt",
    "El Salvador","Equatorial Guinea","Eritrea","Estonia","Ethiopia","Fiji","Finland","France","Gabon","Gambia",
    "Georgia","Germany","Ghana","Greece","Guatemala","Guinea","Guinea-Bissau","Guyana","Haiti","Honduras",
    "Hungary","Iceland","India","Indonesia","Iran","Iraq","Ireland","Israel","Italy","Jamaica","Japan","Jordan",
    "Kazakhstan","Kenya","Kosovo","Kuwait","Kyrgyzstan","Laos","Latvia","Lebanon","Lesotho","Liberia","Libya",
    "Liechtenstein","Lithuania","Luxembourg","Madagascar","Malawi","Malaysia","Maldives","Mali","Malta",
    "Mauritania","Mauritius","Mexico","Moldova","Monaco","Mongolia","Montenegro","Morocco","Mozambique",
    "Myanmar","Namibia","Nepal","Netherlands","New Zealand","Nicaragua","Niger","Nigeria","North Korea",
    "North Macedonia","Norway","Oman","Pakistan","Palestine","Panama","Paraguay","Peru","Philippines","Poland",
    "Portugal","Qatar","Romania","Russia","Rwanda","Saudi Arabia","Senegal","Serbia","Sierra Leone","Singapore",
    "Slovakia","Slovenia","Somalia","South Africa","South Korea","South Sudan","Spain","Sri Lanka","Sudan",
    "Suriname","Sweden","Switzerland","Syria","Taiwan","Tajikistan","Tanzania","Thailand","Togo","Trinidad and Tobago",
    "Tunisia","Turkey","Turkmenistan","Uganda","Ukraine","United Arab Emirates","United Kingdom","United States",
    "Uruguay","Uzbekistan","Venezuela","Vietnam","Yemen","Zambia","Zimbabwe"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Élan Rosé</title>
    <link rel="icon" type="image/x-icon" href="img/logo.ico">
    <link rel="stylesheet" href="styleIndex.css?v=<?php echo time(); ?>"> <!-- Se agrega ?v= con time() para evitar que el navegador use el CSS cacheado y siempre cargue la versión más reciente -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Boldonse&family=DM+Serif+Display:ital@0;1&family=Poller+One&display=swap" rel="stylesheet">
</head>
<body>

    <!-- MODAL: MENOR DE EDAD -->
    <?php if ($es_menor_de_edad): ?>
    <div class="modal fade" id="modalMenorEdad" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center modal-menor-edad-content">
                <div class="modal-body">
                    <div class="modal-menor-edad-icono">🚫</div>
                    <h4 class="modal-menor-edad-titulo">
                        Acceso restringido
                    </h4>
                    <p class="modal-menor-edad-texto">
                        Lo sentimos, debes ser <strong>mayor de edad (18 años o más)</strong> para registrarte en Élan Rosé.
                    </p>
                    <button type="button" class="btn-primarys" data-bs-dismiss="modal">Entendido</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <header id="inicio">
        <nav>
            <div class="texlog">
                <div class="logo"></div>
                <div class="textlogo">Élan Rosé</div>
            </div>
            <div class="enlaces">
                <a href="#inicio"     class="boten">Inicio</a>
                <a href="#servicios"  class="boten">Servicios</a>
                <a href="#ofertas"    class="boten">Ofertas</a>
                <a href="#diseños"    class="boten">Diseños Populares</a>
            </div>

            <div class="botones">
                <?php if (isset($_SESSION["usuario_id"])): ?>
                    <a href="dashboard.php" class="btn-primary">🌸 Datos personales de <?php echo htmlspecialchars($_SESSION["nombre_usuario"]); ?></a>
                    <a href="logout.php" class="btn-outline-primary">Cerrar Sesión</a>
                <?php else: ?>
                    <button type="button" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Iniciar Sesión
                    </button>
                    <button type="button" class="btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalRegistro">
                        Regístrate
                    </button>
                <?php endif; ?>
            </div>
        </nav>
    </header>
    
    <!-- Botón modo oscuro / modo claro -->
    <div class="botones-tema">
        <button class="btn-tema" id="btn-modo-oscuro" onclick="alternarModo()" title="Modo oscuro / claro">
            <!-- Luna para modo oscuro -->
            <svg id="icono-luna" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79z"/>
            </svg>
        </button>
    </div>

    <section class="ventanas-emergentes">

        <!-- ====== MODAL LOGIN ====== -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Inicia Sesión</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <?php if (!empty($registro_exitoso)): ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo htmlspecialchars($registro_exitoso); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errores_login)): ?>
                            <div class="alert alert-danger" role="alert">
                                <strong>Por favor corrige lo siguiente:</strong>
                                <ul class="mb-0 mt-1">
                                    <?php foreach ($errores_login as $error_login): ?>
                                        <li><?php echo htmlspecialchars($error_login); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning alert-texto-pequeno" role="alert">
                                Los campos marcados con (*) son obligatorios.
                            </div>
                        <?php endif; ?>

                        <form action="validar_login.php" method="POST">
                            <div class="mb-3">
                                <label for="correo_login" class="form-label">Correo Electrónico : *</label>
                                <input type="email" class="form-control" id="correo_login" name="correo"
                                    value="<?php echo htmlspecialchars($correo_login); ?>" required>
                                <small><a href="#" class="recu-input" onclick="event.preventDefault(); document.getElementById('msg_recuperar').style.display='block';">¿Olvidaste tu correo electrónico?</a></small>
                            </div>
                            <div class="mb-3">
                                <label for="contrasena_login" class="form-label">Contraseña : *</label>
                                <div class="campo-pass-wrap">
                                    <input type="password" class="form-control" id="contrasena_login" name="contrasena" required>
                                    <button type="button" class="btn-ojo" onclick="togglePassword('contrasena_login', this)" aria-label="Mostrar/ocultar contraseña">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </button>
                                </div>
                                <small><a href="#" class="recu-input" onclick="event.preventDefault(); document.getElementById('msg_recuperar').style.display='block';">¿Olvidaste tu contraseña?</a></small>
                            </div>
                            <!-- Mensaje función no disponible -->
                            <div id="msg_recuperar" class="msg-recuperar">
                                <div class="alert alert-warning alert-recuperar">
                                    ⚠️ Esta función no está disponible aún. Contacta al administrador para recuperar tu cuenta.
                                </div>
                            </div>
                            <button type="submit" class="btn-primarys">Ingresar</button>
                            
                        </form>

                    </div>
                    <div class="modal-footer">
                        <div>
                            ¿Aún no formas parte de Élan Rosé?<br>
                            <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalRegistro" class="bot-mofo">
                                Crea tu cuenta
                            </a>
                            y descubre una experiencia llena de elegancia y exclusividad.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ====== MODAL REGISTRO ====== -->
        <div class="modal fade" id="modalRegistro" tabindex="-1" aria-labelledby="modalRegistroLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalRegistroLabel">Regístrate</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <?php if (!empty($errores_registro)): ?>
                            <div class="alert alert-danger" role="alert">
                                <strong>Por favor corrige lo siguiente:</strong>
                                <ul class="mb-0 mt-1">
                                    <?php foreach ($errores_registro as $error_registro): ?>
                                        <li><?php echo htmlspecialchars($error_registro); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger" role="alert">
                                Los campos marcados con (*) son obligatorios.
                            </div>
                        <?php endif; ?>

                        <form action="validar_register.php" method="POST" id="formulario_registro">

                            <!-- Nombre completo -->
                            <div class="mb-3">
                                <label for="nombre_completo" class="form-label">Nombre completo : *</label>
                                <input type="text" class="form-control" id="nombre_completo" name="nombre_completo"
                                    value="<?php echo htmlspecialchars($datos_registro["nombre_completo"] ?? ""); ?>"
                                    placeholder="Ej: María García López" required>
                            </div>

                            <!-- Nombre de usuario con verificación en tiempo real -->
                            <div class="mb-3">
                                <label for="nombre_usuario" class="form-label">¿Cómo quieres que te llamemos? : *</label>
                                <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario"
                                    value="<?php echo htmlspecialchars($datos_registro["nombre_usuario"] ?? ""); ?>"
                                    placeholder="Ej: Mary" autocomplete="off" required>
                                <!-- Aquí aparece el mensaje de disponibilidad en tiempo real -->
                                <small id="mensaje_usuario" class="texto-serif-italic"></small>
                            </div>

                            <!-- Correo -->
                            <div class="mb-3">
                                <label for="correo_registro" class="form-label">Correo Electrónico : *</label>
                                <input type="email" class="form-control" id="correo_registro" name="correo"
                                    value="<?php echo htmlspecialchars($datos_registro["correo"] ?? ""); ?>"
                                    placeholder="Ej: maria@correo.com" required>
                            </div>

                            <!-- Contraseña -->
                            <div class="mb-3">
                                <label for="contrasena_registro" class="form-label">Contraseña : *</label>
                                <div class="campo-pass-wrap">
                                    <input type="password" class="form-control" id="contrasena_registro" name="contrasena" required autocomplete="new-password" placeholder="Crea una contraseña">
                                    <button type="button" class="btn-ojo" onclick="togglePassword('contrasena_registro', this)" aria-label="Mostrar/ocultar contraseña">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </button>
                                </div>
                                <!-- Checklist de requisitos de contraseña -->
                                <div id="checklist_contrasena" class="checklist-contrasena">
                                    <small class="checklist-titulo">Requisitos de la contraseña:</small>
                                    <div id="req_longitud"  class="req-item">⬜ Mínimo 8 caracteres</div>
                                    <div id="req_mayuscula" class="req-item">⬜ Al menos una letra mayúscula</div>
                                    <div id="req_numero"    class="req-item">⬜ Al menos un número</div>
                                    <div id="req_especial"  class="req-item">⬜ Al menos un carácter especial (@, _, -, #, $, %, &, *, !)</div>
                                </div>
                            </div>

                            <!-- Confirmar contraseña -->
                            <div class="mb-3">
                                <label for="confirmar_contrasena" class="form-label">Confirmar contraseña : *</label>
                                <div class="campo-pass-wrap">
                                    <input type="password" class="form-control" id="confirmar_contrasena" name="confirmar_contrasena"
                                        placeholder="Escribe tu contraseña otra vez" required autocomplete="new-password">
                                    <button type="button" class="btn-ojo" onclick="togglePassword('confirmar_contrasena', this)" aria-label="Mostrar/ocultar contraseña">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </button>
                                </div>
                                <!-- Solo muestra si coinciden o no -->
                                <div id="req_coincide" class="req-item req-coincide">⬜ Las contraseñas coinciden</div>
                            </div>

                            <!-- Género -->
                            <div class="mb-3">
                                <label for="genero" class="form-label">Género : *</label>
                                <select class="form-control" id="genero" name="genero" required>
                                    <option value="" disabled <?php echo empty($datos_registro["genero"]) ? "selected" : ""; ?>>Selecciona una opción</option>
                                    <?php foreach (["Masculino", "Femenino", "Prefiero no decirlo"] as $opcion_genero): ?>
                                        <option value="<?php echo $opcion_genero; ?>"
                                            <?php echo (($datos_registro["genero"] ?? "") === $opcion_genero) ? "selected" : ""; ?>>
                                            <?php echo $opcion_genero; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Tipo de documento -->
                            <div class="mb-3">
                                <label for="tipo_documento" class="form-label">Tipo de documento : *</label>
                                <select class="form-control" id="tipo_documento" name="tipo_documento" required>
                                    <option value="" disabled <?php echo empty($datos_registro["tipo_documento"]) ? "selected" : ""; ?>>Selecciona una opción</option>
                                    <?php foreach (["Cédula de Ciudadanía", "Pasaporte", "Cédula Extranjera"] as $opcion_doc): ?>
                                        <option value="<?php echo $opcion_doc; ?>"
                                            <?php echo (($datos_registro["tipo_documento"] ?? "") === $opcion_doc) ? "selected" : ""; ?>>
                                            <?php echo $opcion_doc; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Número de documento -->
                            <div class="mb-3">
                                <label for="numero_documento" class="form-label">Número de documento : *</label>
                                <input type="text" class="form-control" id="numero_documento" name="numero_documento"
                                    value="<?php echo htmlspecialchars($datos_registro["numero_documento"] ?? ""); ?>"
                                    placeholder="Ej: 1234567890" required>
                            </div>

                            <!-- Teléfono -->
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono : *</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono"
                                    value="<?php echo htmlspecialchars($datos_registro["telefono"] ?? ""); ?>"
                                    placeholder="Ej: +57 310 000 0000" required>
                            </div>

                            <!-- Fecha de nacimiento con validación en tiempo real -->
                            <div class="mb-3">
                                <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento : *</label>
                                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                                    value="<?php echo htmlspecialchars($datos_registro["fecha_nacimiento"] ?? ""); ?>"
                                    max="<?php echo date("Y-m-d", strtotime("-18 years")); ?>"
                                    required>
                                <!-- Mensaje de error en tiempo real para edad -->
                                <small id="error_edad" class="msg-edad-error">
                                    ⚠️ Debes tener 18 años o más para registrarte en Élan Rosé.
                                </small>
                                <small id="ok_edad" class="msg-edad-ok">
                                    ✅ Edad válida.
                                </small>
                            </div>

                            <!-- País -->
                            <div class="mb-3">
                                <label for="pais" class="form-label">País : *</label>
                                <select class="form-control" id="pais" name="pais" required>
                                    <option value="" disabled <?php echo empty($datos_registro["pais"]) ? "selected" : ""; ?>>Selecciona tu país</option>
                                    <?php foreach ($lista_paises as $nombre_pais): ?>
                                        <option value="<?php echo $nombre_pais; ?>"
                                            <?php echo (($datos_registro["pais"] ?? "") === $nombre_pais) ? "selected" : ""; ?>>
                                            <?php echo $nombre_pais; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Ciudad -->
                            <div class="mb-3">
                                <label for="ciudad" class="form-label">Ciudad : *</label>
                                <input type="text" class="form-control" id="ciudad" name="ciudad"
                                    value="<?php echo htmlspecialchars($datos_registro["ciudad"] ?? ""); ?>"
                                    placeholder="Ej: Medellín" required>
                            </div>

                            <!-- Botones -->
                            <div class="botonLimRes">
                                <button type="submit" name="accion" value="limpiar" class="btn-primarys">
                                    Limpiar
                                </button>
                                <button type="submit" name="accion" value="enviar" class="btn-primarys" id="btn_registrarse">
                                    Registrarme
                                </button>
                            </div>

                        </form>

                    </div>
                    <div class="modal-footer">
                        <div>
                            ¿Ya formas parte de Élan Rosé?<br>
                            <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#exampleModal" class="bot-mofo">
                                Inicia sesión
                            </a>
                            y continúa disfrutando de una experiencia exclusiva.
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <section class="conte-caruu">
        <div class="contenido">
            <div class="tit">
                <h2>Donde las flores se convierten en emociones</h2>
            </div>
            <div class="text">
                Cada detalle cuenta una historia, cada flor guarda una emoción. Encuentra el regalo perfecto para sorprender, enamorar y crear recuerdos que duren para siempre.
            </div>
        </div>
        <div class="img-carru">
            <div class="des1"></div>
            <div class="carrusel">
                <div id="carouselExampleFade" class="carousel slide carousel-fade">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="img/car1.jpg" class="d-block w-100" alt="Flores Élan Rosé">
                            <div class="carousel-caption d-none d-md-block"><h5>Colección Exclusiva</h5><p>Un símbolo de amor eterno y sincero.</p></div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/car2.jpg" class="d-block w-100" alt="Flores Élan Rosé">
                            <div class="carousel-caption d-none d-md-block"><h5>Colección Exclusiva</h5><p>Expresa sentimientos que perduran para siempre.</p></div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/car3.jpg" class="d-block w-100" alt="Flores Élan Rosé">
                            <div class="carousel-caption d-none d-md-block"><h5>Colección Exclusiva</h5><p>Creado para convertir emociones en recuerdos.</p></div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/car4.jpg" class="d-block w-100" alt="Flores Élan Rosé">
                            <div class="carousel-caption d-none d-md-block"><h5>Colección Exclusiva</h5><p>Diseñado para celebrar momentos inolvidables.</p></div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/car5.jpg" class="d-block w-100" alt="Flores Élan Rosé">
                            <div class="carousel-caption d-none d-md-block"><h5>Colección Exclusiva</h5><p>Un detalle que transmite elegancia y ternura.</p></div>
                        </div>
                        <div class="carousel-item">
                            <img src="img/car6.jpg" class="d-block w-100" alt="Flores Élan Rosé">
                            <div class="carousel-caption d-none d-md-block"><h5>Colección Exclusiva</h5><p>Representa admiración, gratitud y cariño.</p></div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
            <div class="des2"></div>
        </div>
    </section>

    <div class="linea"></div>

    <section class="pag2" id="servicios">
        <h1 class="titulo">Servicios</h1>
        <div class="con-imgservi">
            <p class="textservi">ES un espacio donde la creatividad y la elegancia florecen en cada detalle. Diseñamos ramos artesanales únicos, elaborados con dedicación y materiales de alta calidad, para transformar momentos especiales en recuerdos inolvidables. Cada creación refleja amor, delicadeza y la belleza eterna de las flores.</p>
            <div class="imgservi">
                <div class="imgservi1"><div class="imgser1"></div><div class="imgser2"></div></div>
                <div class="imgservi2"><div class="imgser3"></div><div class="imgser4"></div></div>
            </div>
        </div>
    </section>

    <div class="linea"></div>

    <section class="pag3" id="ofertas">
        <div class="titulo">Ofertas</div>
        <div class="tarjetasofertas1">
            <div class="tarofe"><div class="imgofe1"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
            <div class="tarofe"><div class="imgofe2"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
            <div class="tarofe"><div class="imgofe3"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
        </div>
        <div class="tarjetasofertas2">
            <div class="tarofe"><div class="imgofe4"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
            <div class="tarofe"><div class="imgofe5"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
            <div class="tarofe"><div class="imgofe6"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
        </div>
    </section>

    <div class="linea"></div>

    <section class="pag4" id="diseños">
        <div class="titulo">Diseños Populares</div>
        <div class="tarjetasdipo1">
            <div class="tardipo"><div class="imgdipo1"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
            <div class="tardipo"><div class="imgdipo2"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
            <div class="tardipo"><div class="imgdipo3"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
        </div>
        <div class="tarjetasdipo2">
            <div class="tardipo"><div class="imgdipo4"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
            <div class="tardipo"><div class="imgdipo5"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
            <div class="tardipo"><div class="imgdipo6"></div><a href="#" class="btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Más información</a></div>
        </div>
    </section>

    <footer class="pie">
        <a href="https://www.facebook.com/share/1Cm8Q5s7So/" target="_blank"><img src="img/facebook.ico" alt="Facebook" width="80" height="80"></a>
        <a href="https://www.instagram.com/tass_ac13?igsh=aGp3b3g5YmlxN25q" target="_blank"><img src="img/instagram.ico" alt="Instagram" width="80" height="80"></a>
        <a href="mailto:ascenciofandinoluisatatiana10@gmail.com"><img src="img/logo-gmail.ico" alt="Gmail" width="80" height="80"></a>
        <a href="tel:+573115378387"><img src="img/log-telefono.ico" alt="Telefono" width="80" height="80"></a>
        <a href="https://www.google.com/search?q=ibague+tolima" target="_blank"><img src="img/logo-ubicacion.ico" alt="Ubicación" width="80" height="80"></a>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!-- Única variable que necesita venir de PHP: qué modal abrir al cargar. -->
    <!-- Toda la lógica real vive en script.js -->
    <script>
        window.MODAL_INICIAL = <?php echo $modal_id_js ? '"' . $modal_id_js . '"' : 'null'; ?>;
    </script>
    <script src="script.js"></script>

</body>
</html>
