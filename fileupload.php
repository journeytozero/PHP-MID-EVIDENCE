<?php
// Maximum file size in bytes (400 KB)
$maxFileSize = 400 * 1024;

// Allowed file types (extensions)
$allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'doc', 'docx'];

// Allowed MIME types for extra security
$allowedMimeTypes = [
    'application/pdf',
    'image/jpeg',
    'image/png',
    'image/gif',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['uploaded_file'])) {
        $file = $_FILES['uploaded_file'];

        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo "Error during file upload.";
            exit;
        }

        // Check file size
        if ($file['size'] > $maxFileSize) {
            echo "File too large. Maximum size is 400KB.";
            exit;
        }

        // Get file extension
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        // Check extension
        if (!in_array($fileExtension, $allowedExtensions)) {
            echo "Invalid file type. Only PDF, images, and Word documents are allowed.";
            exit;
        }

        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedMimeTypes)) {
            echo "Invalid file content.";
            exit;
        }

        // Create upload directory if not exists
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Safe file name
        $fileName = basename($file['name']);
        $targetPath = $uploadDir . $fileName;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            echo "File uploaded successfully: " . htmlspecialchars($fileName);
        } else {
            echo "Failed to upload file.";
        }
    } else {
        echo "No file uploaded.";
    }
}
?>

<!-- HTML Form -->
<form method="post" enctype="multipart/form-data">
    <label>Select file (PDF, Image, or Word Document — Max 400KB):</label><br>
    <input type="file" name="uploaded_file" accept=".pdf, .jpg, .jpeg, .png, .gif, .doc, .docx" required>
    <br><br>
    <input type="submit" value="Upload">
</form>
