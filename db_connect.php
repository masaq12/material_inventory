<?php 

$conn= new mysqli('localhost','root','','material_inventory')or die("Could not connect to mysql".mysqli_error($con));
mysqli_set_charset( $conn, 'utf8');
