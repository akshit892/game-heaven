<?php
session_start();
include("config.php");
include 'include/header.php';

if (isset($_POST['add_game'])) {
    $title = $_POST['title'];
    $price = $_POST['price'];
    $genre = $_POST['genre'];
    $release = $_POST['release'];
    $developer = $_POST['developer'];
    $description = $_POST['description'];

    if (!empty($_POST['image_name'])) {
        $image_name = $_POST['image_name'];
        $source_path = "upload/" . $image_name;
        $destination_folder = "../user/images/games/";
        $final_path = "images/games/" . $image_name;

        if (file_exists($source_path) && is_file($source_path)) {
            if (!file_exists($destination_folder)) {
                mkdir($destination_folder, 0777, true); // create folder if not exists
            }

            if (copy($source_path, $destination_folder . $image_name)) {
                $query = "INSERT INTO games (title, image, price, genre, `release`, developer, description)
                          VALUES ('$title', '$final_path', '$price', '$genre', '$release', '$developer', '$description')";

                if (mysqli_query($con, $query)) {
                    echo "<script>alert('Game added successfully!'); window.location.href='game_action.php';</script>";
                } else {
                    echo "<script>alert('Database error: " . mysqli_error($con) . "');</script>";
                }
            } else {
                echo "<script>alert('Failed to copy image to user folder.');</script>";
            }
        } else {
            echo "<script>alert('Selected image not found in upload folder.');</script>";
        }
    } else {
        echo "<script>alert('No image selected.');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Add New Game</title>
    <style>
        body {
            background-color: #121212;
            color: #fff;
            font-family: Arial, sans-serif;
        }
        .form-container {
            width: 500px;
            margin: 60px auto;
            padding: 30px;
            background: #1e1e1e;
            border-radius: 10px;
            box-shadow: 0 0 10px #00f0f0;
        }
        h2 {
            text-align: center;
            color: #00ccff;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            border: none;
            background-color: #2c2c2c;
            color: #fff;
        }
        input[type="submit"] {
            background-color: #00ccff;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #00aacc;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add New Game</h2>
        <form method="POST">
            <label>Title</label>
            <input type="text" name="title" required>

            <label>Image (choose from 'upload/' folder)</label>
            <select name="image_name" required>
                <option value="">-- Select Image --</option>
                <?php
                $folder = "upload/";
                if (is_dir($folder)) {
                    $images = array_diff(scandir($folder), array('.', '..'));
                    foreach ($images as $img) {
                        if (is_file($folder . $img)) {
                            echo "<option value='$img'>$img</option>";
                        }
                    }
                }
                ?>
            </select>

            <label>Price</label>
            <input type="text" name="price" required>

            <label>Genre</label>
            <input type="text" name="genre">

            <label>Release Year</label>
            <input type="text" name="release">

            <label>Developer</label>
            <input type="text" name="developer">

            <label>Description</label>
            <textarea name="description" rows="4"></textarea>

            <input type="submit" name="add_game" value="Add Game">
        </form>
    </div>
</body>
</html>
