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
    $consultaSQL = "SELECT * FROM USER";
  } else {   
    $consultaSQL = "SELECT * FROM USER"; 
  }

  if (isset($_GET['pwd'])) { 
    $asistencia = "confirmada";
    $pwd = $_GET['pwd'];
  } else {   
    $consultaSQL = "SELECT * FROM user"; 
  }

  $consultaSQL = "SELECT DISTINCT id_user, USER.name, lastname1, lastname2,
                                  id_reservation, status_pay, date_start, date_finish,  
                                  Class.Name, cost, Class.status, day, hour, 
                                  date_payment, hour_payment, status_payment, id_user, reservation_payment, amount
                                                                            FROM USER  
                                                                            INNER JOIN Reservation USING (id_user)
                                                                            INNER JOIN Class USING (id_classname) 
                                                                            INNER JOIN Payment USING (id_user)";//user_payment
                                                                            
  $sentencia = $conexion->prepare($consultaSQL);
  $sentencia->execute();
  $results = $sentencia->fetchAll();

  $id = $_GET["id"];
  $space = " ";


} catch(PDOException $error) {
  $error= $error->getMessage();
}

 include "templates/tittles_text.php";
 include "templates/header.php"; 
 

?>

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

<div class="container">
  <div class="row">
    <div class="col-md-12">
      <h2 class="mt-3"><?= $titulo_h_p_d_a ?></h2>
      <table class="table">
        <thead>
          <tr>
            <th><?= $class ?></th>
            <th></th>
            <th><?= $horario?></th>
            <th><?= $periodo?></th>
            <th></th>
            <th><?= $status_p?></th>
            <th><?= $t_pago?></th>
            <th><?= $fecha_pago?></th>
            <th><?= $hora_pago?></th>
          </tr>
        </thead>
        <tbody>
          <?php
            if ($results && $sentencia->rowCount() > 0) {
                foreach ($results as $fila) {    
                  $id_usr = $fila["id_user"];   
                  $id_reservation = $fila["id_reservation"];
                  $reservation_payment = $fila["reservation_payment"];
                  $status_pay = $fila["status_payment"];   
                  $peso = "$";
                  
                  if($id == $id_usr && $id_reservation == $reservation_payment){
                    if($status_pay == "PAGADO"){
                  
            ?>
                <tr>
                  <td><?php echo escapar($fila["Name"]); ?></td>
                  <td><?php echo escapar($fila["day"]); ?></td>
                  <td><?php echo escapar($fila["hour"]); ?></td>
                  <td><?php echo escapar($fila["date_start"]); ?></td>
                  <td><?php echo escapar($fila["date_finish"]); ?></td>
                  <td><?php echo escapar($fila["status_payment"]); ?></td>
                  <td><?php echo $peso. escapar($fila["amount"]); ?></td>
                  <td><?php echo escapar($fila["date_payment"]); ?></td>
                  <td><?php echo escapar($fila["hour_payment"]); ?></td>
                  <?php 
                  
                  }
                  ?>
                </tr>
              <?php
                  }
              ?>

              <?php
                  
                }
            }
            else{
              include "templates/tittles_text.php";
            ?>
              <tr>
                <td><a><?= $not_found ?></a></td>
              </tr>
          <?php
          }
          ?>
        <tbody>
      </table>
    </div>
  </div>
</div>

<?php include "templates/footer.php"; ?>