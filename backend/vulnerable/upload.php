<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $target = "uploads/" . basename($_FILES["file"]["name"]);
    move_uploaded_file($_FILES["file"]["tmp_name"], $target);
    echo "File uploaded to: " . $target;
}
?>
<form method="POST" enctype="multipart/form-data">
  <input type="file" name="file" />
  <button type="submit">Upload</button>
</form>
