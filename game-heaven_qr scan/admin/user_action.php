<?php
session_start();
include("config.php");
$sel = "SELECT * FROM user";
$result = mysqli_query($con, $sel);
include 'include/header.php';
?>
<br><br><br><br><br>

<!DOCTYPE html>
<html>
<head>
    <title>Manage User</title>
    <style>
        :root {
            --epic-bg: #18181c;
            --epic-bg-dark: #121212;
            --epic-card: #23232b;
            --epic-text: #fff;
            --epic-text-secondary: #b0b3c6;
            --epic-accent: #339af0;
            --epic-accent-hover: #1c7ed6;
            --epic-danger: #ff1744;
            --epic-success: #51cf66;
            --epic-border: #23232b;
        }

        body {
            background-color: var(--epic-bg-dark);
            color: var(--epic-text);
            font-family: Arial, sans-serif;
        }

        h1 {
            text-align: center;
            font-size: 2.5rem;
            color: var(--epic-text);
        }

        h1 span {
            color: var(--epic-accent);
        }

        table {
            border-collapse: collapse;
            width: 90%;
            background-color: var(--epic-card);
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
        }

        table th, table td {
            padding: 14px 10px;
            text-align: center;
            font-size: 1.1rem;
            border-bottom: 1px solid var(--epic-border);
        }

        table tr:nth-child(even) {
            background: var(--epic-bg-dark);
        }

        table tr:hover {
            background: var(--epic-bg);
        }

        .btn-edit, .btn-delete {
            padding: 8px 16px;
            font-size: 1rem;
            border-radius: 4px;
            color: #fff;
            text-decoration: none;
            margin: 2px;
            display: inline-block;
            transition: background 0.2s, transform 0.2s;
        }

        .btn-edit {
            background: var(--epic-success);
        }

        .btn-edit:hover {
            background: #38d9a9;
            transform: scale(1.05);
        }

        .btn-delete {
            background: var(--epic-danger);
        }

        .btn-delete:hover {
            background: var(--epic-accent-hover);
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <h1><span>M</span>anage <span>U</span>ser <span>D</span>etails</h1>
    <center>
        <table>
            <tr>
                <th>SR.NO</th>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>EDIT</th>
                <th>DELETE</th>
            </tr>
            <?php
            while($row = mysqli_fetch_array($result)) {
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['password']; ?></td>
                <td><a class="btn-edit" href="User_Edit.php?no=<?php echo $row['id']; ?>">EDIT</a></td>
                <td><a class="btn-delete" href="User_Delete.php?no=<?php echo $row['id']; ?>">DELETE</a></td>
            </tr>
            <?php
            }
            ?>
        </table>
    </center>
    <br><br><br><br><br>
</body>
</html>
