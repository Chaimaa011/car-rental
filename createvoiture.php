<?php  
    include "connect.php";
    $query ="SELECT * from marque";
    $result = mysqli_query($con,$query) or die("Erreur de connection"); 
    $marques = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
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
        height:558px;       
    }
    
    a{
        text-decoration:none;
        color:white;
    }
    
    .btn a:hover{
        color:#3f87a6;
    }
    h2{
        color:#3f87a6;
    }
    
</style>
<body>
    <div class="container w-50 mt-5">
        <h2 class="text-capitalize text-bg-transparent p-3 text-center ">Ajouter une voiture</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="row ">
                <div class="col-6 mt-3">
                    <select name="marque_id" id="" class="form-select"  onchange="return submit()">
                        <option value="-1">Select Marque</option>
                    <?php  foreach($marques as $marque):  ?>
                    <option 
                    <?php   if(isset($_POST['marque_id']) && $_POST['marque_id']==$marque['id'] ) echo'selected'   ?>
                        value="<?= $marque['id'] ?>"><?= $marque['marque'] ?></option>
                    <?php endforeach ?>
                    </select>
                </div>
                <div class="col-6 ">
                    <input type="text" class="form-control mt-3" placeholder="Matricule" name="matricule">
                </div>
            </div>
            <div class="row my-3">
                <div class="col-6">
                <input type="text" class="form-control mt-3" placeholder="Serie" name="serie">
                </div>
                <div class="col-6">
                <input type="text" class="form-control mt-3" placeholder="Model" name="model">
                </div>
            </div>
            <div class="row my-3">
                <div class="col-6">
                    <input type="text" class="form-control mt-3" placeholder="Couleur" name="couleur">
                </div>
                <div class="col-6 mt-3">
                <input type="text" name="carburant" class="form-control" placeholder="Carburant">
                </div>
            </div>
            <div class="row my-3">
                <div class="col-6">
                    <input type="text" class="form-control mt-3" placeholder="Puissance" name="puissance">
                </div>
                <div class="col-6">
                    <input type="text" class="form-control mt-3" placeholder="Prix" name="prix">
                </div>
            </div>
            <div class="row my-3">
                <div class="col-12">
                    <input type="file" class="form-control mt-3" name="image">
                </div>
            <button class="btn btn-outline-info my-3 text-light" name="submit">Submit</button>
            <button class="btn btn-outline-info text-light my-2 "><a href="marque.php" >Back</a></button>

        </form>

    </div>
</body>
</html>
<?php  
    
    
    if (isset($_POST['submit'])) {
        extract($_POST);
        $source = $_FILES['image']['tmp_name'];
        $destination = "images/".$_FILES['image']['name'];
        move_uploaded_file($source,$destination); 
        $query = "INSERT into voiture values (null,'$matricule','$serie','$model','$couleur','$carburant','$puissance','$prix','$destination','$marque_id')";
        mysqli_query($con,$query) or die("Erreur de requete");
        echo "<div style='color:blue'>Voiture ajouter avec succes";
    }
?>