<?php 
session_start(); 
if(isset($_SESSION['role']) && isset($_SESSION['id'])) { 

    include "DB_connection.php";
    include "app/model/User.php";

    
    if(!isset($_GET['id'])){
        header("location: user.php"); 
        exit(); 
    }
    
    $id = $_GET['id'];
    $user = get_user_by_id($conn, $id);

    if($user == 0){
 
        $em = "User not found or ID is invalid";
        header("location: user.php?error=" . urlencode($em)); 
        exit(); 
    }
    
    $data = array($id, "employee"); 
    
    delete_user($conn, $data);
    
    $sm = "User deleted successfully"; 
    header("location: user.php?success=" . urlencode($sm)); 
    exit();
    
} else { 
    $em = "First login"; 
    header("location: login.php?error=" . urlencode($em)); 
    exit(); 
} 
?>