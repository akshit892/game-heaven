<?php
session_start();
include("config.php");
include 'include/header.php';

// Fetching for edit (if coming from edit page)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sel = "SELECT * FROM feedback WHERE id='$id'";
    $result = mysqli_query($con, $sel);
    $row = mysqli_fetch_array($result);
}

// Updating feedback
if (isset($_POST['update_feedback'])) {
    $id = $_POST['id']; 
    $name = $_POST['username'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $upd = "UPDATE feedback SET name='$name', email='$email', message='$message' WHERE id='$id'";
    $quer = mysqli_query($con, $upd);

    if ($quer) {
        echo "<script>alert('Feedback updated successfully!'); window.location.href='feedback_action.php';</script>";
        exit;
    } else {
        echo "<script>alert('Update failed!');</script>";
    }
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Edit Feedback</title>
    <link rel="stylesheet" href="feedback_form.css"> <!-- Use your CSS file -->
</head>
<style>
body {
    background-color: #121212;
    font-family: Arial, sans-serif;
    color: #fff;
    margin: 0;
    padding: 0;
}

.form-container {
    max-width: 500px;
    margin: 80px auto;
    padding: 30px;
    background-color: #1e1e1e;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.2);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #0080ffff;
    font-size: 28px;
}

h2 span {
    color: #ffffff;
}

h4 {
    margin-top: 15px;
    font-weight: normal;
}

input[type="text"],
input[type="email"],
textarea {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 15px;
    background-color: #2a2a2a;
    border: 1px solid #0062ffff;
    border-radius: 8px;
    color: #ffffff;
    font-size: 16px;
    resize: vertical;
}

textarea {
    height: 100px;
}

button[type="submit"] {
    background-color: #0c6dfeff;
    color: #000;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 8px;
    transition: 0.3s;
}

button[type="submit"]:hover {
    background-color: #00cfcf;
}

a.btn_back {
    display: inline-block;
    margin-left: 10px;
    background-color: #444;
    color: #fff;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 8px;
    transition: 0.3s;
}

a.btn_back:hover {
    background-color: #666;
}
</style>
<body>
<div class="form-container">
    <h2>Edit <span>Feedback</span></h2>
<form  method="POST">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <h4>NAME:</h4>
    <input type="text" name="username" value="<?php echo $row['name']; ?>" required>

    <h4>EMAIL:</h4>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

    <h4>MESSAGE:</h4>
    <textarea name="message" required><?php echo $row['message']; ?></textarea>

    <br>
    <button type="submit" name="update_feedback">Update</button>
    <a href="feedback_action.php" class="btn_back">Back</a>
</form>
</div>
</body>
</html>
