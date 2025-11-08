<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>เช็คชื่อด้วย QR</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
</head>
<body>
    <h2>สแกน QR Code</h2>
    <div id="reader" style="width:300px;"></div>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            fetch('record_attendance.php?student_id=' + decodedText)
            .then(response => response.text())
            .then(data => alert(data));
            html5QrcodeScanner.clear();
        }

        var html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>
</html>
