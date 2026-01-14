<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Reclutamiento CDC</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="templates/assets/img/favicon.png" rel="icon">
  <link href="templates/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Jost:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="templates/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="templates/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="templates/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="templates/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="templates/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="templates/assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Arsha
  * Template URL: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/
  * Updated: May 18 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="starter-page-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="../../index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="templates/assets/img/logo.png" alt=""> -->
        <h1 class="sitename">Sistema de reservaciones ACADANZ</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="../../index.html">Ir al sitio web</a>

    </div>
  </header>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <nav class="breadcrumbs">
          <ol>
            <li><a href="../login.php">Login</a></li>
            <li class="current">Formulario de registro</li>
          </ol>
        </nav>
       
      </div>
    </div><!-- End Page Title -->

    <!-- Starter Section Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Formulario</h2>
        <p>Envíanos tus datos y nosotros nos pondremos en conctacto contigo, no te olvides de revisar nuestro acuerdo de privacidad de datos en la parte inferior de esta página.
          En Cloud Data Cancún estamos comprometidos en no compartir tu información con nadie y solo se usará con los fines que al interesado convenga.
        </p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-5">

            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Dirección</h3>
                  <p>Av. Talleres, R 100 CP 77500</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Whatsapp</h3>
                  <p>999 488 4455 Ext. 401</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Correo</h3>
                  <p>info@acadanz.com</p>
                </div>
              </div><!-- End Info Item -->
              <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14885.552558542086!2d-86.84204590183565!3d21.14886395002446!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f4c2bf7f2687b4b%3A0x67d89328c780f27f!2sPlaza%2028!5e0!3m2!1sen!2smx!4v1736528819833!5m2!1sen!2smx" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>

          <div class="col-lg-7">
            <form action="../functions/SubirDatos.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200" id="registroForm">
              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Nombre completo</label>
                  <input type="text" name="name" id="name-field" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Apellido paterno</label>
                  <input type="text" name="lastname1" id="name-field" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Apellido materno</label>
                  <input type="text" name="lastname2" id="name-field" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="email-field" class="pb-2">Correo</label>
                  <input type="email" class="form-control" name="email" id="email-field" required="">
                </div>

                <div class="col-md-6">
                  <label for="subject-field" class="pb-2">Contraseña</label>
                  <input type="text" class="form-control" name="password" id="subject-field" required="" id="contrasena">
                </div>
                <div class="col-md-6">
                  <label for="subject-field" class="pb-2">Confirmar contraseña</label>
                  <input type="text" class="form-control" name="confirmarContrasena" id="subject-field" required="" id="confirmarContrasena">
                  <span id="errorMensaje" style="color: red;"></span>
                </div>
                <div class="col-md-6">
                  <label for="subject-field" class="pb-2">Teléfono</label>
                  <input type="text" class="form-control" name="phone" id="subject-field" required="">
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Enviando</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Registro exitoso. GRACIAS!</div>

                  <button type="submit">Enviar mensaje</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer">

    <div class="footer-newsletter">
      <div class="container">
        <div class="row justify-content-center text-center">
          <div class="col-lg-6">
            <h4>Subscríbete a nuestras ofertas y promociones.</h4>
            <p>Si quieres recibir cada mes nuestras ofertas y promociones subscríbete. Al hacer click en el enclace  <a href="iframe.html">Suscribirse</a>  será redirigido a nuestro formulario de contacto.</p>
            
          </div>
        </div>
      </div>
    </div>

    <div class="container footer-top">
      <div class="row gy-6">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="d-flex align-items-center">
            <span class="sitename">Cloud Data Cancún</span>
          </a>
          <div class="info-item d-flex">
                
            <div class="col-lg-12">

              <div class="row">
                <div class="col-lg-1">
                  <i class="bi bi-telephone flex-shrink-0"></i>
                </div>
                  <div class="col-lg-6 align-self-center">
                    <p><span>reclutamiento@clouddatacancun.com</span></p>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-1">
                  <i class="bi bi-envelope flex-shrink-0"></i>
                </div>
                <div class="col-lg-6 align-self-start justify-content-start">
                  <p><span>999 488 4455 Ext. 405</span></p>
                </div>  
                          
              </div>
              <!--<div class="row ">
                <div class="col-md-6 offset-md-3">
                  <img src="templates/assets/img/logo-cdc-sin-fondo.png" height="180" alt="150">
                </div> 
              </div>-->
            </div>
            
          </div><!-- End Info Item 
          <div class="footer-contact pt-3">
            <i class="bi bi-telephone flex-shrink-0"> <p class="mt-3"><strong>Teléfono:</strong> <span>999 488 4455 Ext. 405</span></p></i>
            <i class="bi bi-envelope flex-shrink-0"></i>    
            <p class="mt-3"><strong>Teléfono:</strong> <span>999 488 4455 Ext. 405</span></p>
            <p><strong>Email:</strong> <span>admin@clouddatacancun.com</span></p>
            
          </div>--> 
        </div>
        

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nuestros servicios</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Hosting y Cpanel</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Cableado estructurado</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Servicios Administrados de TI </a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="avisodeprivacidad.html">Aviso de privacidad</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4></h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Microsoft 365</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Google Workspace Backup</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#"></a>Email microsoft 365 Backup</li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Backup Cyber Protect &  disaster recovery. </a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12">
          <h4>Síguenos</h4>
          <p>También puedes seguirnos en nuestras redes sociales y solicitar información por DM</p>
          <div class="social-links d-flex">
            <!--<a href=""><i class="bi bi-twitter-x"></i></a>-->
            <a href="https://www.facebook.com/share/1BSWTFJxkd/"><i class="bi bi-facebook"></i></a>
            <a href="https://www.instagram.com/tecnologiacdc?utm_source=qr&igsh=MWdrcTVwczh1Mm5jMw=="><i class="bi bi-instagram"></i></a>
            <a href="https://www.linkedin.com/in/clouddatacancun?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Cloud Data Cancún</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://clouddatapage.com/" target="_blank">Cloud Data Page</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="templates/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!--<script src="templates/assets/vendor/php-email-form/validate.js"></script>-->
  <script src="templates/assets/vendor/aos/aos.js"></script>
  <script src="templates/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="templates/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="templates/assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="templates/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="templates/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="templates/assets/js/main.js"></script>
  <script src="templates/assets/js/functions.js"></script>
</body>

</html>