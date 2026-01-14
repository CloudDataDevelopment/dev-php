<?php
include "funciones.php";

csrf();
if (isset($_POST['submit']) && !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
  die();
}
include "config.php";

$error = false;
$config = include "config.php";

//$response = curl_exec( $ch );

//try {
  $dsn = 'mysql:host=' . $config['db']['host'] . ';dbname=' . $config['db']['name'];
  $conexion = new PDO($dsn, $config['db']['user'], $config['db']['pass'], $config['db']['options']);

 if (isset($_GET['id'])) {
        //$id = $_POST['id'];
    
    $id = $_GET["id"];
    $consultaSQL = "SELECT * FROM USER WHERE id_user='$id'";// WHERE token = '$token' "; //LIKE '$token' AND id_client = '$id' ";
    //$consultaSQL = "SELECT * FROM results WHERE token = '. $_POST['token']' AND id ='.$_POST['id']' " ;

  //$token2 = $GET['token'];
    $sentencia = $conexion->prepare($consultaSQL);
    $sentencia->execute();
    $results = $sentencia->fetchAll();
  }

  else {   
  $consultaSQL = "SELECT * FROM USER";
  //$token2 = $GET['token'];
  $sentencia = $conexion->prepare($consultaSQL);
  $sentencia->execute();

  $results = $sentencia->fetchAll();
  }

/*} catch(PDOException $error) {
  $error= $error->getMessage();
}*/

$titulo = isset($_GET['id']) ? 'Usuario Registrado' : '';
?>

<?php include "templates/header.php"; ?>

<?php
if ($error) {
  ?>
  <div class="container mt-2">
    <div class="row">
      <div class="col-md-12">
        <div class="alert alert-danger" role="alert">
          <?= $error ?>
        </div>
      </div>
    </div>
  </div>
  <?php
}
?>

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
          <?php
          if ($results && $sentencia->rowCount() > 0) {
              foreach ($results as $fila) {              
                if($archivos[$i] == false){
              ?>
          <div class="col-lg-7">
            <form action="../functions/update_usr.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200" id="registroForm">
              <div class="row gy-4">
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">ID USER</label>
                  <input type="text" name="id_user" id="id_user" class="form-control" value="<?php echo escapar($fila["id_user"]); ?>" required="">
                </div>

                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Nombre completo</label>
                  <input type="text" name="name" id="name-field" class="form-control" value="<?php echo escapar($fila["name"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Apellido paterno</label>
                  <input type="text" name="lastname1" id="name-field" class="form-control" value="<?php echo escapar($fila["lastname1"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Apellido materno</label>
                  <input type="text" name="lastname2" id="name-field" class="form-control" value="<?php echo escapar($fila["lastname2"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="subject-field" class="pb-2">Teléfono</label>
                  <input type="text" class="form-control" name="phone" id="subject-field" value="<?php echo escapar($fila["phone"]); ?>"required="">
                </div>
                <div class="col-md-6">
                  <label for="email-field" class="pb-2">Correo</label>
                  <input type="email" class="form-control" name="email" id="email-field" value="<?php echo escapar($fila["email"]); ?>" required="">
                </div>

                <!--<div class="col-md-6">
                  <label for="subject-field" class="pb-2">Contraseña</label>
                  <input type="text" class="form-control" name="password" id="subject-field" required="" id="contrasena">
                </div>
                <div class="col-md-6">
                  <label for="subject-field" class="pb-2">Confirmar contraseña</label>
                  <input type="text" class="form-control" name="confirmarContrasena" id="subject-field" required="" id="confirmarContrasena">
                  <span id="errorMensaje" style="color: red;"></span>
                </div>-->
                

                <div class="col-md-12 text-center">
                  <div class="loading">Enviando</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Registro exitoso. GRACIAS!</div>

                  <button type="submit">Actualizar datos</button>
                </div>

              </div>
            </form>
            <?php
                }
              }
          }
          else{
            ?>
              <tr>
                <td><a>ID o Token invalidos</a></td>
                <td><a>Resultados no encontrados</a></td>
              </tr>
              <?php
          }
          //}
          ?>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  
<?php include "templates/footer.php"; ?>