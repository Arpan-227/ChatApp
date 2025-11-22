<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || !isset($_FILES['img'])) exit();

$from=$_SESSION['user_id'];
$to=$_POST['to'];

$targetDir="uploads/";
$filename=time().'_'.basename($_FILES['img']['name']);
$targetFile=$targetDir.$filename;

if(move_uploaded_file($_FILES['img']['tmp_name'],$targetFile)){
    mysqli_query($db,"INSERT INTO msg(`from_id`,`to_id`,`msg`,`is_image`) VALUES('$from','$to','$targetFile',1)");
}
?>
