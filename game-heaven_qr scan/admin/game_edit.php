<?php
session_start();
include("config.php");
include 'include/header.php';

// Get game details if editing
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sel = "SELECT * FROM games WHERE id='$id'";
    $result = mysqli_query($con, $sel);
    $row = mysqli_fetch_array($result);
}

// Update the game
if (isset($_POST['update_game'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $image = $_POST['image'];
    $price = $_POST['price'];
    $genre = $_POST['genre'];
    $release = $_POST['release'];
    $developer = $_POST['developer'];
    $description = $_POST['description'];

    $upd = "UPDATE games SET 
    title='$title',
    image='$image',
    price='$price',
    genre='$genre',
    `release`='$release',
    developer='$developer',
    description='$description'
    WHERE id='$id'";


    $quer = mysqli_query($con, $upd);

    if ($quer) {
        echo "<script>alert('Game updated successfully!'); window.location.href='game_action.php';</script>";
        exit;
    } else {
       echo "Update failed: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Game</title>
    <link rel="stylesheet" href="admin_game_edit.css"> <!-- You can create this CSS or use inline -->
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
    max-width: 600px;
    margin: 60px auto;
    padding: 30px;
    background-color: #1e1e1e;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.2);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #00e0ff;
    font-size: 28px;
}

input[type="text"],
textarea {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    margin-bottom: 15px;
    background-color: #2a2a2a;
    border: 1px solid #00c0ff;
    border-radius: 8px;
    color: #ffffff;
    font-size: 16px;
}

textarea {
    height: 100px;
}

button[type="submit"] {
    background-color: #0c6dfeff;
    color: #fff;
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
    <h2>Edit <span>Game</span></h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Title:</label>
        <input type="text" name="title" value="<?php echo $row['title']; ?>" required>

        <label>Image Path:</label>
        <input type="text" name="image" value="<?php echo $row['image']; ?>" required>

        <label>Price:</label>
        <input type="text" name="price" value="<?php echo $row['price']; ?>" required>

        <label>Genre:</label>
        <input type="text" name="genre" value="<?php echo $row['genre']; ?>">

        <label>Release Year:</label>
        <input type="text" name="release" value="<?php echo $row['release']; ?>">

        <label>Developer:</label>
        <input type="text" name="developer" value="<?php echo $row['developer']; ?>">

        <label>Description:</label>
        <textarea name="description"><?php echo $row['description']; ?></textarea>

        <br>
        <button type="submit" name="update_game">Update</button>
        <a href="game_action.php" class="btn_back">Back</a>
    </form>
</div>
</body>
</html>
