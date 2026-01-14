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
    $consultaSQL = "SELECT * FROM user"; //prod
  }

  $consultaSQL = "SELECT id_user, USER.name, lastname1, lastname2,
                                  status_pay, date_start, date_finish,  
                                  Class.Name, Class.status, day, hour FROM USER  INNER JOIN Reservation USING (id_user)
                                                                            INNER JOIN Class USING (id_classname) ";

  $sentencia = $conexion->prepare($consultaSQL);
  $sentencia->execute();
  $results = $sentencia->fetchAll();

  //$id = 8;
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
    <div class="col-md-6">
      <!--<a href="crear.php"  class="btn btn-primary mt-4">Crear resultados</a>-->
       <h2 class="mt-3"><?= $titulo_l_d_t_l_p ?></h2>
      <hr>
      <form action="confirmar.php" method="post" class="form-inline">
        <div class="form-group mr-3">
          <input type="text" id="iduser" name="iduser" placeholder="ID user" class="form-control" require>
        </div>
        <input name="csrf" type="hidden" value="<?php echo escapar($_SESSION['csrf']); ?>">
        <button type="submit" name="submit" class="btn btn-primary"><?= $btn_s ?></button>
      </form>
    </div>
  </div>
</div>

<div class="container">
  <div class="row">
    <div class="col-md-12">
      <table class="table">
        <thead>
          <tr>
            <th><?= $name ?></th>
            <th><?= $class ?></th>
            <th></th>
            <th><?= $horario?><</th>
            <th></th>
            <th><?= $periodo?></th>
            <th></th>
            <th><?= $status_p?></th>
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
                <?php echo '<td> <a class="btn btn-primary" href="functions/pay_class.php?id=' . $fila[ 'id_user' ] . '" role="button"> Pagar</a></td>' ; ?>
                <?php echo '<td> <a class="btn btn-primary" href="details_usr.php?id=' . $fila[ 'id_user' ] . '" role="button">Editar</a></td>' ; ?>
                <?php //echo '<td> <a class="btn btn-danger" href="../functions/delete_usr.php?id=' . $fila[ 'id_user' ] . '" role="button"> Eliminar</a></td>' ; ?>
              </tr>
          <?php
                //}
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