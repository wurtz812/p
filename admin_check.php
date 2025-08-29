<?php
session_start();
include "connection.php";
if(!isset($_SESSION['username'])){header("Location: login.php");exit();}
$stmt=$conn->prepare("SELECT role FROM user WHERE username=?");
$stmt->bind_param("s",$_SESSION['username']);$stmt->execute();
$res=$stmt->get_result()->fetch_assoc();
if($res['role']!=='admin'){echo "<h3>Access denied!</h3>";exit();}
?>
