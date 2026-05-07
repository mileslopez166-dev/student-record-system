<?php

$sql = "SELECT * FROM students WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['update'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $course = $_POST['course'];
    $email = $_POST['email'];

    $update = "UPDATE students SET
                firstname = :firstname,
                lastname = :lastname,
                course = :course,
                email = :email
                WHERE id = :id";

    $stmt = $pdo->prepare($update);

    $stmt->execute([
        ':firstname' => $firstname,
        ':lastname' => $lastname,
        ':course' => $course,
        ':email' => $email,
        ':id' => $id
    ]);

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>

    <form method="POST">
        <input type="text" name="firstname" value="<?php echo $student['firstname']; ?>" required><br><br>
        <input type="text" name="lastname" value="<?php echo $student['lastname']; ?>" required><br><br>
        <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br><br>
        <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br><br>

        <button type="submit" name="update">Update Student</button>
    </form>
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