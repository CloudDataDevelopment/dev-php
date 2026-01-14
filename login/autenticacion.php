<?php
session_start();


//credenciales de acceso a la base datos

$DATABASE_HOST = '192.250.227.13';
$DATABASE_USER = 'vazgotravel_vtraveluser';
$DATABASE_PASS = 'Cyrqb75612nfgx-';
$DATABASE_NAME = 'vazgotravel_vtravelbd';

// conexion a la base de datos

$conexion = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);

if (mysqli_connect_error()) {

    // si se encuentra error en la conexión

    exit('Fallo en la conexión de MySQL:' . mysqli_connect_error());
}

// Se valida si se ha enviado información, con la función isset()

if (!isset($_POST['username'], $_POST['password'])) {

    // si no hay datos muestra error y re direccionar

    header('Location: index.html');
}

// evitar inyección sql

if ($stmt = $conexion->prepare('SELECT id_user,phone,password FROM Authentication WHERE phone = ?')) {
    $stmt->bind_param('s', $_POST['username']);
    $stmt->execute();
}

// acá se valida si lo ingresado coincide con la base de datos

$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->bind_result($id_user,$phone, $password);
    $stmt->fetch();

    if ($_POST['password'] ===  $password) {

        // la conexion sería exitosa, se crea la sesión

        session_regenerate_id();
        $_SESSION['loggedin'] = TRUE;
        $_SESSION['name'] = $_POST['username'];
        $_SESSION['id'] = $id_user;
        header('Location: ../view/allresults.php');
    }
    else{
        header('Location: index.html');
    }



} else {

    // usuario incorrecto
    header('Location: index.html');
}

$stmt->close();