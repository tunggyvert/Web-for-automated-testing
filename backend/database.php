<?php
 $host = "localhost";
 $username ="168DB13";
 $password ="BVt7PWGF";
 $dbname ="168DB_13";

 $conn = new mysqli($host,$username,$password,$dbname);

if($conn->connect_error){
    die("Connect failed: " . $conn->connect_error);
}
?>