<?php
include '../includes/db_connection.php';
session_start();
$user_id = $_SESSION['user_id'];

if(isset($_POST['update_profile'])){

    $update_name = mysqli_real_escape_string($conn, $_POST['update_name']);
    $update_email = mysqli_real_escape_string($conn, $_POST['update_email']);


    mysqli_query($conn, "UPDATE `users` SET name='$update_name', email='$update_email' WHERE userid='$user_id' ") or die('query failed');


    $old_pass = $_POST['old_pass'];
    $update_pass = mysqli_real_escape_string($conn, md5($_POST['update_pass']));
    $new_pass = mysqli_real_escape_string($conn, md5($_POST['new_pass']));
    $confirm_pass = mysqli_real_escape_string($conn, md5($_POST['confirm_pass']));

    if(!empty($update_pass) || !empty($new_pass) || !empty($confirm_pass)){
        if($update_pass != $old_pass){
            $message[] = 'old password not matched!';
        }elseif($new_pass != $confirm_pass){
            $message[] = 'confirm  password not matched!';
        }else{
            mysqli_query($conn, "UPDATE `users` SET password='$confirm_pass' WHERE userid='$user_id' ") or die('query failed');
            $message[] = ' password updated successfully!';
        }
    }
}
?>

<?php include '../components/header.php';?>
<?php include '../components/navbar.php';?>

    <div class="update-profile">

        <?php
            $select = mysqli_query($conn, "SELECT * FROM `users` WHERE userid = '$user_id'")
            or die('query failed');
            if(mysqli_num_rows($select) > 0){
              $fetch = mysqli_fetch_assoc($select);
            }
        ?>



    <form action="" method="post" enctype="multipart/form-data">
        <div class="flex">
            <div class="inputBox">
                <span>Your name :</span>
                <input type="text" name="update_name" value="<?php echo $fetch['name']?>" 
                class="box">

                <span>Your email :</span>
                <input type="email" name="update_email" value="<?php echo $fetch['email']?>" 
                class="box">

            </div>

            <div class="inputBox">
                <input type="hidden" name="old_pass" value="<?php echo $fetch['password']?>" class="box">
                <span>old password :</span>
                <input type="password" name="update_pass" placeholder=" enter previous password" class="box">

                <span>new password :</span>
                <input type="password" name="new_pass" placeholder="enter new password" class="box">

                <span>confirm password :</span>
                <input type="password" name="confirm_pass" placeholder="confirm new password" class="box">

            </div>
        </div>
        <input type="submit" value="update profile" name="update_profile" class="btn">
        <a href="home.php" class="delete-btn"> go back</a>

        <?php
            if(isset($message)) {
                foreach($message as $message){
                    echo '<div class="mesage">'.$message.'</div>';
                }
            }
            ?>
    </form>
    </div>
<?php include '../components/footer.php';?>