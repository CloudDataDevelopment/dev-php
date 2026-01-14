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
date_default_timezone_set('America/Mexico_City');
$date_reservation= date('Y-m-d');
//Conexión
$name = $_POST["id_class"];
$hostname = "192.250.227.13";
$user ="clouddatacancun_jtorres";
$passwd ="M0is3s2025-";
$conexion = mysqli_connect($hostname , $user , $passwd);
$status = "Exitoso";
if ($name != "") 
{
    $id_class= $_POST['id_class'];
    $id_user= $_POST['id_user'];
    $status2= $_POST['status'];
    $f_ini= $_POST['f_ini'];
    $f_fin= $_POST['f_fin'];
    
    $db=new Conect_MySql();
    $sql = "INSERT INTO Reservation(id_user,id_classname,status_pay, date_start,date_finish, created_at) VALUES('$id_user','$id_class','$status2','$f_ini','$f_fin','$date_reservation')";
    $query = $db->execute($sql);

    if($query)
    {
        //echo "Se guardo correctamente";
        header("Location: ../view/schedule.php");
        exit;
    }   
    else {
    echo "Error";
}
    
}
else {
    echo "Error";
}


?>