<?php
$hostname='wp.kongu.edu';
$username='24csee16';
$password='24csee16';
$database='24csee16';
$conn=mysqli_connect($hostname,$username,$password,$database);
if($conn){
    echo"Connection successful";
}
else{
    die(mysqli_error($conn));
}
?>