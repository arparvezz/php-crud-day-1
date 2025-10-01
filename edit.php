<?php
    include_once("db.php");
    include_once("functions.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,300italic,700,700italic">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/milligram/1.4.1/milligram.css">
<style>
    input[type="checkbox"] {
        margin: 0;
    }
    .container {
        margin-top: 20px;
    }
    .mt-20{
        margin-top: 50px;
    }
    .action-btn{
        cursor: pointer;
    }
    .action-btn:hover{
        color: green;
    }
</style>
</head>
<body>
    <div class="container">
            <?php
                if(isset($_GET['id'])){
                    $id = $_GET['id'];
                }else{
                    die();
                }
                foreach(getData("SELECT * FROM tasks WHERE id='$id'") as $val):


            ?>
            <h3>Edit Task</h3>
            <form action="functions.php" method="POST">
                <input type="text" name="name" id="name" placeholder="Name" value="<?php echo $val['name']; ?>">
                <input type="text" name="description" id="description" placeholder="Description"  value="<?php echo $val['description']; ?>">
                <button type="submit" class="button">Complete Task</button>
            </form>
            <?php endforeach; ?>
        </div>
        

    
    </div>
</body>
</html>