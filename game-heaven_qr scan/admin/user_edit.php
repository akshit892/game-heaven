<?php
session_start();
include("config.php");

if (isset($_GET['no'])) {
    $id = $_GET['no'];
    $sel = "SELECT * FROM user WHERE id='$id'";
    $result = mysqli_query($con, $sel);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('User not found'); window.location.href='user_action.php';</script>";
        exit;
    }
}

if (isset($_POST['btn_update'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $upd = "UPDATE user SET username='$username', email='$email', password='$password' WHERE id='$id'";
    $quer = mysqli_query($con, $upd);

    if ($quer) {
        echo "<script>alert('Successfully updated!'); window.location.href='user_action.php';</script>";
        exit;
    } else {
        echo "<script>alert('Update failed!');</script>";
    }
}
?>

<?php include 'include/header.php'; ?>
<style>
    body {
        background-color: #121212;
        font-family: Arial, sans-serif;
        color: #fff;
    }
    .form-container {
        max-width: 500px;
        margin: 80px auto;
        background: #1e1e1e;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px #000;
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    h4 {
        margin-bottom: 15px;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 5px;
        margin-top: 5px;
        background: #2c2c2c;
        color: white;
    }
    button, .btn_back {
        padding: 10px 20px;
        margin-top: 15px;
        border: none;
        border-radius: 5px;
        background: #4CAF50;
        color: white;
        cursor: pointer;
        text-decoration: none;
    }
    .btn_back {
        background-color: #f44336;
        display: inline-block;
        text-align: center;
    }
</style>

<div class="form-container">
    <form method="post">
        <h2>Edit User Details</h2>

        <h4>USERNAME:
            <input type="text" name="username" value="<?php echo isset($row['username']) ? $row['username'] : ''; ?>" required>
        </h4>

        <h4>EMAIL:
            <input type="email" name="email" value="<?php echo isset($row['email']) ? $row['email'] : ''; ?>" required>
        </h4>

        <h4>PASSWORD:
            <input type="password" name="password" value="<?php echo isset($row['password']) ? $row['password'] : ''; ?>" required>
        </h4>

        <input type="hidden" name="id" value="<?php echo isset($row['id']) ? $row['id'] : ''; ?>">

        <button type="submit" name="btn_update">Update</button>
        <a href="user_action.php" class="btn_back">Back</a>
    </form>
</div>
<br><br><br>
