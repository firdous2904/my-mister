<?php
include 'db_connect.php';

if(isset($_POST['student_id'])){
    $student_id = $_POST['student_id'];
    $date = date("Y-m-d");
    $time = date("H:i:s");
    $status = "Present";

    $sql = "INSERT INTO attendance (student_id, date, time, status) 
            VALUES ('$student_id', '$date', '$time', '$status')";

    if($conn->query($sql) === TRUE){
        echo "เช็คชื่อเรียบร้อย!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>เช็คชื่อ QR (เบื้องต้น)</h2>
<form action="" method="post">
    Student ID: <input type="number" name="student_id" required>
    <input type="submit" value="เช็คชื่อ">
</form>
<br>
<a href="index.php">กลับหน้าแรก</a>
