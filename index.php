<?php

include 'modelos/Productos.php';


$producto = new Productos();

$query_productos_ing = $producto->listar_ingenieria();

$response = '';
while ($reg = $query_productos_ing->fetch_object()) {

  $nombre = $reg->titulo;
  $id_product = $reg->idconceptoPago;

  $response .= '<div class="team-item">
            <img class="img-fluid w-100" src="img/cursos/imagen1.jpg" alt />
            <div class="bg-light text-center p-4">
              <h5 class="mb-3">' . $nombre . '</h5>
              <hr />
              <p class="mb-2">
                La estrategia corporativa, en cualquiera de sus formas, seria un
                mero enunciado documentarlo si es que no....
              </p>
              <hr />
              <div class="row align-items-left">
                <div class="col-lg-6 mb-5 mb-lg-0" style="text-align: left">
                  <i class="fa fa-calendar" style="font-size: 25px"></i> Inicio
                  01/01/2025
                  <hr />
                </div>
                <div class="col-lg-6 mb-5 mb-lg-2" style="text-align: left">
                  <i class="fa fa-folder" style="font-size: 25px"></i> 11
                  Sessiones
                  <hr />
                </div>
                <hr />
                <div class="col-lg-6 mb-5 mb-lg-2" style="text-align: left">
                  <i class="fa fa-desktop" style="font-size: 25px"></i> Online,
                  100% en vivo
                </div>
                <div class="col-lg-6 mb-5 mb-lg-2" style="text-align: left">
                  <i class="fa fa-star" style="font-size: 25px"></i>
                  Certificación
                </div>
              </div>
              <div class="row align-items-center">
                <div class="col-lg-12" style="color: red">
                  <hr />
                  <b>30% Descuento</b>
                  <hr />
                </div>
                <div class="col-lg-12" style="align-items: center">
                  <a
                    class="btn btn-primary py-2 px-4 d-none d-lg-block align-items-center" href="detail.php?token='.$id_product.'"
                  >
                    <i class="fa fa-check"></i> Inscribete Aquí
                </a>
                </div>
              </div>
            </div>
          </div>';


  /*
  switch($reg->estado){
      case 1: $color='#C0BC00'; break;   // registrado- al instante
      case 2: $color='#FF552D'; break;	 // registrado- pendiente
      case 3: $color='#009788'; break;	// adquierio producto
      case 4: $color='#D00000'; break;	// anulado
  }
  */
}

$productos_ing = $response;

//$query_productos_gp = fnc_productos_gp();

$query_productos_gp = $producto->listar_gestion_publica();

$response = '';
while ($reg = $query_productos_gp->fetch_object()) {

  $nombre = $reg->titulo;

  $response .= '<div class="team-item">
            <img class="img-fluid w-100" src="img/cursos/imagen1.jpg" alt />
            <div class="bg-light text-center p-4">
              <h5 class="mb-3">' . $nombre . '</h5>
              <hr />
              <p class="mb-2">
                La estrategia corporativa, en cualquiera de sus formas, seria un
                mero enunciado documentarlo si es que no....
              </p>
              <hr />
              <div class="row align-items-left">
                <div class="col-lg-6 mb-5 mb-lg-0" style="text-align: left">
                  <i class="fa fa-calendar" style="font-size: 25px"></i> Inicio
                  01/01/2025
                  <hr />
                </div>
                <div class="col-lg-6 mb-5 mb-lg-2" style="text-align: left">
                  <i class="fa fa-folder" style="font-size: 25px"></i> 11
                  Sessiones
                  <hr />
                </div>
                <hr />
                <div class="col-lg-6 mb-5 mb-lg-2" style="text-align: left">
                  <i class="fa fa-desktop" style="font-size: 25px"></i> Online,
                  100% en vivo
                </div>
                <div class="col-lg-6 mb-5 mb-lg-2" style="text-align: left">
                  <i class="fa fa-star" style="font-size: 25px"></i>
                  Certificación
                </div>
              </div>
              <div class="row align-items-center">
                <div class="col-lg-12" style="color: red">
                  <hr />
                  <b>30% Descuento</b>
                  <hr />
                </div>
                <div class="col-lg-12" style="align-items: center">
                  <a
                    class="btn btn-primary py-2 px-4 d-none d-lg-block align-items-center" href="detail.php?token='.$id_product.'"
                  >
                    <i class="fa fa-check"></i> Inscribete Aquí
                </a>
                </div>
              </div>
            </div>
          </div>';


  /*
  switch($reg->estado){
      case 1: $color='#C0BC00'; break;   // registrado- al instante
      case 2: $color='#FF552D'; break;	 // registrado- pendiente
      case 3: $color='#009788'; break;	// adquierio producto
      case 4: $color='#D00000'; break;	// anulado
  }
  */
}

$productos_gp = $response;


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>CIDPRO - Online CIDPRO Website Template</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta content="Free HTML Templates" name="keywords" />
  <meta content="Free HTML Templates" name="description" />

  <!-- Favicon -->
  <link href="img/favicon.ico" rel="icon" />

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.gstatic.com" />
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap"
    rel="stylesheet" />

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />

  <!-- Libraries Stylesheet -->
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

  <!-- Customized Bootstrap Stylesheet -->
  <link href="css/style.css" rel="stylesheet" />

  <link href="css/main.css" rel="stylesheet" />
</head>

<style>
  .promo-icon {
    position: relative;
    display: inline-block;
    padding: 20px 40px;
    background: linear-gradient(135deg, #ff4d4d, #ff7373);
    color: white;
    font-size: 1.5rem;
    font-weight: bold;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  }

  .promo-icon::before,
  .promo-icon::after {
    content: "";
    position: absolute;
    width: 20px;
    height: 20px;
    background: inherit;
    transform: rotate(45deg);
    z-index: -1;
  }

  .promo-icon::before {
    top: -10px;
    left: 10px;
  }

  .promo-icon::after {
    bottom: -10px;
    right: 10px;
  }

  .promo-icon span {
    font-size: 2rem;
  }

  /* Header inicial transparente */
  /* Header inicial transparente */
  .sticky-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 999;
    background-color: transparent;
    /* Transparente al inicio */
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    /* Transición suave */
    box-shadow: none;
    /* Sin sombra inicial */
  }

  /* Header cuando se hace scroll */
  .sticky-header.scrolled {
    background-color: #e6b230;
    /* Fondo amarillo al hacer scroll */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    /* Agregar sombra */
  }
</style>




<style>
  .clientes {
    text-align: center;
    padding: 40px;
    background-color: #f9f9f9;
  }

  .clientes h2 {
    font-size: 2em;
    margin-bottom: 10px;
  }

  .clientes p {
    font-size: 1.2em;
    color: #666;
    margin-bottom: 30px;
  }

  .slider {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    overflow-x: auto;
    scroll-behavior: smooth;
  }

  .cliente {
    transition: transform 0.3s ease;
    place-items: center;
  }

  .cliente:hover {
    transform: scale(1.1);
    /* Agranda un poco el logo al pasar el mouse */
  }

  .cliente img {
    max-height: 320px;
    max-width: 250px;
    text-align: center;
    align-items: center;
    filter: grayscale(100%);
    /* Escala de grises por defecto */
    transition: filter 0.3s ease, transform 0.3s ease;
    place-items: center;
  }

  .cliente img:hover {
    filter: grayscale(0%);
    /* Muestra el color original al hacer hover */
  }
</style>


<body>
  <!-- Topbar Start
    <div class="container-fluid bg-dark">
        <div class="row py-2 px-lg-5">
            <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center text-white">
                    <small><i class="fa fa-phone-alt mr-2"></i>+012 345 6789</small>
                    <small class="px-3">|</small>
                    <small><i class="fa fa-envelope mr-2"></i>info@example.com</small>
                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <a class="text-white px-2" href="">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a class="text-white px-2" href="">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a class="text-white px-2" href="">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a class="text-white px-2" href="">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a class="text-white pl-2" href="">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
    </div> -->
  <!-- Topbar End -->

  <!-- Navbar Start -->
  <div class="container-fluid p-0 sticky-header">
    <nav class="navbar navbar-expand-lg navbar-light py-3 py-lg-0 px-lg-5">
      <a href="index.php" class="navbar-brand ml-lg-3">
        <img src="logo.png" alt="Logo" style="width: 250px; height: auto" />
      </a>
      <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-between px-lg-3" id="navbarCollapse">
        <div class="navbar-nav mx-auto py-0">
          <a href="#div_inicio" class="nav-item nav-link active">Inicio</a>
          <a href="#div_nosotros" class="nav-item nav-link">Nosotros</a>
          <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Programas</a>
            <div class="dropdown-menu m-0">
              <a href="#div_programas_ingenieria" class="nav-item nav-link"><i class="fa fa-certificate"></i>
                Ingeniería</a>
              <hr>
              <a href="#div_programas_gestion_publica" class="nav-item nav-link" style="width: 250px;"><i
                  class="fa fa-folder-open"></i> Gestión Publica</a>
            </div>
          </div>
          <a href="#div_promociones" class="nav-item nav-link"><i class="fa fa-bell"></i> Promociones</a>
          <a href="#div_contactanos" class="nav-item nav-link">Contactanos</a>

        </div>
        <a href="#" class="btn btn-primary py-2 px-4 d-none d-lg-block"><i class="fa fa-user"></i> Aula Virtual</a>
      </div>
    </nav>
  </div>

  <!--<div class="promo-icon">
        <span>50%</span> DESCUENTO
      </div>-->
  <!-- Navbar End -->

  <!-- Header Start -->
  <div class="jumbotron jumbotron-fluid position-relative overlay-bottom" style="margin-bottom: 90px" id="div_inicio"
    name="div_inicio">
    <div class="container text-center my-5 py-5">
      <h1 class="text-white mt-4 mb-4">Aprende Desde Casa</h1>
      <h1 class="text-white display-1 mb-5">CIDPRO Certicaciones</h1>
      <div class="mx-auto mb-5" style="width: 100%; max-width: 600px">
        <div class="input-group">
          <div class="input-group-prepend">
            <button class="btn btn-outline-light bg-white text-body px-4 dropdown-toggle" type="button"
              data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Courses
            </button>
            <div class="dropdown-menu">
              <a class="dropdown-item" href="#">Courses 1</a>
              <a class="dropdown-item" href="#">Courses 2</a>
              <a class="dropdown-item" href="#">Courses 3</a>
            </div>
          </div>
          <input type="text" class="form-control border-light" style="padding: 30px 25px" placeholder="Keyword" />
          <div class="input-group-append">
            <button class="btn btn-secondary px-4 px-lg-5">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Header End -->

  <!-- About Start -->
  <div class="container-fluid py-5">
    <div class="container py-5">
      <div class="row">
        <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px">
          <div class="position-relative h-100">
            <img class="position-absolute w-100 h-100" src="img/88888.jpg" style="object-fit: cover" />
          </div>
        </div>
        <div class="col-lg-7">
          <div class="section-title position-relative mb-4">
            <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2" id="div_nosotros"
              name="div_nosotros">
              Acerca de Nosotros
            </h6>
            <h1 class="display-4">CIDPRO</h1>
          </div>
          <p>
            Tempor erat elitr at rebum at at clita aliquyam consetetur. Diam
            dolor diam ipsum et, tempor voluptua sit consetetur sit. Aliquyam
            diam amet diam et eos sadips
          </p>
          <h3>Misión</h3>
          <p>
            Tempor erat elitr at rebum at at clita aliquyam consetetur. Diam
            dolor diam ipsum et, tempor voluptua sit consetetur sit. Aliquyam
            diam amet diam et eos sadips
          </p>

          <h3>Visión</h3>
          <p>
            Tempor erat elitr at rebum at at clita aliquyam consetetur. Diam
            dolor diam ipsum et, tempor voluptua sit consetetur sit. Aliquyam
            diam amet diam et eos sadips
          </p>

          <div class="row pt-4 mx-0">
            <div class="col-3 px-0">
              <div class="bg-success text-center p-4">
                <h1 class="text-white" data-toggle="counter-up">123</h1>
                <h6 class="text-uppercase text-white">
                  Programas<span class="d-block">Certificacion</span>
                </h6>
              </div>
            </div>
            <div class="col-3 px-0">
              <div class="bg-primary text-center p-4">
                <h1 class="text-white" data-toggle="counter-up">1234</h1>
                <h6 class="text-uppercase text-white">
                  Clases<span class="d-block">En Linea</span>
                </h6>
              </div>
            </div>
            <div class="col-3 px-0">
              <div class="bg-secondary text-center p-4">
                <h1 class="text-white" data-toggle="counter-up">123</h1>
                <h6 class="text-uppercase text-white">
                  Instructores<span class="d-block">Expertos</span>
                </h6>
              </div>
            </div>
            <div class="col-3 px-0">
              <div class="bg-warning text-center p-4">
                <h1 class="text-white" data-toggle="counter-up">1234</h1>
                <h6 class="text-uppercase text-white">
                  Formación<span class="d-block">Estudiantes</span>
                </h6>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- About End -->

  <!-- Feature Start -->
  <!--<div class="container-fluid bg-image" style="margin: 90px 0">
      <div class="container">
        <div class="row">
          <div class="col-lg-7 my-5 pt-5 pb-lg-5">
            <div class="section-title position-relative mb-4">
              <h6
                class="d-inline-block position-relative text-secondary text-uppercase pb-2"
              >
                Why Choose Us?
              </h6>
              <h1 class="display-4">Why You Should Start Learning with Us?</h1>
            </div>
            <p class="mb-4 pb-2">
              Aliquyam accusam clita nonumy ipsum sit sea clita ipsum clita,
              ipsum dolores amet voluptua duo dolores et sit ipsum rebum,
              sadipscing et erat eirmod diam kasd labore clita est. Diam sanctus
              gubergren sit rebum clita amet.
            </p>
            <div class="d-flex mb-3">
              <div class="btn-icon bg-primary mr-4">
                <i class="fa fa-2x fa-graduation-cap text-white"></i>
              </div>
              <div class="mt-n1">
                <h4>Skilled Instructors</h4>
                <p>
                  Labore rebum duo est Sit dolore eos sit tempor eos stet, vero
                  vero clita magna kasd no nonumy et eos dolor magna ipsum.
                </p>
              </div>
            </div>
            <div class="d-flex mb-3">
              <div class="btn-icon bg-secondary mr-4">
                <i class="fa fa-2x fa-certificate text-white"></i>
              </div>
              <div class="mt-n1">
                <h4>International Certificate</h4>
                <p>
                  Labore rebum duo est Sit dolore eos sit tempor eos stet, vero
                  vero clita magna kasd no nonumy et eos dolor magna ipsum.
                </p>
              </div>
            </div>
            <div class="d-flex">
              <div class="btn-icon bg-warning mr-4">
                <i class="fa fa-2x fa-book-reader text-white"></i>
              </div>
              <div class="mt-n1">
                <h4>Online Classes</h4>
                <p class="m-0">
                  Labore rebum duo est Sit dolore eos sit tempor eos stet, vero
                  vero clita magna kasd no nonumy et eos dolor magna ipsum.
                </p>
              </div>
            </div>
          </div>
          <div class="col-lg-5" style="min-height: 500px">
            <div class="position-relative h-100">
              <img
                class="position-absolute w-100 h-100"
                src="img/feature.jpg"
                style="object-fit: cover"
              />
            </div>
          </div>
        </div>
      </div>
    </div>-->
  <!-- Feature Start -->

  <!-- Courses Start -->
  <div class="container-fluid bg-image py-5" style="margin: 90px 0">
    <div class="container py-5">
      <div class="row align-items-center">
        <div class="col-lg-5 mb-5 mb-lg-0">
          <div class="section-title position-relative mb-4">
            <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">
              Nuestro Equipo
            </h6>
            <h1 class="display-4">Los Mejores Especialistas a Cargo</h1>
          </div>
          <p class="m-0">
			Contamos con un equipo de especialistas altamente calificados en diversas áreas clave, los cuales contribuyen al éxito de nuestros proyectos y la excelencia en los cursos que ofrecemos
          
          </p>
        </div>
        <div class="col-lg-7">
          <div class="owl-carousel testimonial-carousel">
              <div class="bg-white p-5">
                <i class="fa fa-3x fa-certificate text-primary mb-4"></i>
                <p style="text-align: justify;">
                  Soy WALTER RAUL ARBOLEDA FAJARDO, Abogado con Maestría en Derecho Administrativo y especialización en Contrataciones del Estado, Derecho Administrativo y Arbitraje. Acreditado por el OSCE y con estudios adicionales en Contrataciones Públicas. Posee más de 8 años de experiencia en el manejo del Sistema SEACE del OSCE, procedimientos administrativos, gestión de proyectos y resolución de casos legales. Ha trabajado como Asesor Legal en el Ministerio de la Producción y el Ministerio de Salud, y actualmente se desempeña como Especialista en Ejecución Contractual en el Gobierno Regional del Callao.
                </p>
                <div class="d-flex flex-shrink-0 align-items-center mt-4">
                  <img class="img-fluid mr-4" src="img/testimonial-2.jpg" alt />
                  <div>
                    <h5>WALTER ARBOLEDA</h5>
                    <span>Abogado</span>
                  </div> 
                </div>
              </div>
              <div class="bg-white p-5">
                <i class="fa fa-3x fa-comments text-primary mb-4"></i>
                <p style="text-align: justify;">
					Soy JUAN CARLOS CORTEZ,
					Abogado colegiado. Especialista, consultor y asesor en materia de gestión pública, arbitraje, derecho
					administrativo y contrataciones públicas. Con experiencia docente y de capacitación en temas de
					especialidad.
					</p>
                <div class="d-flex flex-shrink-0 align-items-center mt-4">
                  <img class="img-fluid mr-4" src="img/testimonial-1.jpg" alt />
                  <div>
                    <h5>JUAN CORTEZ</h5>
                    <span>Abogado</span>
                  </div>
                </div>
              </div>
			  
			   <div class="bg-white p-5">
                <i class="fa fa-3x fa-comments text-primary mb-4"></i>
                <p style="text-align: justify;">
					Soy EDILBERTO CHAVEZ CHAVEZ,
						Magister en Gerencia de Tecnologías de la Información y la Comunicación,
						Ingeniero en Computación y de Sistemas, con Certificación Internacional
						Microsoft/Learning Certiport - Microsoft Office Specialist Master (MOSM)
						capacitador in house para diferentes empresas, con amplia experiencia en docencia
						universitaria y en el manejo de software para ingeniería civil, mecánica, tecnologías de
						la información, planificación de proyectos y simulación de sistemas. Preparado para
						planificar, integrar, modelar y administrar sistemas informáticos, desarrollar, mantener
						módulos y paquetes de software, constante comunicación y coordinación con grupos
						humanos. Perseverancia en la motivación para el desarrollo personal y profesional.
						Actitud proactiva, capacidad y experiencia para trabajar bajo presión.

					</p>
                <div class="d-flex flex-shrink-0 align-items-center mt-4">
                  <img class="img-fluid mr-4" src="img/testimonial-1.jpg" alt />
                  <div>
                    <h5>EDILBERTO CHAVEZ</h5>
                    <span>Ingeniero</span>
                  </div>
                </div>
              </div>
			  
			  	<div class="bg-white p-5">
                <i class="fa fa-3x fa-comments text-primary mb-4"></i>
                <p style="text-align: justify;">
					Soy JOSÉ LUIS SANTIVAÑEZ HUAMANLAZO,
						Magister en Gestión y Dirección de Empresas
						Constructoras e Inmobiliarias (MDI) e Ingeniero
						Civil colegiado, +13 años de experiencia en la
						gestión de proyectos, donde he destacado por mi
						liderazgo en la evaluación del producto-técnica-
						económica, supervisión de obras, control de flujo
						de caja y control riesgos. Mis competencias están
						basadas al liderazgo, una destacada capacidad
						analítica y una eficaz toma de decisiones con el
						objetivo de maximizar la rentabilidad de los
						proyectos designados.

					</p>
                <div class="d-flex flex-shrink-0 align-items-center mt-4">
                  <img class="img-fluid mr-4" src="img/testimonial-1.jpg" alt />
                  <div>
                    <h5>JOSÉ SANTIVAÑEZ</h5>
                    <span>Ingeniero</span>
                  </div>
                </div>
              </div>
			  
			  	<div class="bg-white p-5">
                <i class="fa fa-3x fa-comments text-primary mb-4"></i>
                <p style="text-align: justify;">
					Soy MERLY LEON,
					Docente de gestión del Ministerio de Defensa; profesional con grado
					académico de maestría en Ciencias de la Educación, con título profesional
					de la carrera de Educación - Especialidad de Lengua y Literatura, cuenta
					con una larga trayectoria y vasta experiencia en el dictado de asignaturas
					de comunicación, Lengua, y correctora de estilo, a cargo de asignaturas
					vinculadas a la redacción académica. Manejo de Estándares de
					Acreditación – SINEACE, organizadora de eventos académicos con
					suficiente capacidad de dirigir y trabajar en equipo. Profesora de las
					Escuelas de formación profesional de oficiales de las FF. AA. – Escuela Militar
					de Chorrillos “Coronel Francisco Bolognesi” y Escuela de Oficiales de la
					Fuerza Aérea del Perú. Docente capacitadora en temas de redacción de
					documentos administrativos públicos y privados para diversas universidades
					e instituciones públicas y privadas; iniciativa y habilidad de toma de
					decisiones en solucionar problemas. Cumplimiento, identificación y
					compromiso con la misión y la visión de la Institución, gran capacidad de
					comunicación e interrelación a todo nivel, así como, excelente trato,
					persona confiable, leal con sólidos valores, principios morales, eficiente y
					creativa.


					</p>
                <div class="d-flex flex-shrink-0 align-items-center mt-4">
                  <img class="img-fluid mr-4" src="img/testimonial-1.jpg" alt />
                  <div>
                    <h5>MERLY LEON</h5>
                    <span>Educación</span>
                  </div>
                </div>
              </div>
			  
		  
		  </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Courses End -->

  <!-- Team Start -->
  <div class="container-fluid py-5">
    <div class="container py-5" id="div_programas_ingenieria" name="div_programas_ingenieria">
      <div class="section-title text-center position-relative mb-5">
        <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">
          Programas de Ingenieria
        </h6>
        <h1 class="display-4"></h1>
      </div>
      <div class="owl-carousel team-carousel position-relative" style="padding: 0 30px" id="div_item_ingenieria"
        name="div_item_ingenieria">
        <?php echo $productos_ing; ?>
      </div>
    </div>

    <div class="row justify-content-center bg-image mx-0 mb-5" id="div_promociones" name="div_promociones">
      <div class="col-lg-6 py-5">
        <div class="bg-white p-5 my-5">
          <h1 class="text-center mb-4">
            Inscribite ahora y lleva tu profesion a un nuevo nivel.
          </h1>
          <p class="text-center">
            <i class="fa fa-calendar"> Inicio el 17 de diciembre del 2024</i>
          </p>
           <form  id="form_solicitud_curso"  class="form-container" method="post" >
              <div class="form-row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <input
                      type="text"
                      class="form-control bg-light border-0"
                      placeholder="Nombres y Apellidos"
					  id="nombres" name="nombres"
                      style="padding: 30px 20px" required
                    />
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group">
                    <input
                      type="email" id="email" name="email"
                      class="form-control bg-light border-0"
                      placeholder="Correo Electrónico"
                      style="padding: 30px 20px" required
                    />
                  </div>
                </div>
              </div>
              <div class="form-row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <select
                      class="custom-select bg-light border-0 px-3"
					  id="cursos" name="cursos"
                      style="height: 60px" required
                    >
                      <option selected >Selecciona el Curso</option>
                      <option value="courses 1">courses 1</option>
                      <option value="courses 2">courses 1</option>
                      <option value="courses 3">courses 1</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group">
                    <input
                      type="number"
					  id="telefono" name="telefono"
                      class="form-control bg-light border-0"
                      placeholder="Celular"
                      style="padding: 30px 20px" required
                    />  
                  </div>
                </div>
                <div class="col-sm-12">
                  <button
                    class="btn btn-primary btn-block"
                    type="submit"
                    style="height: 60px"
					id="btn_solicita_admision"
                  ><i class="fas fa-paper-plane"></i>
                    Solicita Admisión
                  </button>
                </div>
              </div>
            </form>
        </div>
      </div>
    </div>

    <div class="container py-5" id="div_programas_gestion_publica" name="div_programas_gestion_publica">
      <div class="section-title text-center position-relative mb-5">
        <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">
          Programas de Gestión Pública
        </h6>
        <h1 class="display-4"></h1>
      </div>
      <div class="owl-carousel team-carousel position-relative" style="padding: 0 30px" id="div_item_gestion_publica"
        name="div_item_gestion_publica">


        <?php echo $productos_gp; ?>
      </div>
    </div>
  </div>
  <!-- Team End -->

  <!-- Testimonial Start -->





  <div class="container-fluid px-0 py-5">
    <div class="row mx-0 justify-content-center pt-5">
      <div class="col-lg-6">
        <div class="section-title text-center position-relative mb-4">
          <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">
            Convenios / Acreditaciones
          </h6>
          <h1 class="display-4">Acreditaciones Establecidas</h1>
        </div>
      </div>
    </div>

    <div class="owl-carousel courses-carousel">
      <div class="courses-item cliente">
        <img class="img-fluid" src="img/certificaciones/img (1).jpg" alt />
      </div>
      <div class="courses-item cliente">
        <img class="img-fluid" src="img/certificaciones/img (2).jpg" alt />
      </div>
      <div class="courses-item cliente">
        <img class="img-fluid" src="img/certificaciones/img (3).jpg" alt />
      </div>
      <div class="courses-item cliente">
        <img class="img-fluid" src="img/certificaciones/img (4).jpg" alt />
      </div>
    </div>
  </div>
  <!-- Testimonial Start -->

  <!-- Contact Start -->

  <div class="container-fluid bg-image" style="margin: 90px 0" id="div_contactanos" name="div_contactanos">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 my-5 pt-5 pb-lg-5">
          <div class="section-title position-relative mb-4">
            <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">
              Contactanos
            </h6>
          </div>
          <div class="d-flex mb-3">
            <div class="btn-icon bg-primary mr-4">
              <i class="fa fa-2x fa-graduation-cap text-white"></i>
            </div>
            <div class="mt-n1">
              <h4>Incripciones y Matriculas</h4>
              <p>(+51) 987 725 642</p>
            </div>
          </div>
          <div class="d-flex mb-3">
            <div class="btn-icon bg-secondary mr-4">
              <i class="fa fa-2x fa-certificate text-white"></i>
            </div>
            <div class="mt-n1">
              <h4>Dirección Academica</h4>
              <p>(+51) 999 888 777 - (+51) 999 888 777</p>
            </div>
          </div>

          <div class="d-flex mb-3">
            <div class="btn-icon bg-warning mr-4">
              <i class="fa fa-2x fa-book-reader text-white"></i>
            </div>
            <div class="mt-n1">
              <h4>Correo Electrónico</h4>
              <p class="m-0">info@example.com</p>
            </div>
          </div>

          <div class="d-flex mb-3">
            <div class="btn-icon bg-secondary mr-4">
              <i class="fa fa-2x fa-certificate text-white"></i>
            </div>
            <div class="mt-n1">
              <h4>Ubicación</h4>
              <p>AV. CARLOS IZAGUIRRE 333 - LOS OLIVOS</p>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="position-relative h-100">
            <div class="d-flex flex-column justify-content-center px-5" style="height: 100%; width: 100%">
              <iframe
                src="https://www.google.com/maps?q=AV.%20CARLOS%20IZAGUIRRE%20333%20-%20LOS%20OLIVOS&hl=es&z=16&output=embed"
                width="" height="450" style="
                    border: 2px solid #d1d1d1;
                    border-radius: 15px;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                  " allowfullscreen loading="lazy"></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Contact End -->

  <!-- Footer Start -->
  <div class="container-fluid position-relative overlay-top bg-dark text-white-50 py-5" style="margin-top: 90px">
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-md-6 mb-5">
          <a href="index.php" class="navbar-brand">
            <h1 class="mt-n2 text-uppercase text-white">
              <i class="fa fa-book-reader mr-3"></i>CIDPRO
            </h1>
          </a>
          <p class="m-0">
            Accusam nonumy clita sed rebum kasd eirmod elitr. Ipsum ea lorem
            at et diam est, tempor rebum ipsum sit ea tempor stet et
            consetetur dolores. Justo stet diam ipsum lorem vero clita diam
          </p>
        </div>
        <div class="col-md-6 mb-5">
          <h3 class="text-white mb-4">Promociones</h3>
          <div class="w-100">
			<form id="form_solicitud_promociones" >
              <div class="input-group">
                <input
                  type="text"
                  class="form-control border-light"
                  style="padding: 30px"
                  placeholder="Email"
				  id="correo_p" name="correo_p"  required
                />
                <div class="input-group-append">
                  <button type="submit" class="btn btn-primary px-4" id="btn_solicitud_promociones">
				  <i class="fas fa-paper-plane"></i>
				  Enviar</button>
                </div>
              </div>
			  
			  </form>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 mb-5">
          <h3 class="text-white mb-4">Contactanos</h3>
          <p>
            <i class="fa fa-map-marker-alt mr-2"></i>AV. CARLOS IZAGUIRRE 333 - LOS OLIVOS
          </p>
          <p><i class="fa fa-phone-alt mr-2"></i>+51 987 725 642</p>
          <p><i class="fa fa-envelope mr-2"></i>info@example.com</p>
          <div class="d-flex justify-content-start mt-4">
            <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-twitter"></i></a>
            <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-facebook-f"></i></a>
            <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-linkedin-in"></i></a>
            <a class="text-white" href="#"><i class="fab fa-2x fa-instagram"></i></a>
          </div>
        </div>
        <div class="col-md-4 mb-5">
          <h3 class="text-white mb-4">Nuestros Cursos</h3>
          <div class="d-flex flex-column justify-content-start">
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Web Design</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Apps Design</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Marketing</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Research</a>
            <a class="text-white-50" href="#"><i class="fa fa-angle-right mr-2"></i>SEO</a>
          </div>
        </div>
        <div class="col-md-4 mb-5">
          <h3 class="text-white mb-4">Brochure y Otros Enlaces</h3>
          <div class="d-flex flex-column justify-content-start">
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Privacy Policy</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Terms & Condition</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Regular FAQs</a>
            <a class="text-white-50 mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Help & Support</a>
            <a class="text-white-50" href="#"><i class="fa fa-angle-right mr-2"></i>Contact</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="container-fluid bg-dark text-white-50 border-top py-4"
    style="border-color: rgba(256, 256, 256, 0.1) !important">
    <div class="container">
      <div class="row">
        <div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
          <p class="m-0">
            Copyright &copy;
            <a class="text-white" href="#">ConsultChameleon</a>. Todos los
            derechos reservados.
          </p>
        </div>
        <div class="col-md-6 text-center text-md-right">
          <p class="m-0">
            Diseñado By
            <a class="text-white" href="https://consultchameleon.com">ConsultChameleon</a>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Contenedor de los iconos flotantes -->
  <div class="social-icons">
    <a href="https://www.facebook.com" target="_blank" class="facebook" title="Facebook"><i
        class="fab fa-facebook-f"></i></a>
    <a href="https://www.twitter.com" target="_blank" class="twitter" title="Twitter"><i class="fab fa-twitter"></i></a>
    <a href="https://www.instagram.com" target="_blank" class="instagram" title="Instagram"><i
        class="fab fa-instagram"></i></a>
    <a href="https://www.linkedin.com" target="_blank" class="linkedin" title="LinkedIn"><i
        class="fab fa-linkedin-in"></i></a>
  </div>

  <a href="https://wa.me/51987725642" target="_blank" class="whatsapp-icon">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" />
  </a>

  <!-- Botón para abrir el formulario flotante 
        <button class="open-form" onclick="openForm()">Abrir Formulario</button>
-->
  <!-- El formulario flotante -->
  <div class="form-popup" id="myForm">
    <button class="close-btn" onclick="closeForm()">×</button>
	<form class="form-container" id="form_solicitud" method="post" 
		> 
        <h2 id="titulo_informacion">Solicita más información</h2>

        <label for="name">Nombres</label>
        <input type="text" id="name" name="name" required />

        <label for="apellidos">Apellidos:</label>
        <input type="text" id="apellidos" name="apellidos" required />

        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" name="email" required />

        <label for="interes">Me interesa:</label>
        <select id="interes" name="interes">
          <option>...</option>
          <option>Ingeniería</option>
          <option>Gestión Pública</option>
        </select>

        <label for="telefono">Telefono:</label>
        <input type="text" id="telefono" name="telefono" required />

        <label for="message">Mensaje:</label>
        <textarea id="message" name="message" required></textarea>

        <button type="submit" id="btn_guardar_solicitud" class="btn btn-success">
			<i class="fas fa-paper-plane"></i> Enviar </button>
      </form>
  </div>

  <script>
    function openForm() {
      document.getElementById("myForm").style.display = "block";
    }

    // Función para cerrar el formulario flotante
    function closeForm() {
      document.getElementById("myForm").style.display = "none";
    }

    document.addEventListener("DOMContentLoaded", function () {
      const header = document.querySelector(".sticky-header");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 50) {
          // Ajusta el valor si es necesario
          header.classList.add("scrolled");
        } else {
          header.classList.remove("scrolled");
        }
      });
    });
  </script>

  <!-- Footer End -->

  <!-- Back to Top -->
  <a href="#" class="btn btn-lg btn-primary rounded-0 btn-lg-square back-to-top"><i
      class="fa fa-angle-double-up"></i></a>

  <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/waypoints/waypoints.min.js"></script>
  <script src="lib/counterup/counterup.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>

  <!-- Template Javascript -->
  <script src="js/main.js"></script>
  <script>
    $(document).ready(function () {
      $('a[href^="#"]').on("click", function (e) {
        e.preventDefault(); // Evita el comportamiento predeterminado del enlace

        var target = $(this.getAttribute("href")); // Obtiene el destino del enlace
        if (target.length) {
          var offset = target.offset().top - 200; // Ajusta el desplazamiento (-100 píxeles arriba)
          $("html, body").animate(
            {
              scrollTop: offset,
            },
            1000 // Duración en milisegundos (1 segundo)
          );
        }
      });
    			$("#form_solicitud").on("submit",function(e)
			{
					solicitudes(e);	
			});
			
		$("#form_solicitud_curso").on("submit",function(e)
			{
					solicitudes_cursos(e);	
			});
		
		$("#form_solicitud_promociones").on("submit",function(e)
			{
					solicitudes_promociones(e);	
			});
	
	});
	
	
		  	  function solicitudes_promociones(event){
	  
	  
	        event.preventDefault(); // Evita que el formulario se envíe de la manera tradicional

			var formData = new FormData($("#form_solicitud_promociones")[0]);
	
				$.ajax({
				url:'../cidproV5/ajax/solicitudes_promocion.php?op=guardar',
				type: "POST",
				data : 	formData,	
				contentType: false, 
				processData: false,				
				success: function(data)
				{            
					console.log(data);
					var datos_ = JSON.parse(data);
				if(datos_[0].estado == true){
					
				 var titulo  = document.getElementById('btn_solicitud_promociones');
				 titulo.textContent = datos_[0].titulo;
				titulo.style.color = 'white';
				titulo.classList.remove('btn-primary');
				titulo.classList.add('btn-success');

				
							}else{
				var titulo  = document.getElementById('btn_solicitud_promociones');
				 titulo.textContent = datos_[0].titulo;
				titulo.style.color = 'white';
				titulo.classList.remove('btn-primary');
				titulo.classList.add('btn-danger');
			 				}
				},
				error: function(xhr, status, error) {
				console.log(error);
				var titulo  = document.getElementById('btn_solicitud_promociones');
				titulo.textContent = " "+error ;
				titulo.style.color = 'white';
				titulo.classList.remove('btn-primary');
				titulo.classList.add('btn-danger');
				
				}
				});
				setTimeout(function() {
				// Cambiar el texto del elemento después de 5 segundos
				var titulo  = document.getElementById('btn_solicitud_promociones');
				 titulo.textContent = " "+"Enviar";
				titulo.style.color = 'white';
				titulo.classList.remove('btn-success');
				titulo.classList.remove('btn-danger');
				titulo.classList.add('btn-primary');
				// Crear el elemento del ícono (utilizando FontAwesome en este ejemplo)
				const icono = document.createElement('i');
				icono.classList.add('fas', 'fa-paper-plane'); // Asegúrate de tener FontAwesome cargado

				// Añadir el ícono al botón
				titulo.prepend(icono);  // Esto agrega el ícono antes del texto

					}, 5000);  // 5000 ms = 5 segundos

	  }
	  
	  
	  
	  
	  function solicitudes_cursos(event){
	  
	  
	        event.preventDefault(); // Evita que el formulario se envíe de la manera tradicional

			var formData = new FormData($("#form_solicitud_curso")[0]);
	
				$.ajax({
				url:'../cidproV5/ajax/solicitudes_cursos.php?op=guardar',
				type: "POST",
				data : 	formData,	
				contentType: false, 
				processData: false,				
				success: function(data)
				{            
					console.log(data);
					var datos_ = JSON.parse(data);
				if(datos_[0].estado == true){
					
				 var titulo  = document.getElementById('btn_solicita_admision');
				 titulo.textContent = datos_[0].titulo;
				titulo.style.color = 'white';
				
							}else{
				var titulo  = document.getElementById('btn_solicita_admision');
				 titulo.textContent = datos_[0].titulo;
				titulo.style.color = 'white';
				titulo.style.backgroundColor = 'red';
			 				}
				},
				error: function(xhr, status, error) {
				console.log(error);
				var titulo  = document.getElementById('btn_solicita_admision');
				titulo.textContent = " "+error ;
				titulo.style.color = 'white';
				titulo.style.backgroundColor = 'red';
				
				}
				});
				setTimeout(function() {
				// Cambiar el texto del elemento después de 5 segundos
				var titulo  = document.getElementById('btn_solicita_admision');
				 titulo.textContent = " "+"Solicita Admision";
				titulo.style.color = 'white';
				titulo.style.backgroundColor = 'green';
				
				// Crear el elemento del ícono (utilizando FontAwesome en este ejemplo)
				const icono = document.createElement('i');
				icono.classList.add('fas', 'fa-paper-plane'); // Asegúrate de tener FontAwesome cargado

				// Añadir el ícono al botón
				titulo.prepend(icono);  // Esto agrega el ícono antes del texto

					}, 5000);  // 5000 ms = 5 segundos

	  }
	  
	  function solicitudes(event){

            event.preventDefault(); // Evita que el formulario se envíe de la manera tradicional

			var formData = new FormData($("#form_solicitud")[0]);
	
				$.ajax({
				url:'../cidproV5/ajax/solicitudes.php?op=guardar',
				type: "POST",
				data : 	formData,	
				contentType: false, 
				processData: false,				
				success: function(data)
				{            
					console.log(data);
					var datos_ = JSON.parse(data);
				if(datos_[0].estado == true){
					
				 var titulo  = document.getElementById('btn_guardar_solicitud');
				 titulo.textContent = datos_[0].titulo;
				titulo.style.color = 'white';
				
							}else{
				var titulo  = document.getElementById('btn_guardar_solicitud');
				 titulo.textContent = datos_[0].titulo;
				titulo.style.color = 'white';
				titulo.style.backgroundColor = 'red';
							}
				},
				error: function(xhr, status, error) {
				console.log(error);
				var titulo  = document.getElementById('btn_guardar_solicitud');
				titulo.textContent = " "+error ;
				titulo.style.color = 'white';
				titulo.style.backgroundColor = 'red';
				
				}
				});
				setTimeout(function() {
				// Cambiar el texto del elemento después de 5 segundos
				var titulo  = document.getElementById('btn_guardar_solicitud');
				 titulo.textContent = " "+"Enviar";
				titulo.style.color = 'white';
				titulo.style.backgroundColor = 'green';
				
				// Crear el elemento del ícono (utilizando FontAwesome en este ejemplo)
				const icono = document.createElement('i');
				icono.classList.add('fas', 'fa-paper-plane'); // Asegúrate de tener FontAwesome cargado

				// Añadir el ícono al botón
				titulo.prepend(icono);  // Esto agrega el ícono antes del texto

					}, 5000);  // 5000 ms = 5 segundos
        }
	
	
  </script>
  <script src="js/code.js"></script>


</body>

</html>