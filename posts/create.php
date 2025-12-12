<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<h2>Add New Post</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Title" required><br>
    <textarea name="content" placeholder="Content" required></textarea><br>

    <button type="submit" name="save">Save</button>
</form>

<?php
if (isset($_POST['save'])) {
    $t = $_POST['title'];
    $c = $_POST['content'];

    $sql = "INSERT INTO posts (title, content) VALUES ('$t', '$c')";
    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<?php include("../includes/footer.php"); ?>
