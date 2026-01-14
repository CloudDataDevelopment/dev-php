<?php
/* 
require("connection.php");
$con=connect();
$getAll="select * from employees";
$res=mysqli_query($con,$getAll);
while($row=mysqli_fetch_array($res)){
echo "<option value='$row[firstname]'>$row['firstname']</option>"
}
mysqli_close($con);
 */

 if (isset($_GET['id'])) {
        //$id = $_POST['id'];
    
    $id = $_GET["id"];
    //$request = $_REQUEST; //a PHP Super Global variable which used to collect data after submitting it from the form $nombre= $_POST['name'];
    /*$id = $request['id_user']; //employee ID we are using it to get the employee record
    $name = $request['name']; //get the date of birth from collected data above
    $lastname1 = $request['lastname1']; //get the date of birth from collected data above
    $lastname2 = $request['lastname2'];
    $phone = $request['phone'];
    $email = $request['email'];*/


    $servername = "192.250.227.13"; //set the servername
    $username = "vazgotravel_vtraveluser"; //set the server username
    $password = "Cyrqb75612nfgx-"; // set the server password (you must put password here if your using live server)
    $dbname = "vazgotravel_vtravelbd"; // set the table name

    $mysqli =new mysqli($servername, $username, $password, $dbname);

    if ($mysqli->connect_errno) {
      echo "Failed to connect to MySQL: " . $mysqli->connect_error;
      exit();
    }

    // Set the INSERT SQL data
    $sql = "DELETE FROM so_pdf WHERE id_so='$id'";//id_user='".$id."'";

    // Process the query so that we will save the date of birth
    if ($mysqli->query($sql)) {
      //echo "Alumn has been sucessfully updated.";
      header("Location: ../view/allresults.php");
    } else {
      return "Error: " . $sql . "<br>" . $mysqli->error;
    }

    // Close the connection after using it
    $mysqli->close();
  }
  else{

   echo $error = 'no llegó el id';
  }
?>