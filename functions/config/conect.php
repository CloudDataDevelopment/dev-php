<?php
function connec t(){
     $servername = "192.250.227.13"; //set the servername
    $username = "clouddatacancun_jtorres"; //set the server username
    $password = "M0is3s2025-"; // set the server password (you must put password here if your using live server)
    $dbname = "clouddatacancun_db_acadanz_06102025"; // set the table name
$con=new mysqli($servername, $username, $password, $dbname);
if(!$con)
die("Could not connect");
}

return $con;

?>