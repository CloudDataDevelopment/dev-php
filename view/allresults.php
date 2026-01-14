<?php
include "funciones.php";

/*csrf();
if (isset($_POST['submit']) && !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
  die();
}*/
include "config.php";

//$error = false;
$config = include "config.php";


session_start();


if (!isset($_SESSION['loggedin'])) {

    header('Location: index.html');
    exit;
}

// conexion a la base de datos
$DATABASE_HOST = '192.250.227.13';
$DATABASE_USER = 'vazgotravel_vtraveluser';
$DATABASE_PASS = 'Cyrqb75612nfgx-';
$DATABASE_NAME = 'vazgotravel_vtravelbd';

$conexion = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);

if (mysqli_connect_error()) {

    // si se encuentra error en la conexión

    exit('Fallo en la conexión de MySQL:' . mysqli_connect_error());
}

$stmt = $conexion->prepare('SELECT id_user, name FROM USER WHERE id_user = ?');


$stmt->bind_param('i', $_SESSION['id']);
$stmt->execute();
$stmt->bind_result($password, $email);
$stmt->fetch();
$stmt->close();

//$response = curl_exec( $ch );

try {

  
  $dsn = 'mysql:host=' . $config['db']['host'] . ';dbname=' . $config['db']['name'];
  $conexion = new PDO($dsn, $config['db']['user'], $config['db']['pass'], $config['db']['options']);


  $consultaSQL = "SELECT * FROM so_pdf";
  $sentencia = $conexion->prepare($consultaSQL);
  $sentencia->execute();
  $results = $sentencia->fetchAll();

  

} catch(PDOException $error) {
  $error= $error->getMessage();
}
include "templates/tittles_text.php";
include "templates/header.php"; 




?>

<?php
/*if ($error) {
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
}*/
?>    

<div class="container">
  <div class="row">
    <div class="col-md-6">
      <!--<a href="crear.php"  class="btn btn-primary mt-4">Crear resultados</a>-->
       <h2 class="mt-3"><?= $titulo_l_a ?></h2>
      <hr>
      <!--<form action="printserviceorder.php" method="post" class="form-inline">
        <div class="form-group mr-3">
          <input type="date" id="iduser" name="date" placeholder="ID user" class="form-control" require>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Buscar</button>
      </form>-->
      <form action="../reports/printserviceorder.php" method="post" class="form-inline">
        <div class="form-group mr-3">
          <input type="text" id="iduser" name="iduser" value="<?php echo escapar($_SESSION['name']); ?>"  class="form-control" readonly>
          <input type="date" id="date" name="date" class="form-control" require>
        </div>
        <!--<input name="csrf" type="hidden" value="<?php //echo escapar($_SESSION['csrf']); ?>">-->
        <button type="submit" name="submit" class="btn btn-primary">Generar reporte por fecha</button>
      </form>
    </div>
  </div>
</div>

<div class="container">
  <div class="row">
    <div class="col-md-12">
      <h2 class="mt-3"></h2>
      <table class="table">
        <thead>
          <tr>
            <th><?= $num_srv ?></th>
            <th><?= $date?></th>
            <th><?= $hour?></th>
            <th><?= $driver?></th>
            <th><?= $vehicule?></th>
            <th><?= $origin?></th>
            <th><?= $service?></th>
            <th><?= $agency?></th>
            <th><?= $customer?></th>
            <th><?= $pax?></th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($results && $sentencia->rowCount() > 0) {
              foreach ($results as $fila) {   
              ?>
              <tr>
                <td><?php echo escapar($fila["num_srv"]); ?></td>
                <td><?php echo escapar($fila["date"]); ?></td>
                <td><?php echo escapar($fila["hour"]); ?></td>
                <td><?php echo escapar($fila["driver"]); ?></td>
                <td><?php echo escapar($fila["vehicule"]); ?></td>
                <td><?php echo escapar($fila["origin"]); ?></td>
                <td><?php echo escapar($fila["service"]); ?></td>
                <td><?php echo escapar($fila["agency"]); ?></td>
                <td><?php echo escapar($fila["customer"]); ?></td>
                <td><?php echo escapar($fila["pax"]); ?></td>
                <?php echo '<td> <a class="btn btn-primary" href="details_so.php?id=' . $fila[ 'id_so' ] . '" role="button"> Ver detalle</a></td>' ; ?>
                <?php //echo '<td> <a class="btn btn-danger" href="printserviceorder.php?id=' . $fila[ 'id_user' ] . '" role="button">Imprimir PDF</a></td>' ; ?>
                <?php //echo '<td> <a class="btn btn-danger" href="../functions/delete_usr.php?id=' . $fila[ 'id_user' ] . '" role="button"> Eliminar</a></td>' ; ?>
              </tr>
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
          //}
          ?>
        <tbody>
      </table>
    </div>
  </div>
</div>

<?php include "templates/footer.php"; ?>