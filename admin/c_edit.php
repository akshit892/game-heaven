<?php
session_start();
include("config.php");
include 'include/header.php';

if (isset($_GET['no'])) {
    $no = $_GET['no'];
    $sel = "SELECT * FROM contact WHERE no='$no'";
    $result = mysqli_query($con, $sel);
    $row = mysqli_fetch_array($result);
}

if (isset($_POST['btn_update'])) {
    $no = $_POST['no']; 
    $nm = $_POST['name'];
    $em = $_POST['email'];
    $me = $_POST['message'];

    $upd = "UPDATE contact SET name='$nm', email='$em', message='$me' WHERE no='$no'";
    $quer = mysqli_query($con, $upd);

    if ($quer) {
        echo "<script>alert('Successfully updated!'); window.location.href='c_action.php';</script>";
        exit;
    } else {
        echo "<script>alert('Update failed!');</script>";
        echo "Error: " . mysqli_error($con); // Debug
    }
}
?>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
    background-color: #191919;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

.form-container {
    background-color: #2c2c2c;
    padding: 40px;
    margin: 80px auto; /* More space from top */
    border-radius: 10px;
    max-width: 500px;
    width: 90%;
    text-align: center;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
}

h2 {
    color: #fff;
    margin-bottom: 30px;
}
h2 span { color: #fc0050; }

h4 {
    color: #fff;
    text-align: left;
    margin-bottom: 5px;
    font-size: 16px;
}

input[type="text"],
input[type="email"] {
    width: 100%;
    padding: 12px;
    background-color: #3a3a3a;
    color: #fff;
    border: 1px solid #444;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: 15px;
}

button {
    padding: 12px 30px;
    background-color: #fc0050;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 10px;
    transition: 0.3s ease;
}

button:hover {
    background-color: transparent;
    color: #fc0050;
    border: 2px solid #fc0050;
}

.btn_back {
    display: inline-block;
    margin-top: 10px;
    padding: 12px 30px;
    border-radius: 5px;
    background-color: transparent;
    color: #fc0050;
    border: 2px solid #fc0050;
    font-size: 16px;
    text-decoration: none;
    cursor: pointer;
    margin-left: 10px;
}

.btn_back:hover {
    background-color: #fc0050;
    color: white;
}
    </style>
</head>
<body>
    <div class="form-container">
        <form method="post" action="">
            <h2><u><span>E</span>DIT <span>C</span>ONTACT</u></h2>
            <h4>NAME :</h4> <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
            <h4>EMAIL :</h4> <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
            <h4>MESSAGE :</h4> <input type="text" name="message" value="<?php echo htmlspecialchars($row['message']); ?>" required>
            <input type="hidden" name="no" value="<?php echo $row['no']; ?>">
            <br>
            <button type="submit" name="btn_update">Update</button>
            <a href="c_action.php" class="btn_back">Back</a>
        </form>
    </div>
</body>
</html>

<?php include 'include/footer.php'; ?>
