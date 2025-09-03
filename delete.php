<?php 
    if (isset($_GET["id"])) {
        include("connect.php");
        $id = $_GET["id"];
        $query = "DELETE from voiture where id = '$id' ";
        mysqli_query($con, $query) or die('error 404');
}