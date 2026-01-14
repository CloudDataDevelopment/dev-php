<?php
  include "tittles_text.php";
  include "header_login.php"; 
  /*include( __DIR__.'../view/templates/tittles_text.php');
   include( __DIR__.'../view/templates/header_login.php');*/
?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <nav class="breadcrumbs">
          <ol>
            <!--<li><a href="login.php">Login</a></li>-->
          </ol>
        </nav>
       
      </div>
    </div><!-- End Page Title -->

    <!-- Starter Section Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2><?= $titulo_i_s ?></h2>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-5">

            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3><?= $address ?></h3>
                  <p><?= $_address ?></p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3><?= $whatsapp ?></h3>
                  <p><?= $_whatsapp ?></p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3><?= $mail ?></h3>
                  <p><?= $_mail ?></p>
                </div>
              </div><!-- End Info Item -->
              <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14885.552558542086!2d-86.84204590183565!3d21.14886395002446!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f4c2bf7f2687b4b%3A0x67d89328c780f27f!2sPlaza%2028!5e0!3m2!1sen!2smx!4v1736528819833!5m2!1sen!2smx" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>

          <div class="col-lg-7">
            <form action="autenticacion.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name-field" class="pb-2"><?= $username ?></label>
                  <input type="text" name="username" id="username" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2"><?= $password ?></label>
                  <input type="text" name="password" id="password" class="form-control" required="">
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Enviando</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Registro exitoso. GRACIAS!</div>

                  <button type="submit"><?= $btn_i_s ?></button>
                  
                </div>
                <div class="col-md-12 text-center">
                  <a href="lostpassword.php"><?= $forgot_p ?></a>
                  <a href="view/register.php"><?= $create_a ?></a>
                </div>
              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>
<?php
  include "view/templates/footer_login.php";
?>