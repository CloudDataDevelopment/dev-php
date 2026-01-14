<?php

    class Conect_MySql {   
    
    var $obj = array ( "dbname"	=>	"vazgotravel_vtravelbd",
                       "dbuser"		=>	"vazgotravel_vtraveluser"		,
                       "dbpwd"		=>	"Cyrqb75612nfgx-"		,
                       "dbhost"		=>	"192.250.227.13"	);

     

     var $q_id  ="";
     var $ExeBit    ="";
     var $db_connect_id = "";
     var $query_count   = 0;
    private function connect(){
        $this->db_connect_id = mysqli_connect($this->obj['dbhost'],$this->obj['dbuser'],$this->obj['dbpwd'],$this->obj['dbname']);
             if (!$this->db_connect_id)
              {
                echo (" Error no se puede conectar al servidor:".mysqli_connect_error());
          }
  }

function execute($query) {       
        $this->q_id = mysqli_query($this->db_connect_id,$query);        
        if(!$this->q_id ) {
            $error1 = mysqli_error($this->db_connect_id);
            die ("ERROR: error DB.<br> No Se Puede Ejecutar La Consulta:<br> $query <br>MySql Tipo De Error: $error1");
            exit;
        }         
    $this->query_count++; 
    return $this->q_id;    
    }
     public function fetch_row($q_id = "") {
        if ($q_id == "") {
            $q_id = $this->q_id;
        }
        $result = mysqli_fetch_array($q_id);
        return $result;
    }   

 public function get_num_rows() {
        return mysqli_num_rows($this->q_id);
    }

public function get_row_affected(){
    return mysqli_affected_rows($this->db_connect_id);
}

public  function get_insert_id() {
    return mysqli_insert_id($this->db_connect_id);
}

public  function free_result($q_id) {
        if($q_id == ""){
            $q_id = $this->q_id;
        }
    mysqli_free_result($q_id);
    }   

public function close_db(){
        return mysqli_close($this->db_connect_id);
    }

public function more_result() {
        return mysqli_more_results($this->db_connect_id);
    }
public function next_result() {
        return mysqli_next_result($this->db_connect_id);
    }

  public function __construct(){
        $this->connect();
    }
}
//Conexión
$name = $_POST["date"];
$hostname = "192.250.227.13";
$user ="vazgotravel_vtraveluser";
$passwd ="Cyrqb75612nfgx-";
$conexion = mysqli_connect($hostname , $user , $passwd);
$status = "Exitoso";
if ($name != "") 
{
    $num_srv= $_POST['num_srv'];
    $date= $_POST['date'];
    $hour= $_POST['hour'];
    $driver= $_POST['driver'];
    $vehicule= $_POST['vehicule'];
    $origin= $_POST['origin'];
    $service= $_POST['service'];
    $agency= $_POST['agency'];
    $customer= $_POST['customer'];
    $pax= $_POST['pax'];

    $db=new Conect_MySql();
    $sql = "INSERT INTO so_pdf(num_srv,date,hour,driver,vehicule,origin,service,agency,customer,pax) VALUES('$num_srv','$date','$hour','$driver','$vehicule','$origin','$service','$agency','$customer','$pax')";
    $query = $db->execute($sql);
    if($query)
    {
        //echo "Se guardo correctamente";
        //header("Location: " . $_SERVER["HTTP_REFERER"]);
        header('Location: index.html');
        exit();
        //die();
    }
    else {
        echo "Error al guardar los datos";
    }
    /*if ($mysqli->query($query)) {
      echo "Employee has been sucessfully created.";
    } else {
      return "Error: " . $sql . "<br>" . $mysqli->error;
    }

    // Close the connection after using it
    $mysqli->close();
  */
    
}
else {
    echo "Error";
}


?>