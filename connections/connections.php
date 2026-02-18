<?php
error_reporting(E_ALL);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

    function connection(){

        $host = "localhost";
        $username = "root";
        $password = "Teamog351bde";
        $database = "construction_projects";

        $con = new mysqli($host, $username, $password, $database);

        if($con->connect_error){

            echo $con->connect_error;
            
        }else{

            return $con;

        }

    }



    //    function connection(){

//    $host = "sql112.infinityfree.com";
//    $dbname = "if0_41003264_ConstructionProjectsDBSystem"; 
//    $username = "if0_41003264";
//    $password = "7xKrWNkEJhjRslI";

//    try {
//       $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

//    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//    echo "Connection successful!";

//    catch (PDOException $e) {
//       echo "Connection failed:" . $e->getMessage();
//    }

//}
?>
