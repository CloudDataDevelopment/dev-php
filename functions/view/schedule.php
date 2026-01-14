<?php
include "funciones.php";

csrf();
if (isset($_POST['submit']) && !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
  die();
}
include "config.php";

$error = false;
$config = include "config.php";

$response = curl_exec( $ch );

try {
  $dsn = 'mysql:host=' . $config['db']['host'] . ';dbname=' . $config['db']['name'];
  $conexion = new PDO($dsn, $config['db']['user'], $config['db']['pass'], $config['db']['options']);

  if (isset($_POST['token'], $_POST['id'])) {   
    $nameqr = $_POST['nameqr'];
    $token = $_POST['token'];
    $id = $_POST['id'];
    $consultaSQL = "SELECT * FROM USER";// WHERE token = '$token' "; //LIKE '$token' AND id_client = '$id' ";
    //$consultaSQL = "SELECT * FROM results WHERE token = '. $_POST['token']' AND id ='.$_POST['id']' " ;
  } else {   
    $consultaSQL = "SELECT * FROM USER"; //prod
  }

  //hacemos update a la tabla para ingresar asistencia confirmada
  if (isset($_GET['pwd'])) { 
    $asistencia = "confirmada";
    $pwd = $_GET['pwd'];
    //$consultaSQL = "UPDATE USER SET mesa = $asistencia WHERE id_client = $pwd ";
    //$consultaSQL = "SELECT * FROM reclutamiento WHERE id_client = '$id' "; //LIKE '$token' AND id_client = '$id' ";
    //$consultaSQL = "SELECT * FROM results WHERE token = '. $_POST['token']' AND id ='.$_POST['id']' " ;

  } else {   
    $consultaSQL = "SELECT * FROM user"; //prod
  }

/*
  $nameqr = $_GET['nameqr'];
  $token = $_GET['token'];
  $id = $_GET['id'];


  $asistencia = "confirmada";
  $pwd = $_GET['pwd'];
  $consultaSQL = "INSERT INTO reclutamiento SET mesa = '$asistencia' WHERE id_client = '$pwd' ";

  $consultaSQL = "SELECT * FROM reclutamiento WHERE token = '$token'  "; //WHERE token LIKE '$token' AND id_client = '$id' ";

*/
  //$sql = "SELECT u.nombre, p.producto, d.calle FROM usuarios u INNER JOIN pedidos p ON u.id = p.usuario_id INNER JOIN direcciones d ON u.id = d.usuario_id;";
  $consultaSQL = "SELECT DISTINCT id_user, USER.name, lastname1, lastname2,
                                  id_reservation, status_pay, date_start, date_finish,  
                                  Class.Name, cost, Class.status, day, hour FROM USER  INNER JOIN Reservation USING (id_user)
                                                                            INNER JOIN Class USING (id_classname) 
                                                                            ORDER BY created_at DESC LIMIT 1";
  //$consultaSQL = "SELECT * FROM  USER";
  //$token2 = $GET['token'];
  $sentencia = $conexion->prepare($consultaSQL);
  $sentencia->execute();
  $results = $sentencia->fetchAll();

  $id = $_GET["id"];
  $space = " ";


} catch(PDOException $error) {
  $error= $error->getMessage();
}

//$titulo = isset($_GET['nameqr']) ? 'Invitado Registrado (' . $_GET['nameqr'] .".pdf".')' : 'Cumpleaños Maricela';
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
   <section id="nosotros" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2 class="">Mi horario.</h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p>
              En Cloud Data Cancún, entendemos la importancia de la tecnología en la vida cotidiana y en los negocios. Por eso, nuestro equipo está comprometido a ofrecer soluciones personalizadas que faciliten su vida y potencien su negocio. Nos enorgullece proporcionar un soporte constante y de alta calidad, adaptándonos a las necesidades cambiantes de nuestros clientes y asegurando su total satisfacción.
            </p>
            <ul>
              <li><i class="bi bi-check2-circle"></i> <span>Somos personal calificado.</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>La experiencia nos acompaña.</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>Estamos comprometidos con el servicio de alta calidad.</span></li>
            </ul>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <p>Gracias por confiar en Cloud Data Cancún. Estamos aquí para ayudarle a alcanzar sus metas tecnológicas con eficiencia y seguridad.</p>
            <a href="#valores" class="read-more"><span>Nuestros valores</span><i class="bi bi-arrow-right"></i></a>
            <div class="col-lg-6 d-flex ml-auto p-2" data-aos="fade-up" data-aos-delay="100">
            
              <img src="assets/img/logo-cdc-sin-fondo.png" height="180" alt="150">
            </div>
          </div>
          </div>
          

      </div>

    </section><!-- /About Section -->

<div class="container">
  <div class="row">
    <div class="col-md-12">
      <!--<a href="crear.php"  class="btn btn-primary mt-4">Crear resultados</a>-->
       <h2 class="mt-3">Lista de reservaciones - ACADANZ</h2>
      <hr>
      <form action="confirmar.php" method="post" class="form-inline">
        <div class="form-group mr-3">
          <input type="text" id="iduser" name="iduser" placeholder="ID user" class="form-control" require>
        </div>
        <input name="csrf" type="hidden" value="<?php echo escapar($_SESSION['csrf']); ?>">
        <button type="submit" name="submit" class="btn btn-primary">Buscar</button>
      </form>
    </div>
  </div>
</div>

<div class="container">
  <div class="row">
    <div class="col-md-12">
      <h2 class="mt-3">Horario del alumno</h2>
      <table class="table">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Clase</th>
            <th></th>
            <th>Horario</th>
            <th></th>
            <th>Periodo</th>
            <th></th>
            <th>Estatus de pago</th>
            <th></th>
            <th></th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($results && $sentencia->rowCount() > 0) {
              foreach ($results as $fila) {    
                $id_usr = $fila["id_user"];   
                $id_reservation = $fila["id_reservation"];
                $status_pay = $fila["status_pay"];     
                $status_class = $fila["status"];  
                $cost_class = $fila["cost"];  
                $cost = "Pagar $$cost_class";
                if($id == $id_usr){
                /*$consultaReservation= "SELECT * FROM Reservation WHERE id_user = $fila["id_user"]";
                $sentenciaReservation = $conexion->prepare($consultaReservation);
                $sentenciaReservation->execute();
                $resultsReservation = $sentenciaReservation->fetchAll();

                $consultaClass= "SELECT * FROM Class WHERE id_classname = $fila["id_classname]";
                $sentenciaClass = $conexion->prepare($consultaClass);
                $sentenciaClass->execute();
                $resultsClass = $sentenciaClass->fetchAll();*/
                
              ?>
              <tr>
                <td><?php echo escapar($fila["name"].$space.$fila["lastname1"]); ?></td>
                <td><?php echo escapar($fila["Name"]); ?></td>
                <td><?php echo escapar($fila["status"]); ?></td>
                <td><?php echo escapar($fila["day"]); ?></td>
                <td><?php echo escapar($fila["hour"]); ?></td>
                <td><?php echo escapar($fila["date_start"]); ?></td>
                <td><?php echo escapar($fila["date_finish"]); ?></td>
                <td><?php echo escapar($fila["status_pay"]); ?></td>
                <?php 
                
                if($status_pay == "PENDIENTE" && $status_class = "Disponible"){
                  echo '<td> <a class="btn btn-primary" href="../functions/pay_m.php?id=' . $fila[ 'id_user' ].'&reserv='.$fila['id_reservation'].'" role="button"> '.$cost.' </a></td>' ; 
                }
                else{
                  echo '<td> <a class="btn btn-primary" role="button">Pagado</a></td>' ; 

                }
                
                ?>
                <?php echo '<td> <a class="btn btn-primary" href="details_usr.php?id=' . $fila[ 'id_user' ] . '" role="button">Editar</a></td>' ; ?>
                <?php echo '<td> <a class="btn btn-danger" href="../functions/delete_usr.php?id=' . $fila[ 'id_user' ] . '" role="button"> Eliminar</a></td>' ; ?>
              </tr>
              <?php
                }
                else{
              ?>
                    <!--<tr>
                      <td><a>ID o Token invalidos</a></td>
                      <td><a>Resultados no encontrados</a></td>
                    </tr>-->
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
        <tbody>
      </table>
    </div>
  </div>
</div>

<?php include "templates/footer.php"; ?>