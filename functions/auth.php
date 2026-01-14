<?php


    class Conect_MySql {   
    
    var $obj = array ( "dbname"	=>	"clouddatacancun_db_acadanz_06102025",
                       "dbuser"		=>	"clouddatacancun_jtorres"		,
                       "dbpwd"		=>	"M0is3s2025-"		,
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
$username= $_POST['username'];
$password= $_POST['password'];



/*
$hostname = "192.250.227.13";
$user ="clouddatacancun_jtorres";
$passwd ="M0is3s2025-";*/

// evitar inyección sql

if ($stmt = $conexion->prepare('SELECT id_user,phone,password FROM Authentication WHERE phone = ?')) {

    // parámetros de enlace de la cadena s

    $stmt->bind_param('s', $_POST['username']);
    $stmt->execute();
}

//$conexion = mysqli_connect($hostname , $user , $passwd);
//$status = "Exitoso";
if ($username != "" && $password != "") 
{

    $servername = "192.250.227.13"; //set the servername
    $username = "clouddatacancun_jtorres"; //set the server username
    $password = "M0is3s2025-"; // set the server password (you must put password here if your using live server)
    $dbname = "clouddatacancun_db_acadanz_06102025"; // set the table name

    $mysqli =new mysqli($servername, $username, $password, $dbname);

    if ($mysqli->connect_errno) {
      echo "Failed to connect to MySQL: " . $mysqli->connect_error;
      exit();
    }

    $usr= $_POST['username'];
    $pwd= $_POST['password'];
    
    
    //$db=new Conect_MySql();
    $sql = "SELECT id_user 
            FROM Authentication WHERE phone = '$usr'  
                                AND password = '$pwd'";

    if ($mysqli->query($sql)) {
      echo "Alumn has been sucessfully updated.";
      
      header("Location: ../view/allresults.php");
      $mysqli->close();
      
    } else {
      return "Usuario ó Contraseña invalido: " . $sql . "<br>" . $mysqli->error;
      $mysqli->close();
    }                            
    /*$query = $db->execute($sql);
    if($query)
    {
        //echo "Se guardo correctamente";
        header("Location: ../view/allresults.php");
    }   
    else {
      return "Error: " . $sql . "<br>" . $mysqli->error;
    }*/

    // Close the connection after using it
    
    
}
else {
    echo "Introudce usuario y contraseña validos";
}


?>

