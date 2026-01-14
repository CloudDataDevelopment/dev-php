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
$date_payment = date('Y-m-d');
$hour = date('H:i:s');
$status = "PAGADO";
$uuid = "XXXXXXXXX";
$user_payment = $_GET['id'];
$reservation_payment = $_GET['reserv'];
$amount = "700";
$tag = "pago_manual";

//Conexión
$hostname = "192.250.227.13";
$user ="clouddatacancun_jtorres";
$passwd ="M0is3s2025-";
$conexion = mysqli_connect($hostname , $user , $passwd);


//$iduser = $_POST['id_user'];



    if ($user_payment!="")   
    {
        $db=new Conect_MySql();
        $sql = "INSERT INTO Payment(date_payment,hour_payment,status_payment,uuid,id_user,reservation_payment,amount,tag) 
                VALUES('$date_payment','$hour','$status','$uuid','$user_payment','$reservation_payment','$amount','$tag')";
        $query = $db->execute($sql);

        $db_update=new Conect_MySql();
        $sql_update = "UPDATE Reservation SET status_pay='".$status."' WHERE id_reservation='".$reservation_payment."'";
        $query_update = $db->execute($sql_update);
        if($query)
        {
            //echo "Se guardo correctamente";             name='".$name."', lastname1='".$lastname1."', lastname2='".$lastname2."', phone='".$phone.", email='".$email."' WHERE id_user='".$id."'";
            header("Location: " . $_SERVER["HTTP_REFERER"]);
        }  
    }
    else {
            echo "Error";
    }




?>