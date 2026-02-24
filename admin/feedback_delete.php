<?php
include("config.php");
$no=$_GET['id'];
$query="delete from feedback where id='$no'";
$data=mysqli_query($con,$query);

if($data)
{
    echo "<script>alert('delete successfully...');</script>";
    "<script>window.location.href='feedback_action.php'<script>";
?>
<META HTTP-EQUIV="Refresh" CONTENT="0; URL=http://localhost/game-heaven/admin/feedback_action.php">

<?php
}
else
{
    echo "<script>alert('Failed to delete...');</script>";
}
?>