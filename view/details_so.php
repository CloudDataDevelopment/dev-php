<?php
include "funciones.php";


/*csrf();
if (isset($_POST['submit']) && !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
  die();
}
*/
//include "config.php"
$error = false;
$config = include "config.php";

//$response = curl_exec( $ch );

//try {
  $dsn = 'mysql:host=' . $config['db']['host'] . ';dbname=' . $config['db']['name'];
  $conexion = new PDO($dsn, $config['db']['user'], $config['db']['pass'], $config['db']['options']);

  if (isset($_GET['id'])) {
    
    $id = $_GET["id"];
    $consultaSQL = "SELECT * FROM so_pdf WHERE id_so='$id'";// WHERE token = '$token' "; //LIKE '$token' AND id_client = '$id' ";
    //$consultaSQL = "SELECT * FROM results WHERE token = '. $_POST['token']' AND id ='.$_POST['id']' " ;
    $sentencia = $conexion->prepare($consultaSQL);
    $sentencia->execute();
    $results = $sentencia->fetchAll();
  }

  else {   
    $consultaSQL = "SELECT * FROM so_pdf";
    $sentencia = $conexion->prepare($consultaSQL);
    $sentencia->execute();

    $results = $sentencia->fetchAll();
  }

/*} catch(PDOException $error) {
    $error= $error->getMessage();
}
*/
include "templates/tittles_text.php"
//$titulo = isset($_GET['id']) ? 'Detalles del alumno' : '';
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
<?php //include "templates/main_section.php"; ?>
<div class="container">
  <div class="row">
    <div class="col-md-12">
      <h2 class="mt-3"><?= $titulo_d_a ?></h2>
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th><?= $name ?></th>
            <th></th>
            <th></th>
            <th><?= $phone ?></th>
            <th></th>
            <th></th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php
            if ($results && $sentencia->rowCount() > 0) {
                foreach ($results as $fila) {        
          ?>
                  <tr>
                    <td><?php echo escapar($fila["id_so"]); ?></td>
                    <td><?php echo escapar($fila["num_srv"]); ?></td>
                    <td><?php echo escapar($fila["date"]); ?></td>
                    <td><?php echo escapar($fila["hour"]); ?></td>
                    <td><?php echo escapar($fila["driver"]); ?></td>
                    <?php //echo '<td> <a class="btn btn-warning" href="schedule.php?id=' . $fila[ 'id_user' ] . '" role="button"> Horario actual</a></td>' ; ?>
                    <?php //echo '<td> <a class="btn btn-warning" href="record_usr.php?id=' . $fila[ 'id_user' ] . '" role="button"> Historial de Horario</a></td>' ; ?>
                    <?php //echo '<td> <a class="btn btn-primary" href="record_usr_payment.php?id=' . $fila[ 'id_user' ] . '" role="button">Pagos</a></td>' ; ?>
                    <?php echo '<td> <a class="btn btn-info" href="update_so.php?id=' . $fila[ 'id_so' ] . '" role="button"> Actualizar Datos</a></td>' ; ?>
                    <?php echo '<td> <a class="btn btn-danger" href="../functions/delete_so.php?id=' . $fila[ 'id_so' ] . '" role="button"> Eliminar Orden</a></td>' ; ?>
                  </tr>
          <?php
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