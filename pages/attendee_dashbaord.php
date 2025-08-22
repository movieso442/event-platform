<?php
// pages/profile.php
// Include the database connection file
include '../includes/db_connection.php';

session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};
// Check if the user is logged in.
// If not, redirect them to the login page.
if (!isset($user_id)) {
    header('Location: login.php');
    exit();
}





$select_user = mysqli_query($conn, "SELECT * FROM `users` WHERE userid = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select_user) > 0){
         $fetch_user = mysqli_fetch_assoc($select_user);
      };

// Include the HTML header
include_once '../components/header.php';
?>

<div class="profile-container">

    <header class="profile-header">
        <div class="profile-picture-container">
            <img src="https://via.placeholder.com/150.png" alt="Profile Picture" class="profile-picture">
            <button class="change-photo-btn">Change Photo</button>
        </div>
        <h1 class="full-name"><?php echo htmlspecialchars($fetch_user['name'] ?? 'N/A'); ?></h1>
        
        <span class="role"><?php echo htmlspecialchars($fetch_user['role'] ?? 'N/A'); ?></span>
    </header>

    <main class="profile-main-content">
        
        <section class="profile-section personal-info">
            <h2>Personal Information</h2>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" value="<?php echo htmlspecialchars($fetch_user['email'] ?? 'N/A'); ?>" readonly>
            </div>
            </section>

        </main>
</div>

<link rel="stylesheet" href="../assets/css/style.css">

<?php
// Include the HTML footer
include_once '../components/footer.php';
?>