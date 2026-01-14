<?php
    //$request = $_REQUEST; //a PHP Super Global variable which used to collect data after submitting it from the form $nombre= $_POST['name'];
    $id_so = $_POST['id_so'];
    $num_srv = $_POST['num_srv']; //employee ID we are using it to get the employee record
    $date = $_POST['date']; //get the date of birth from collected data above
    $hour = $_POST['hour']; //get the date of birth from collected data above
    $driver = $_POST['driver'];
    $vehicule = $_POST['vehicule'];
    $origin = $_POST['origin'];
    $service = $_POST['service'];
    $agency = $_POST['agency'];
    $customer = $_POST['customer'];
    $pax = $_POST['pax'];

    $servername = "192.250.227.13"; //set the servername
    $username = "vazgotravel_vtraveluser"; //set the server username
    $password = "Cyrqb75612nfgx-"; // set the server password (you must put password here if your using live server)
    $dbname = "vazgotravel_vtravelbd"; // set the table name

    $mysqli = new mysqli($servername, $username, $password, $dbname);

    if ($mysqli->connect_errno) {
      echo "Failed to connect to MySQL: " . $mysqli->connect_error;
      exit();
    }

    // Set the INSERT SQL data
    $sql = "UPDATE so_pdf SET num_srv='".$num_srv."', date='".$date."', hour='".$hour."', driver='".$driver."', vehicule='".$vehicule."', 
                              origin='".$origin."' , service='".$service."' , agency='".$agency."' , customer='".$customer."' , pax='".$pax."' 
                              WHERE id_so='".$id_so."' ";

    // Process the query so that we will save the date of birth
    if ($mysqli->query($sql)) {
      echo "Employee has been sucessfully updated.";
    } else {
      return "Error: " . $sql . "<br>" . $mysqli->error;
    }

    // Close the connection after using it
    $mysqli->close();
?>