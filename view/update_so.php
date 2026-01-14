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
    $consultaSQL = "SELECT * FROM so_pdf WHERE id_so='$id'";// WHERE token = '$token' "; //LIKE '$token' AND id_client = '$id' ";
    //$consultaSQL = "SELECT * FROM results WHERE token = '. $_POST['token']' AND id ='.$_POST['id']' " ;

  //$token2 = $GET['token'];
    $sentencia = $conexion->prepare($consultaSQL);
    $sentencia->execute();
    $results = $sentencia->fetchAll();
  }

  else {   
  $consultaSQL = "SELECT * FROM so_pdf";
  //$token2 = $GET['token'];
  $sentencia = $conexion->prepare($consultaSQL);
  $sentencia->execute();

  $results = $sentencia->fetchAll();
  }

/*} catch(PDOException $error) {
  $error= $error->getMessage();
}*/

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
        <h2>Editar datos del alumno</h2>
        <p> </p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
          <?php
          if ($results && $sentencia->rowCount() > 0) {
              foreach ($results as $fila) {              
                //if($archivos[$i] == false){
              ?>
          <div class="col-lg-12">
            <form action="../functions/update_so.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200" id="registroForm">
              <div class="row gy-4">
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">ID</label>
                  <input type="text" name="id_so" id="name-field" class="form-control" value="<?php echo escapar($fila["id_so"]); ?>" readonly>
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">SRV</label>
                  <input type="text" name="num_srv" id="name-field" class="form-control" value="<?php echo escapar($fila["num_srv"]); ?>" required="">
                </div>

                <div class="col-md-6">
                  <label for="name-field" class="pb-2">FECHA</label>
                  <input type="date" name="date" id="name-field" class="form-control" value="<?php echo escapar($fila["date"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Hora</label>
                  <input type="text" name="hour" id="name-field" class="form-control" value="<?php echo escapar($fila["hour"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Operador</label>
                  <input type="text" name="driver" id="name-field" class="form-control" value="<?php echo escapar($fila["driver"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Unidad</label>
                  <input type="text" class="form-control" name="vehicule" id="name-field" value="<?php echo escapar($fila["vehicule"]); ?>"required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Origen</label>
                  <input type="text" class="form-control" name="origin" id="name-field" value="<?php echo escapar($fila["origin"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Servicio</label>
                  <input type="text" class="form-control" name="service" id="name-field" value="<?php echo escapar($fila["service"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Agencia</label>
                  <input type="text" class="form-control" name="agency" id="name-field" value="<?php echo escapar($fila["agency"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Cliente</label>
                  <input type="text" class="form-control" name="customer" id="name-field" value="<?php echo escapar($fila["customer"]); ?>" required="">
                </div>
                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Pax</label>
                  <input type="number" class="form-control" name="pax" id="name-field" value="<?php echo escapar($fila["pax"]); ?>" required="">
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
                //}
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