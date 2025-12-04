<?php 
session_start(); 
if(isset($_SESSION['role']) && isset($_SESSION['id'])) { 
    // Include necessary files
    include "DB_connection.php";
    include "app/model/User.php";
    
    // Fetch all users
    $users = get_all_users($conn); 
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<input type="checkbox" id="checkbox">
<?php include "inc/header.php" ?>
<div class="body">
<?php include "inc/nav.php" ?>
<section class="section-1">
<h4 class="title">Manage users <a href="add-user.php">Add user</a></h4>

    <?php if (isset($_GET['success'])) { ?>
<div class="success" role="alert">
<?php 
    echo htmlspecialchars(stripslashes($_GET['success']));
?>
</div>
<?php } ?> 
    <?php if (is_array($users) && count($users) > 0) { ?>
<table class="main-table ">
<tr>
 <th>#</th>
  <th>Full name</th>
<th>Username</th>
<th>Role</th>
<th>Action</th>
 </tr>
<?php $i = 0; foreach ($users as $user) { ?>
<tr>
 <td><?= ++$i ?></td>
 <td><?= htmlspecialchars($user['full_name']) ?></td>
 <td><?= htmlspecialchars($user['username']) ?></td>
 <td><?= htmlspecialchars($user['role']) ?></td>
 <td>
 <a href="edit-user.php?id=<?= $user['id'] ?>" class="edit-btn">Edit</a>
 <a href="delete-user.php?id=<?= $user['id'] ?>" class="delete-btn">Delete</a>
 </td>
 </tr> 
  <?php } ?>
 </table>
 <?php } else { ?>
 <h3>No users found.</h3>
 <?php } ?>
</section>
</div>
<script type="text/javascript">
 var active = document.querySelector("#navList li:nth-child(2)");
 active.classList.add("active"); 
</script>
</body>
</html>
<?php 
} else { 
 $em = "First login"; 
 header("location: login.php?error=" . urlencode($em)); 
 exit(); 
} 

?>
