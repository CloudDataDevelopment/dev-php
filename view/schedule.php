<?php
include "funciones.php";

/*csrf();
if (isset($_POST['submit']) && !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
  die();
}*/
//include "config.php";

//$error = false;
$config = include "config.php";

//$response = curl_exec( $ch );

//try {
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
                                  id_reservation, Reservation.id_user, status_pay, date_start, date_finish, created_at,  
                                  Class.Name, cost, Class.status, day, hour FROM USER  INNER JOIN Reservation USING (id_user)
                                                                            INNER JOIN Class USING (id_classname) 
                                                                            ORDER BY created_at ASC LIMIT 1";

  $sentencia = $conexion->prepare($consultaSQL);
  $sentencia->execute();
  $results = $sentencia->fetchAll();

  $id = $_GET["id"];
  
  $space = " ";


/*} catch(PDOException $error) {
  $error= $error->getMessage();
}*/


include "templates/header.php"; 
include "templates/tittles_text.php";

?>

<div class="container">
  <div class="row">
    <div class="col-md-12">
      <h2 class="mt-3"><?= $titulo_h_a ?></h2>
      <table class="table">
        <thead>
          <tr>
            <th><?= $name ?></th>
            <th><?= $class ?></th>
            <th></th>
            <th><?= $horario?></th>
            <th></th>
            <th><?= $periodo?></th>
            <th></th>
            <th><?= $status_p?> </th>
            <th></th>
            <th></th>
            <th></th>
          </tr>
        </thead>
        <tbody>

          <?php
            if ($results && $sentencia->rowCount() > 0) {
                echo $id;
                foreach ($results as $fila) {    

                  $id_usr = $fila["id_user"];   
                  $id_reservation = $fila["id_reservation"];
                  //$id_reservation_usr = $fila["id_user"];
                  $status_pay = $fila["status_pay"];     
                  $status_class = $fila["status"];  
                  $cost_class = $fila["cost"];  
                  $cost = "Pagar $$cost_class";

                  if($id == $id_usr){
                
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
                          //echo '<td> <a class="btn btn-primary" role="button">Pagado</a></td>' ; 
                      }
                      
          ?>
                        <?php echo '<td> <a class="btn btn-primary" href="update_schedule.php?id=' . $fila[ 'id_user' ] . '" role="button">Editar horario</a></td>' ; ?>
                        <?php// echo '<td> <a class="btn btn-danger" href="../functions/delete_usr.php?id=' . $fila[ 'id_user' ] . '" role="button"> Eliminar</a></td>' ; ?>
                    </tr>
          <?php
                  }
                  else{
                        //EMPTY
                      }
                }
            }
            else{
              include "templates/tittles_text.php"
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