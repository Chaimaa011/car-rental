<?php   
    include "connect.php";
    $query = "SELECT * FROM marque";
    $result = mysqli_query($con, $query) or die(mysqli_error($con));
    $marques = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>
        body{
            background: linear-gradient(#f000, #3f87a6);       
        }
        
        img{
            border-radius: 15%;
            width: 300px;   
            height: 190px;   
            
        }
        #contain{
            margin-top: 30px;
            margin-left:-220px;
            display:grid;
            grid-template-columns:1fr 1fr 1fr;
            column-gap:10px;
            row-gap:15px;
            
        }
        .text{
            display: flex;
            align-items: center;
            flex-direction:column;
            margin-left:-5px;
        }
        a{
            text-decoration:none;
            color:white;
        }
        #btn{
            margin-left:250px;
            background-color: #3f87a6;
        }
        #b{
            border:none;
        }
        #bbt{
            margin-left:257px;
            margin-top:290px;
            background-color: #3f87a6;

        }
        
    </style>
</head>
<body>
    <div class="container w-50 mt-3">
    <button id="btn" class="btn btn-primary mt-5"><a href="cmarque.php">Create</a></button>
    <button id="bbt" class="btn btn-primary my-3"><a href="home.php">Back</a></button>

    <div id="contain">
        <?php   foreach($marques as $marque):  ?>
            <div>
            <a id="b" href="voiture.php?marque_id=<?= $marque['id'] ?> " class="btn btn-outline-light   " >
                <img src="<?= $marque['logo']  ?>" alt="<?= $marque['logo']  ?>">
            </a>
                <div class="text">
                    <h4><?=   $marque['marque']   ?></h4>
                </div>
            </div>
        <?php   endforeach   ?>
    </div>
    </div>
</body>
</html>