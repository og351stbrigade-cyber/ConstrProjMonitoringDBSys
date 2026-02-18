<?php
 if(isset($_SESSION)){
    session_start();
}
if(!isset($_SESSION['csrf_token'])){
     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
 }
 
 include_once("connections/connections.php");
 $con = connection();
 
 // Check if user is admin
 if(!isset($_SESSION['Access']) || $_SESSION['Access'] !== "administrator"){
     die('Unauthorized: Admin access required');
 }
 
 if(isset($_POST['delete'])){
    // Validate CSRF token
    if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
        die('CSRF token validation failed');
    }

    $id = isset($_POST['ID']) ? $con->real_escape_string($_POST['ID']) : '';
    if($id === '') die('Invalid project ID');
    $sql = "DELETE FROM projects WHERE Project_Number = '$id'";
    $con->query($sql) or die ($con->error);
    header("Location: index.php");
    exit();
 }
?>
?>