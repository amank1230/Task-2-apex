<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<?php
$id = $_GET['id'];
$post = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM posts WHERE id=$id"));
?>

<h2>Edit Post</h2>

<form method="POST">
    <input type="text" name="title" value="<?= $post['title'] ?>" required><br>
    <textarea name="content"><?= $post['content'] ?></textarea><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $t = $_POST['title'];
    $c = $_POST['content'];

    mysqli_query($conn, "UPDATE posts SET title='$t', content='$c' WHERE id=$id");
    header("Location: index.php");
}
?>

<?php include("../includes/footer.php"); ?>
