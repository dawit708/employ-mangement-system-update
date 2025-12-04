<?php
session_start();

if(isset($_SESSION['role']) && isset($_SESSION['id'])) {  

    if ($_SESSION['role'] != 'admin') {
        header("Location: ../create_task.php?error=" . urlencode("Only admin can create tasks"));
        exit();
    }

    if (isset($_POST['title']) && isset($_POST['description']) && isset($_POST['assigned_to'])) {

        include "../DB_connection.php";  

        function validate_input($data) {        
            return htmlspecialchars(stripslashes(trim($data)));
        }      

        $title = validate_input($_POST['title']);    
        $description = validate_input($_POST['description']);
        $assigned_to = validate_input($_POST['assigned_to']);

        if (empty($title)) {  
            $em = "Title is required";  
        } 
        else if (empty($description )) {  
            $em = "Description is required";  
        } 
        else if (empty($assigned_to)) {  
            $em = "Assigned to is required";  
        }

        if (isset($em)) {
            header("Location: ../create_task.php?error=" . urlencode($em));
            exit();        
        }

        include "model/Task.php";
        $data = array($title, $description, $assigned_to);

        insert_tasker($conn, $data);

        header("Location: ../create_task.php?success=" . urlencode("Task added successfully"));
        exit();

    } else {
        header("Location: ../create_task.php?error=" . urlencode("All fields are required"));
        exit();  
    }
    if ($stmt->execute()) {
    echo "Task added successfully";
} else {
    echo "Error inserting task: " . $stmt->error;
}


} else {
    header("Location: ../create_task.php?error=" . urlencode("Please login first"));
    exit();  
}
?>
