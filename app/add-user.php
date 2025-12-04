<?php
session_start(); 
if(isset($_SESSION['role']) && isset($_SESSION['id'])) {  
    if (isset($_POST['user_name']) && isset($_POST['password']) && isset($_POST['full_name'])){ 
        include "../DB_connection.php";   
        function validate_input($data) {         
            $data = trim($data);         
            $data = stripslashes($data);         
            $data = htmlspecialchars($data);         
            return $data;     
        }      
        
        $user_name = validate_input($_POST['user_name']);     
        $password = validate_input($_POST['password']); 
        $full_name = validate_input($_POST['full_name']); 
        
        if (empty($user_name)) {   
            $em = "Username is required";   
            header("location: ../add-user.php?error=$em");   
            exit();  
        } else if (empty($password)) {   
            $em = "Password is required";   
            header("location: ../add-user.php?error=$em");   
            exit();  
        } else if (empty($full_name)) {   
            $em = "full name is required";   
            header("location: ../add-user.php?error=$em");   
            exit();            
} else {
    include "model/User.php";
    $password =password_hash($password,PASSWORD_DEFAULT);

    $data = array($full_name, $user_name, $password,"employee");
    if (insert_user($conn, $data)) {
        $sm = "User added successfully";
        header("location: ../add-user.php?success=$sm");
        exit();
         }
}
 }
  }