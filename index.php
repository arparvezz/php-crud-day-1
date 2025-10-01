<?php
    include_once("functions.php");

    if(isset($_POST['error_msg'])){
        echo $_POST['error_msg'];
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODO List - php</title>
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
        <h3>Task List</h3>

        <table>
            <thead>
                <tr>
                    <td>Id</td>
                    <td>Name</td>
                    <td>Description</td>
                    <td>Action</td>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach(getData("SELECT * FROM tasks") as $val):
                ?>
                <tr>
                    <td><?php echo $val['id']; ?></td>
                    <td><?php echo $val['name']; ?></td>
                    <td><?php echo $val['description']; ?></td>
                    <td><a href="edit.php?id=<?php echo $val['id'];?>&type=edit" class="action-btn">Edit</a> | <a  href="functions.php?id=<?php echo $val['id'];?>&type=delete"  class="action-btn">Delete</a></td>
                </tr>
                <?php
                    endforeach;
                ?>

            </tbody>
        </table> 

        <hr>

        <div>
            <h3>Add New Task</h3>
            <form action="functions.php" method="POST">
                <input type="text" name="name" id="name" placeholder="Name">
                <input type="text" name="description" id="description" placeholder="Description">
                <button type="submit" class="button">Add new Task</button>
            </form>
        </div>
        

    
    </div>
</body>
</html>