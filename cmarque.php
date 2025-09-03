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
        height:540px;       

    }
    a{
        text-decoration:none;
        color: white;
    }
    .btn {
        background-color: #3f87a6;
        display:inline-block;
        padding:12px 0;
        color:black;
        width:70px;
        position:relative;
        z-index:1;
        transition: color 0.5s;
    }
    #bttn{
        margin-left:210px;
    }
    .btn a span{
        width:0;
        height:100%;
        position:absolute;
        top:0;
        left:0;
        background:#f000;
        z-index:-1;
        transition: 0.5s;
    }
    .btn a:hover span {
        width:100%;
    }
    .btn a:hover {
        color:#000;
    }
    .card{
        background-color: transparent;

    }
</style>
<body>
    <div class="container mt-5 w-50 ronded-5">
        <div class="card">
            <div class="card-header  text-center">
                <div class="card-title">
                    <h3>Ajouter une marque</h3>
                </div>
            </div>
            <div class="card-body">
                <form enctype="multipart/form-data" method="post">
                    <input type="text" name="marque" placeholder="Entrer la marque..." class="form-control my-3">
                    <input type="file" name="logo" class="form-control my-3">
                    <button id="bttn" class="btn btn-transparent my-3" name="submit"><a href=""><span></span>Submit</a></button>
                    <button class="btn btn-transparent my-3"><a href="marque.php"><span></span>Back</a></button>

                </form>
                <?php   
                    include "connect.php";
                    if(isset($_POST['submit'])){
                        extract($_POST);
                        $source = $_FILES['logo']['tmp_name'];
                        $destination = 'logos/'.$_FILES['logo']['name'];
                        move_uploaded_file($source, $destination);
                        $query = "INSERT INTO marque values(null, '$marque','$destination')";
                        mysqli_query($con, $query) or die("erreur de connexion");
                        echo "<div style='color:green'>marque ajoutee avec succès</div>";

                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>