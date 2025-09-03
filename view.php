<?php   
    if(isset($_GET['id'])){
        include "connect.php";
        $id = $_GET['id'];
        $query = "SELECT * from voiture where id = '$id' ";
        $result = mysqli_query($con, $query) or die(mysqli_error($con));
        $vtr = mysqli_fetch_assoc($result);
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
        img{
            width: 350px;
            height: 300px;
            border-radius: 10%;
            margin: 10px;
        }
        #div{
            height:400px;
        }
        .a{
            margin-left:380px;
            margin-top:-280px;
        }
        #b{
            margin-top:80px;
        }
    </style>
</head>
<body>
<div class="container w-50 mt-2" id="div">
        <div class="card">
            <div class="card-header text-center text-bg-success">
                <div class="card-title">
                <h5><i>La serie : </i>   <?=   $vtr['serie']    ?>  </h5>
                </div>
            </div>
            <div class="card-body">
                <div><img src="<?= $vtr['image']  ?>" alt="<?= $vtr['image']  ?>" ></div>
                <div class="a">
                    <h5><i>Le model : </i><?=  $vtr['model']    ?></h5>
                    <h5><i>Le Carburant : </i><?=  $vtr['carburant'] ?></h5>
                    <h5><i>La Puissance : </i><?=  $vtr['puissance'] ?></h5>
                    <h5><i>La couleur :   </i><?=  $vtr['couleur']   ?></h5>
                    <h5><i>Le prix :      </i><?=  $vtr['prix']    ?>£</h5>
                </div>
                <div id="b" class="text-center"><a href="voiture.php" class="btn btn-outline-success">Back</a></div>
            </div>
        </div>
</body>
</html>