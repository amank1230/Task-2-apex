<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<!-- Background wrapper -->
<div class="login-bg">

    <!-- Login box -->
    <div class="login-form">
        <h2>Login</h2>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit" name="login">Login</button>
        </form>

        <?php
        if (isset($_POST['login'])) {
            $username = mysqli_real_escape_string($conn, $_POST['username']);
            $password = $_POST['password'];

            $sql = "SELECT * FROM users WHERE username='$username'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_assoc($result);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                header("Location: /task2-apex/index.php");
                exit;
            } else {
                echo "<p style='color:red; text-align:center;'>Invalid login.</p>";
            }
        }
        ?>
    </div>

</div>

<?php include("../includes/footer.php"); ?>
