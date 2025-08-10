<?php
session_start();
$Servername="localhost";
$Username="root";
$Password="";
$database="exceltest";

//create connection
$conn = new mysqli($Servername,$Username,$Password,$database);

//check connection
if($conn->connect_error)
{
    die("Connection failed : " . $conn->connect_error);
}
echo "Connected successfully";

?>