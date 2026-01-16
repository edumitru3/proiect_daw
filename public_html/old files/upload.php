<?php
$host = 'localhost';
$username = 'edumitru_exercises';
$password = 'zRxMqZCTsjC78J43FWRv';
$dbname = 'edumitru_exercises';
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    foreach ($_FILES['files']['name'] as $key => $filename) {
        $fileTmpPath = $_FILES['files']['tmp_name'][$key];
        $fileSize = $_FILES['files']['size'][$key];
        $fileError = $_FILES['files']['error'][$key];
        $fileType = $_FILES['files']['type'][$key];

        if ($fileError === 0) {
            $newFileName = uniqid() . '_' . $filename;
            
            $uploadDir = 'uploads/';
            $uploadPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $uploadPath)) {
                $stmt = $conn->prepare("INSERT INTO files (file_name, file_path, file_size, file_type) VALUES (?, ?, ?, ?)");
                $stmt->bind_param('ssis', $newFileName, $uploadPath, $fileSize, $fileType);
                if ($stmt->execute()) {
                    echo "File uploaded successfully: $filename<br>";
                } else {
                    echo "Error uploading file: $filename<br>";
                }
            } else {
                echo "Error moving the file: $filename<br>";
            }
        } else {
            echo "Error with file upload: $filename<br>";
        }
    }
}

$conn->close();
?>
