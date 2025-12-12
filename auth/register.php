<?php
include __DIR__ . '/../config/db.php';
?>
<body class="register-bg">

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>

<!-- Load your external CSS -->
<link rel="stylesheet" type="text/css" href="../style.css">

<style>
/* Force heading visibility */
h2 {
    color: black !important;
}

/* Form container */
.form-box {
    width: 350px;
    margin: 80px auto;
    padding: 25px;
    background: #ffffffcc;
    border-radius: 10px;
    box-shadow: 0px 0px 15px rgba(0,0,0,0.3);
    text-align: center;
}

/* Inputs */
.form-box input {
    width: 90%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #999;
    font-size: 16px;
}

/* Button */
.form-box button {
    width: 95%;
    padding: 12px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}
.form-box button:hover {
    background: #0056b3;
}
</style>

</head>
<body>

<div class="form-box">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Register</button>
    </form>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    mysqli_query($conn, $sql);

    // redirect to login page
    header("Location: login.php?registered=1");
    exit();
}
?>

</body>
</html>
