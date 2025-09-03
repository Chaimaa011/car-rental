<?php
    include "connect.php";
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $query="SELECT * FROM voiture where id='$id'";
        $result= mysqli_query($con,$query);
        $voiture= mysqli_fetch_assoc($result);

    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>

<style>
    body{
        background: linear-gradient(#f000, #3f87a6);  
            height:598px;        
        }
        .btn{
            background-color:#3f87a6;
            color:white;
            
        }
        button{
            margin-left:217px;
        }
        h2{
            color:#3f87a6;
        }
</style>
<body>
<div class="container w-50 mt-2">
        <h2 class="text-capitalize text-center p-3">Modifier une voiture</h2>
        <?php  
        include 'connect.php';
        if (isset($_POST["submit"])) {
            extract($_POST);
            $source = $_FILES['image']['tmp_name'];
            $destination="images/".$_FILES['image']['name'];
            move_uploaded_file($source,$destination);
            $query = "UPDATE voiture set matricule = '$matricule' , serie = '$serie' , model = '$model', couleur = '$couleur', carburant = '$carburant',puissance='$puissance',prix='$prix',image='$destination'
            where id = '$id' ";
            mysqli_query($con, $query) or die('error 404');
        }

        ?>
        <form method="post" enctype="multipart/form-data">
            <div class="row ">
                <div class="col-6 mt-3">
                <input type="text" value="<?= $voiture['matricule']?>" class="form-control mt-3" placeholder="Matricule" name="matricule">

                </div>
                <div class="col-6 mt-3">
                <input type="text" value="<?= $voiture['serie']?>" class="form-control mt-3" placeholder="Serie" name="serie">

                </div>
            </div>
            <div class="row my-3">
                <div class="col-6">
                <input type="text" value="<?= $voiture['model']?>" class="form-control mt-3" placeholder="Model" name="model">
                </div>
                <div class="col-6">
                <input type="text" value="<?= $voiture['couleur']?>" class="form-control mt-3" placeholder="Couleur" name="couleur">
                </div>
            </div>
            <div class="row my-3">
                <div class="col-6 mt-3">
                    <input type="text" name="carburant" class="form-control" placeholder="Carburant..">            
                </div>
                <div class="col-6">
                <input type="text" value="<?= $voiture['puissance']?>" class="form-control mt-3" placeholder="Puissance" name="puissance">

                </div>
            </div>
            <div class="row my-3">
                <div class="col-6">
                <input type="text"value="<?= $voiture['prix']?>" class="form-control mt-3" placeholder="Prix" name="prix">

                </div>
                <div class="col-6">
                <input type="file" class="form-control mt-3" name="image">
                
                </div>
            </div>
            
            
            <button name="submit" class="btn btn-outline-primary my-3">Submit</button>
            <a href="voiture.php?marque_id=<?= $voiture['marque_id']?>" class="btn btn-outline-primary my-3">Cancel</a>
            
        </form>

    </div>
</body>

</html>