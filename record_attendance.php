<?php
include 'db_connect.php';

if(isset($_GET['student_id'])){
    $student_id = $_GET['student_id'];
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
