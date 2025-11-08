<?php
include 'db_connect.php';

if(isset($_POST['name']) && isset($_POST['password'])){
    $name = $_POST['name'];
    $password = $_POST['password'];

    $sql = "INSERT INTO student (name, password) VALUES ('$name', '$password')";
    if($conn->query($sql) === TRUE){
        echo "เพิ่มนักศึกษาเรียบร้อย!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>เพิ่มนักศึกษา</h2>
<form action="" method="post">
    Name: <input type="text" name="name" required><br>
    Password: <input type="password" name="password" required><br>
    <input type="submit" value="เพิ่มนักศึกษา">
</form>
<br>
<a href="index.php">กลับหน้าแรก</a>
