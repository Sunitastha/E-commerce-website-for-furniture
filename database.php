<?php
session_start();
$server = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "furniturewebsite";
$port = 3306;
$con = mysqli_connect($server, $username, $password, $dbname, $port);
if(!$con)
    die("Couldn't connect to server");
$dbcr=mysqli_query($con,"Create Database if not exists traditional");
if(!$dbcr)
    die("Unable to create db");
else echo"db connected/created";
$con=mysqli_connect($server, $username, $password, $dbname, $port);
if(!$con)
{
    echo("Couldnot connect");
}

$sqlitable="CREATE TABLE  if not exists client_info_table
(Name varchar(40),Address varchar(30),Email varchar(30),Chairs int,chairs_color varchar(20),chairs_qty int,Beds int,beds_color varchar(20),beds_qty int,Sofas int,sofas_color varchar(20),sofas_qty int,Swing_chair int,swing_color varchar(20),swing_qty int,Lapdesk_table int,lapdesk_color varchar(20),lapdesk_qty int,PRIMARY KEY(Name))";
    $table=mysqli_query($con,$sqlitable);
    if (!$table)
        die("No table created");
    else
        echo("Table found");
mysqli_close($con);
?>

