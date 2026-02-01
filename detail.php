<?php

require_once 'modelos/Productos.php';
$id_curso = $_GET['token'];


$producto = new Productos();
$query_producto = $producto->detalle($id_curso);


$titulo = $query_producto['titulo'];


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


  
    <!-- Detail Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8">
                    <div class="mb-5">
                        <div class="section-title position-relative mb-5">
                            <h6 class="d-inline-block position-relative text-secondary text-uppercase pb-2">Detalle del Curso</h6>
                            <h1 class="display-4"><?php echo $titulo;?></h1>
                        </div>
                        <img class="img-fluid rounded w-100 mb-4" src="img/header.jpg" alt="Image">
                        <p>detale del curso .... detale del curso .... detale del curso ....detale del curso ....detale del curso ....detale del curso ....detale del curso ....detale del curso ....</p>
                        
                        <p>detale del curso ..... detale del curso .... detale del curso .... detale del curso .... detale del curso .... detale del curso .... detale del curso .... detale del curso ....detale del curso ....detale del curso ....detale del curso ....</p>
                    </div>

                    
               </div>

                <div class="col-lg-4 mt-5 mt-lg-0">
                    <div class="bg-primary mb-5 py-3">
                        <h3 class="text-white py-3 px-4 m-0">Caracteristicas del Curso</h3>
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3">Instructor</h6>
                            <h6 class="text-white my-3">Jesus Yzaguirre</h6>
                        </div>
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3">Clasificación</h6>
                            <h6 class="text-white my-3">4.5 <small>(250)</small></h6>
                        </div>
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3">Certificación Internacional</h6>
                            <h6 class="text-white my-3">Si</h6>
                        </div>
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3">Duración</h6>
                            <h6 class="text-white my-3">10.00 Hrs</h6>
                        </div>
                        <div class="d-flex justify-content-between border-bottom px-4">
                            <h6 class="text-white my-3">Clases</h6>
                            <h6 class="text-white my-3">6</h6>
                        </div>
                        <div class="d-flex justify-content-between px-4">
                            <h6 class="text-white my-3">Lenguaje</h6>
                            <h6 class="text-white my-3">Español</h6>
                        </div>
                        <h5 class="text-white py-3 px-4 m-0">Precio Curso: S/. 239</h5>
                        <div class="py-3 px-4">
                            <a class="btn btn-block btn-secondary py-3 px-5" href="">Solicitalo Ahora</a>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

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
            <div class="input-group">
              <input type="text" class="form-control border-light" style="padding: 30px" placeholder="Email" />
              <div class="input-group-append">
                <button class="btn btn-primary px-4">Recibir</button>
              </div>
            </div>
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
    });
  </script>
  <script src="js/code.js"></script>


</body>

</html>