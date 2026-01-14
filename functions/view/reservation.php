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
  $consultaSQL = "SELECT * FROM Class";

  //$token2 = $GET['token'];
  $sentencia = $conexion->prepare($consultaSQL);
  $sentencia->execute();

  $results = $sentencia->fetchAll();

  /*$consultaSQL2 = "SELECT * FROM Class"; //SELECT * FROM Class";

  //$token2 = $GET['token'];
  $sentencia2 = $conexion->prepare($consultaSQL2);
  $sentencia2->execute();

  $results2 = $sentencia2->fetchAll();
  
  */
  $id = 8;
  $horario = "Horario ";
  $costo = "Costo $";
  $visita = "por visita";
  $alumno = " mensuales";
  $espacio = "Espacio para ";
  $plazas = " plazas ";
  $reservados = "Espacios reservados ";
  $disponible = "Espacios disponibless ";
  $status = "Estatus de la clase: ";
  $pago ="PENDIENTE";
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
  <main class="main">
    <!-- Starter Section Section -->
    <section id="contact" class="contact section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Reservar clase</h2>
        <p>Envíanos tus datos y nosotros nos pondremos en conctacto contigo, no te olvides de revisar nuestro acuerdo de privacidad de datos en la parte inferior de esta página.
          En Cloud Data Cancún estamos comprometidos en no compartir tu información con nadie y solo se usará con los fines que al interesado convenga.
        </p>
      </div><!-- End Section Title -->
      <?php
        if ($results && $sentencia->rowCount() > 0) {
            foreach ($results as $fila) {    
              //while($fila = mysql_fetch_assoc($results)){          
              //if($archivos[$i] == false){
                $imagen_base64 = base64_encode($fila["imagen_blob"]);

    // 5. Crear y mostrar la imagen en formato data:uri
    //echo '<img src="data:' . $row["content_type"] . ';base64,' . $imagen_base64 . '">';
      ?>
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
            <div class="col-lg-5">

              <div class="info-wrap">
                <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                  <i class="bi bi-geo-alt flex-shrink-0"></i>
                  <div>
                    <h3><?php echo escapar($fila["Name"]); ?></h3>
                    <p ><?php echo escapar($fila["info"]); ?></p>
                  </div>
                </div><!-- End Info Item.  value="<?php //echo escapar($fila["lastname1"]); ?>"-->

                <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                  <i class="bi bi-telephone flex-shrink-0"></i>
                  <div>
                    <h3><?php echo escapar($fila["day"]); ?></h3>
                    <p><?php echo $horario.escapar($fila["hour"]); ?></p>
                    <p><?php echo $costo.escapar($fila["cost"]).$alumno; ?></p>
                  </div>
                </div><!-- End Info Item -->

                <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                  <i class="bi bi-envelope flex-shrink-0"></i>
                  <div>
                    <h3><?php echo $espacio.escapar($fila["slot"]).$plazas; ?></h3>
                    <p><?php echo $reservados.escapar($fila["booked"]); ?></p>
                    <p><?php echo $disponible.escapar($fila["available"]); ?></p>
                    <p><?php echo $status.escapar($fila["status"]); ?></p>
                  </div>
                </div><!-- End Info Item -->
                <?php echo '<img src="data:' . $fila["imagen_blob"] . ';base64,' . $imagen_base64 . '">'; ?>
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14885.552558542086!2d-86.84204590183565!3d21.14886395002446!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f4c2bf7f2687b4b%3A0x67d89328c780f27f!2sPlaza%2028!5e0!3m2!1sen!2smx!4v1736528819833!5m2!1sen!2smx" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
            <div class="col-lg-5">
              <form action="../functions/reservation_function.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200" id="registroForm">
                  
                <div class="col-lg-12">
                
                  <div class="row gy-4">

                    <div class="col-md-6">
                      <label for="name-field" class="pb-2">ID Clase</label>
                      <input type="text" name="id_class" id="name-field" class="form-control" value="<?php echo escapar($fila["id_classname"]); ?>" required="">
                    </div>
                    <div class="col-md-6">
                      <label for="name-field" class="pb-2">ID User</label>
                      <input type="text" name="id_user" id="name-field" class="form-control" value="<?php echo escapar($id); ?>" required="">
                    </div>
                    <div class="col-md-6">
                      <label for="name-field" class="pb-2">Pago</label>
                      <input type="text" name="status" id="name-field" class="form-control" value="<?php echo escapar($pago); ?>" required="">
                    </div>
                    <div class="col-md-6">
                      <label for="name-field" class="pb-2">Fecha de inicio</label>
                      <input type="date" name="f_ini" id="f_ini" class="form-control" required="">
                      <small id="error-nombre" style="color: red; display: none;">La fecha de inicio debe ser menor o igual a la fecha de final</small>
                    </div>
                    <div class="col-md-6">
                      <label for="name-field" class="pb-2">Fecha fin</label>
                      <input type="date" name="f_fin" id="f_fin"class="form-control"  required="">
                      
                    </div>
                    <div class="col-md-12 text-center">
                      <div class="loading">Enviando</div>
                      <div class="error-message"></div>
                      <div class="sent-message">Registro exitoso. GRACIAS!</div>

                      <button type="submit" id="btn-reservation">Reservar clase</button>
                    </div>
                  </div>
                </div>
              </form>
            </div><!-- End Contact Form -->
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

        </div>

      </div>

    </section><!-- /Contact Section -->

</main>
  
<?php include "templates/footer.php"; ?>

