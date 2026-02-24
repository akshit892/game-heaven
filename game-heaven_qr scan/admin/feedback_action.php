<?php
session_start();
include("config.php");
include 'include/header.php';

$sel = "SELECT * FROM feedback";
$result = mysqli_query($con, $sel);
?>

<br><br><br><br><br>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Feedback</title>
    <style>
        body {
            background-color: #191919;
            color: #fff;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            font-size: 50px;
            color: white;
            margin-bottom: 30px;
        }
        span {
            color: blue ;
        }

        .table-container {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.2);
            margin: 0 auto;
        }

        th, td {
            padding: 15px;
            text-align: center;
            font-size: 18px;
            border: 1px solid #444;
        }

        th {
            background-color: #333;
            color: #f1f1f1;
        }

        td {
            background-color: #222;
            color: #f1f1f1;
        }

        tr:nth-child(even) {
            background-color: #2b2b2b;
        }

        tr:hover {
            background-color: #444;
        }

        .btn-delete, .btn-edit {
            padding: 8px 12px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            display: inline-block;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn-delete {
            background-color: #f44336;
            border: 2px solid #d32f2f;
        }

        .btn-edit {
            background-color: #2196F3;
            border: 2px solid #0b7dda;
        }

        .btn-delete:hover {
            background-color: #d32f2f;
            transform: scale(1.05);
        }

        .btn-edit:hover {
            background-color: #0b7dda;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <h1><span>M</span>anage <span>F</span>eedback</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>SR. NO</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                while ($row = mysqli_fetch_array($result)) { ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['message']; ?></td>
                        <td><a class="btn-edit" href="feedback_edit.php?id=<?php echo $row['id']; ?>">Edit</a></td>
                        <td><a class="btn-delete" href="feedback_delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this feedback')">Delete</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
