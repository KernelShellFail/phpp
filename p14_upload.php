<?php
$message = "";
$imagePath = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["image"])) {
    $targetDir = "uploads/";

    // Create uploads folder if not exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Generate unique file name
    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    $allowedTypes = array("jpg", "jpeg", "png", "gif");

    // Check if file is real image
    $check = getimagesize($_FILES["image"]["tmp_name"]);

    if ($check !== false) {
        if (in_array($fileType, $allowedTypes)) {

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                $message = "Image uploaded successfully!";
                $imagePath = $targetFilePath;
            } else {
                $message = "Error uploading image.";
            }

        } else {
            $message = "Only JPG, JPEG, PNG, GIF files are allowed.";
        }
    } else {
        $message = "File is not a valid image.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Image Upload</title>
</head>
<body>

    <h2>Upload Image</h2>

    <form method="POST" action="" enctype="multipart/form-data">
        <input type="file" name="image" accept="image/*" required>
        <button type="submit">Upload</button>
    </form>

    <?php if ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <?php if ($imagePath): ?>
        <h3>Uploaded Image:</h3>
        <img src="<?php echo $imagePath; ?>" alt="Uploaded Image" style="max-width:300px;">
    <?php endif; ?>

</body>
</html>