<?php
include("config.php");
$no=$_GET['no'];
$query="delete from user where id='$no'";
$data=mysqli_query($con,$query);

if($data)
{
    echo "<script>alert('delete successfully...');</script>";
    "<script>window.location.href='user_action.php'<script>";
?>
<META HTTP-EQUIV="Refresh" CONTENT="0; URL=http://localhost/game-heaven/admin/user_action.php">

<?php
}
else
{
    echo "<script>alert('Failed to delete...');</script>";
}
?>