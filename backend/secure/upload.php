<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $allowedTypes = ['image/jpeg', 'image/png'];
    $fileType = mime_content_type($_FILES['file']['tmp_name']);
    if (in_array($fileType, $allowedTypes)) {
        $target = "uploads/" . basename($_FILES["file"]["name"]);
        move_uploaded_file($_FILES["file"]["tmp_name"], $target);
        echo "Secure file uploaded to: " . htmlspecialchars($target);
    } else {
        echo "Invalid file type.";
    }
}
?>
<form method="POST" enctype="multipart/form-data">
  <input type="file" name="file" />
  <button type="submit">Upload</button>
</form>
