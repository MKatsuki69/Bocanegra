<?php
$server="localhost";
$user="root";
$password ="";
$database ="bocanegra";
$conn = new mysqli($server,$user,$password,$database);
if($conn->connect_error){
    echo"conexion fallida".$conn->connect_error;

}else{
    echo"";
}

?>
