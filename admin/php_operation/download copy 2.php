<?php
$fileUrls = array(
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark%20Angelo_Bautista_Gargoles/certofresidency.jpg",
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark%20Angelo_Bautista_Gargoles/certofindigency.jpg",
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark%20Angelo_Bautista_Gargoles/certofmoral.jpg",
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark%20Angelo_Bautista_Gargoles/certoftaxparents.jpg"
);
// URL of the file you want to download
$file_url = "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark%20Angelo_Bautista_Gargoles/certofresidency.jpg";

// Fetching the file
$file = file_get_contents($file_url);

if ($file !== false) {
    // Set headers for download
    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=\"" . basename($file_url) . "\"");
    header("Content-Length: " . strlen($file));
    
    // Output the file
    echo $file;
    
    // Exit to prevent any further output
    exit;
} else {
    // File not found or unable to download
    echo "Failed to download the file.";
}
?>
