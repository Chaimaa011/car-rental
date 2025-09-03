<?php   
    include "connect.php";
    if (isset($_GET['marque_id'])) {
        $marque_id = $_GET['marque_id'];
        $query = "SELECT * FROM voiture where marque_id ='$marque_id'";
        $result = mysqli_query($con, $query);
        $voitures = mysqli_fetch_all($result, MYSQLI_ASSOC);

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
    body{
        background: linear-gradient(#f000, #3f87a6);  
        height:558px;        
        }
         img{
            border-radius: 15%;
            width: 300px;   
            height: 190px;   
            
        }
        #container{
            margin-top: 30px;
            margin-left:40px;
            display:grid;
            grid-template-columns:1fr 1fr 1fr;
            column-gap:10px;
            row-gap:15px;
            
        }
        .text{
            display: flex;
            align-items: center;
            flex-direction:column;
            margin-left:-100px;
        }
        a{
            text-decoration:none;
            color:white;
        }
        .btn{
            background-color: #3f87a6;

        }
        .aa{
            border-radius:5px;
            text-decoration:none;
            background-color: #3f87a6;
            color:white;
            border:none;
            

        }
        

    </style>
</head>
<body>
   <div class="container w-50 mt-5">
    <h1 class="text-center text-muted"><?=  $marque['marque']    ?></h1>
    <a href="createvoiture.php" class="btn btn-info text-light">create</a>
    <button class="btn btn-info my-3"><a href="marque.php">Back</a></button>
    <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Serie</th>
                            <th>Model</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php   foreach($voitures as $voiture):   ?>
                        <tr>
                                <td><?=  $voiture['serie']    ?></td>
                                <td><?=  $voiture['model']    ?></td>
                                <td>
                                    <a href="showv.php?id=<?= $voiture['id']  ?>"><button class="aa" class="btn btn-outline btn-primary">Show</button></a>
                                    <a href="edit.php?id=<?= $voiture['id']  ?>"><button class="aa" class="btn btn-outline btn-primary">Edit</button></a>
                                    <a onclick="return confirm('Are You Sure ?')" href="voiture.php?id=<?= $voiture['id']  ?>"><button class="aa" class="btn btn-outline btn-primary">Delete</button></a>
                                </td>
                        </tr>
                        <?php   endforeach   ?>
                    </tbody>
                </table>
    </div>
    </div>
</body>
</html>
<?php 
    if (isset($_GET["id"])) {
        include("connect.php");
        $id = $_GET["id"];
        $query = "DELETE from voiture where id = '$id' ";
        mysqli_query($con, $query) or die('error 404');
}