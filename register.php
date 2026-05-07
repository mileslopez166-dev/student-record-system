<?php
session_start();
include 'db.php';

if(isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // CHECK USERNAME
    $check = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($check);
    $stmt->execute([
        ':username' => $username
    ]);

    if($stmt->rowCount() > 0) {

        echo "
        <script>
            alert('Username already exists!');
            window.location='register.php';
        </script>
        ";

    } else {

        $sql = "INSERT INTO users(username, password)
                VALUES(:username, :password)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':username' => $username,
            ':password' => $password
        ]);

        echo "
        <script>
            alert('Registration Successful!');
            window.location='login.php';
        </script>
        ";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>

    <a href="login.php">Login Here</a>
</body>
</html>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}

.container {
    width: 400px;
    margin: 60px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    width: 100%;
    padding: 12px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background: #0056b3;
}

.table-container {
    width: 90%;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.table {
    width: 100%;
    border-collapse: collapse;
</style>