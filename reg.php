<?php
include 'temp/bd.php';
$fio=$_POST['fio'];
$login=$_POST['login'];
$password=$_POST['password'];
$email=$_POST['email'];
$tel=$_POST['tel'];
$sql="INSERT INTO `user`(`login`, `password`, `email`, `tel`, `role`, `fio`) VALUES
 ('$login','$password','$email','$tel','Клиент','$fio')";
$res=$mysqli->query($sql);
header('Location: formavto.php');
?>
