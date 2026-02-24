<?php
session_start();
include("config.php");
include 'include/header.php';

$sel = "SELECT * FROM games";
$result = mysqli_query($con, $sel);
?>

<br><br><br><br><br>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Games</title>
    <style>
        body {
            background-color: #121212;
            color: #f0f0f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        h1 {
            text-align: center;
            color: #00ffc8;
            font-size: 32px;
            margin-top: 20px;
        }
        h1 span {
            color: #ff0055;
        }
                .add-game-container {
            width: 95%;
            margin: 20px auto;
            text-align: right;
        }
        .btn-add {
            background-color: #00ff8c;
            color: #000;
            padding: 10px 20px;
            border: none;
            font-weight: bold;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s;
        }
        .btn-add:hover {
            background-color: #00cc70;
        }
        .table-container {
            margin: 30px auto;
            width: 95%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #1e1e1e;
            box-shadow: 0 0 10px #00000080;
        }
        th, td {
            border: 1px solid #333;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #222;
            color: #00ffc8;
            font-weight: bold;
        }
        td {
            color: #ccc;
        }
        .btn-edit, .btn-delete {
            padding: 6px 14px;
            font-weight: bold;
            border-radius: 4px;
            border: none;
            text-decoration: none;
            transition: 0.3s ease;
        }
        .btn-edit {
            background-color: #00c8ff;
            color: #000;
        }
        .btn-edit:hover {
            background-color: #00a0cc;
        }
        .btn-delete {
            background-color: #ff4d4d;
            color: #000;
        }
        .btn-delete:hover {
            background-color: #e60000;
        }
        img {
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <h1><span>M</span>anage <span>G</span>ames</h1>
       <div class="add-game-container">
        <a href="game_add.php" class="btn-add">+ Add Game</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SR. NO</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Genre</th>
                    <th>Release</th>
                    <th>Developer</th>
                    <th>Description</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                while ($row = mysqli_fetch_array($result)) {
                ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><img src="../user/<?php echo $row['image']; ?>" height="80"></td>

                        <td><?php echo $row['price']; ?></td>
                        <td><?php echo $row['genre']; ?></td>
                        <td><?php echo $row['release']; ?></td>
                        <td><?php echo $row['developer']; ?></td>
                        <td><?php echo substr($row['description'], 0, 50) . '...'; ?></td>
                        <td><a class="btn-edit" href="game_edit.php?id=<?php echo $row['id']; ?>">Edit</a></td>
                        <td><a class="btn-delete" href="game_delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure to delete this game?');">Delete</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
