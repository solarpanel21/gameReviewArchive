<?php
//connect to database

$mysqli = new mysqli("127.0.0.1", "Nb7dPrhPc8", "pF3sH6MSZS", "dbNb7dPrhPc8");
if ($mysqli->connect_errno) {
   echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
   exit();
} else {
   //print("Connected to MySQL");
}
?>