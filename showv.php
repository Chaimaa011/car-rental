<?php

if (isset($_GET['id'])) {
    include "connect.php";
    $id = $_GET['id'];
    $query = "SELECT * from voiture where id = '$id' ";
    $result = mysqli_query($con, $query) or die(mysqli_error($con));
    $vtr = mysqli_fetch_assoc($result);
    $marque_id = $vtr['marque_id'];
    $query2 = "SELECT * FROM marque WHERE id = '$marque_id'";
    $result2 = mysqli_query($con, $query2);
    $marque = mysqli_fetch_assoc($result2);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        img {
            width: 450px;
            height: 300px;
            border-radius: 10%;
            margin: 10px;
            float: right;
            margin-right: 100px
        }

        #div {
            height: 400px;
        }

        .a {
            float: left;
            margin-left: 10px;
        }

        #b {
            float: left;
            margin-top: 300px;
            margin-left: -100px;
        }
        

        body {
            background: linear-gradient(#f000, #3f87a6);  
            height: 557px;
        }

        .card {
            background: linear-gradient(#f000, #3f87a6);  
        }
    </style>
</head>

<body>
    <div class="container w-75 mt-5" id="div">
        <div class="card">
            <div class="card-header text-center ">
                <div class="card-title">
                    <h3><?= $marque["marque"] ?> </h3>
                </div>
            </div>
            <div class="card-body">
                <div><img src="<?= $vtr['image']  ?>" alt="<?= $vtr['image']  ?>"></div>
                <div class="a">
                    <h4>Le model :     </h4><i><?= $vtr['model']    ?> </i>
                    <h4>Le Carburant : </h4><i><?= $vtr['carburant'] ?></i>
                    <h4>La Puissance : </h4><i><?= $vtr['puissance'] ?></i>
                    <h4>La couleur :   </h4><i><?= $vtr['couleur']   ?></i>
                    <h4>Le prix :      </h4><i><?= $vtr['prix']    ?>£ </i>
                </div>
                <div id="b" class="text-center"><a href="voiture.php?marque_id=<?= $vtr['marque_id'] ?>" class="btn btn-outline-primary my-3">Back</a></div>
                </div>
            </div>
        </div>
</body>

</html>
<?php
include "connect.php";
$query = "SELECT * FROM marque";
$result = mysqli_query($con, $query) or die(mysqli_error($con));
$marques = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>
