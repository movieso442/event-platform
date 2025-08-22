<?php

include '../../includes/db_connection.php';
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
    header('location:login.php');
}


if(isset($_GET['logout'])){
    unset($user_id);
    session_destroy();
    header('location:login.php');
}
?>

<?php include '../../components/header.php';?>
<?php include '../../components/navbar.php';?>

    <div class="containers">
    <div class="profile">
    <?php
    $select = mysqli_query($conn, "SELECT * FROM `users` WHERE userid = '$user_id'")
    or die('query failed');
    if(mysqli_num_rows($select) > 0){
        $fetch = mysqli_fetch_assoc($select);
    }
     ?>
      <li> <?php echo $fetch['name']; echo ' you are welcome to our page';?></li>
      <a href="../update_profile.php" class="btn">update profle</a>
      <a href="../../index.php?logout=<?php echo $user_id; ?>" class="delete-btn">logout</a>
    <p>new <a href="../login.php">login</a> or <a href="../register.php">register</a></p>
    </div>
    </div>

<?php include '../../components/footer.php';?>