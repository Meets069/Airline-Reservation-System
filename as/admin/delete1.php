<?php
include('crud.php');
if(!isset($_SESSION['IS_LOGIN']))
{
    header('location:login1.php');
    die();
}
$id=mysqli_real_escape_string($conn,$_GET['id']);
if($id=='')
{
    header('location:index1.php');
    die();
}
mysqli_query($conn,"delete from student where Id='$id'");
header('location:index1.php');
die();
?>