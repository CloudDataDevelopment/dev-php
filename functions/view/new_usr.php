<?php include "templates/header.php"; ?>

  <main class="main">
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

                  <button type="submit">Registrarse</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>
<?php include "templates/footer.php"; ?>