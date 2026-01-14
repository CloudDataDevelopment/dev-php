<?php 
  include "templates/header.php"; 
  include "templates/tittles_text.php";
?>

  <main class="main">
    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <h2><?= $titulo_f ?></h2>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">

          <div class="col-lg-12">
            <form action="../functions/SubirDatos.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200" id="registroForm">
              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name-field" class="pb-2"><?= $num_srv?></label>
                  <input type="text" name="num_srv" id="name-field" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2"><?= $date?></label>
                  <input type="date" name="date" id="name-field" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2"><?= $hour?></label>
                  <input type="text" name="hour" id="name-field" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2"><?= $driver?></label>
                  <input type="text" name="driver" id="name-field" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2"><?= $vehicule?></label>
                  <input type="text" name="vehicule" id="name-field" class="form-control" required="">
                </div>
                <div class="col-md-6">
                  <label for="email-field" class="pb-2"><?= $origin?></label>
                  <input type="text" class="form-control" name="origin" id="email-field" required="">
                </div>

                <div class="col-md-6">
                  <label for="subject-field" class="pb-2"><?= $service?></label>
                  <input type="text" class="form-control" name="service" id="subject-field" required="" id="contrasena">
                </div>
                <div class="col-md-6">
                  <label for="subject-field" class="pb-2"><?= $agency?></label>
                  <input type="text" class="form-control" name="agency" id="subject-field" required="">
                </div>
                <div class="col-md-6">
                  <label for="subject-field" class="pb-2"><?= $customer?></label>
                  <input type="text" class="form-control" name="customer" id="subject-field" required="">
                </div>
                <div class="col-md-6">
                  <label for="subject-field" class="pb-2"><?= $pax?></label>
                  <input type="number" class="form-control" name="pax" id="subject-field" required="">
                </div>


                <div class="col-md-12 text-center">
                  <div class="loading">Enviando</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Registro exitoso. GRACIAS!</div>
                  <button type="submit"><?= $btn_n_os?></button>
                </div>
              </div>
            </form>
          </div><!-- End Contact Form -->
        </div>
      </div>
    </section><!-- /Contact Section -->
  </main>

  
<?php include "templates/footer.php"; ?>