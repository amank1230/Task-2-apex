<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<!-- Add background class -->
<body class="home-bg">

<h2>Posts</h2>

<div class="container">

<a class="button" href="create.php">Add New Post</a>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Content</th>
    <th>Actions</th>
</tr>

<?php
$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['content']}</td>
            <td>
                <a href='edit.php?id={$row['id']}'>Edit</a> |
                <a href='delete.php?id={$row['id']}'>Delete</a>
            </td>
          </tr>";
}
?>

</table>

</div>

<?php include("../includes/footer.php"); ?>
</body>
