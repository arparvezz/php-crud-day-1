<?php

require_once('db.php');



function getData($q){
    global $connect;
    $query = mysqli_query($connect,$q);
    $result = [];
    while($row = mysqli_fetch_assoc($query)){
        $result[] = $row;
    }
    return $result;
}


function postData($name,$description){
    global $connect;

    // added support for special characters
    $fname = mysqli_real_escape_string($connect,$name);
    $fdescription = mysqli_real_escape_string($connect,$description);
    $q = "INSERT INTO tasks(`name`,`description`) VALUES('$fname','$fdescription')";
    try{
        mysqli_query($connect,$q);
    }catch(Exception $e){
        $_POST['error_msg'] = $e->getMessage();
    }

    header("location: index.php");
}

function deleteData($id){
    global $connect;
    $q = "DELETE FROM tasks WHERE id = '$id'";
    mysqli_query($connect,$q);

    header("location: index.php");
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $description = $_POST["description"];

    postData($name,$description);

}


if(isset($_GET['type']) && $_GET['type'] == 'delete'){
    deleteData($_GET['id']);
}

