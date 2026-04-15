<?php
session_start();
if(!isset($_SESSION['login'])) {
    header("location: ../index.php");
    exit;
}
?>

<?php include '../layout/header.php'?>
<?php include '../layout/sidebar.php'?>

<div class="content">
    Welcome, <?= $_SESSION['username']; ?>👍
</div>
<?php include '../layout/footer.php'?>