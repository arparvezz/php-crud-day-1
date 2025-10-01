<?php

$connect = mysqli_connect("localhost","root","","crud");

if(!$connect){
    throw new Exception("DB not connected");
}