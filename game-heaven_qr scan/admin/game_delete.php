<?php
include("config.php");
$no=$_GET['id'];
$query="delete from games where id='$no'";
$data=mysqli_query($con,$query);

if($data)
{
    echo "<script>alert('delete successfully...');</script>";
    "<script>window.location.href='game_action.php'<script>";
?>
<META HTTP-EQUIV="Refresh" CONTENT="0; URL=http://localhost/game-heaven/admin/game_action.php">

<?php
}
else
{
    echo "<script>alert('Failed to delete...');</script>";
}
?>