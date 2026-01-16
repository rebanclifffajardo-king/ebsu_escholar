<?php
session_start();
require_once("../../db/databaseConnection.php");
/*
$fileUrls = array(
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark%20Angelo_Bautista_Gargoles/certofresidency.jpg",
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark%20Angelo_Bautista_Gargoles/certofindigency.jpg",
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark%20Angelo_Bautista_Gargoles/certofmoral.jpg",
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark%20Angelo_Bautista_Gargoles/certoftaxparents.jpg"
);

$fileUrls = array(
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark Angelo_Bautista_Gargoles/certofresidency.jpg",
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark Angelo_Bautista_Gargoles/certofindigency.jpg",
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark Angelo_Bautista_Gargoles/certofmoral.jpg",
    "https://ebsublob.blob.core.windows.net/ebsu/requirements/dbNo.3578.Mark Angelo_Bautista_Gargoles/certoftaxparents.jpg"
);

*/ 

if(!isset($_GET['id'])) header('location: ../index.php');

$id = $_GET['id'];
$name =getFolderName($id);

$fileUrls =fetchImgBlog($id,$name);

foreach ($fileUrls as $key => $url) {
    $fileUrls[$key] = encodeSpaces($url);
}
/*
// Loop through the array and display each URL
foreach ($fileUrls as $url) {
    echo $url . "<br>";
}
*/
//$name ='downloaded_files';

// Create a temporary directory to store downloaded files
$downloadFolder = $name;
if (!file_exists($downloadFolder)) {
    mkdir($downloadFolder, 0777, true);
}

// Initialize ZipArchive
$zip = new ZipArchive();
$zipFileName = $name.'.zip';
//$zipFileName = 'downloaded_files.zip';

// Open zip file for writing
if ($zip->open($downloadFolder . DIRECTORY_SEPARATOR . $zipFileName, ZipArchive::CREATE) === TRUE) {
    foreach ($fileUrls as $fileUrl) {
        // Fetch file contents
        $fileContent = file_get_contents($fileUrl);
        
        if ($fileContent !== false) {
            // Extract filename from URL
            $fileName = basename($fileUrl);
            
            // Add file to zip archive
            $zip->addFromString($fileName, $fileContent);
        } else {
            // Output an error message if file cannot be downloaded
           // echo "Failed to download file: $fileUrl\n";
            downloadasZip($name,$zipFileName);
        }
    }
    // Close the zip file
    $zip->close();
    
    // Set headers for download
    header("Content-Type: application/zip");
    header("Content-Disposition: attachment; filename=\"" . $zipFileName . "\"");
    header("Content-Length: " . filesize($downloadFolder . DIRECTORY_SEPARATOR . $zipFileName));

    // Output the zip file
    readfile($downloadFolder . DIRECTORY_SEPARATOR . $zipFileName);

    // Delete temporary directory and files
    array_map('unlink', glob($downloadFolder . '/*.*'));
    rmdir($downloadFolder);
    
    // Exit to prevent any further output
    exit;
} else {
    // Output an error message if unable to create zip archive
    echo "Failed to create zip file.";
}

function downloadasZip($name,$zipFileName){
    $url = "https://ebsublob.blob.core.windows.net/ebsu/requirements/".$name."/".$zipFileName;
    $localFilePath = 'downloaded_file.zip';
  
    // Download file
    if ($fileContents = file_get_contents($url)) {
          // Set headers for file download
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $zipFileName . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . strlen($fileContents));
            
            // Output the file contents
            echo $fileContents;
            
            exit;
    } else {
        echo "Error downloading file.";
    }
 
}
  


function fetchImgBlog($id,$name){
    global $conn;
    $fileUrls = array();
    $path = "https://ebsublob.blob.core.windows.net/ebsu/requirements/".$name;
  
    $sql = "SELECT * FROM tbl_applicant_file_req WHERE applicant_id='$id' ";
    $query = mysqli_query($conn, $sql);
     while($row = mysqli_fetch_assoc($query)){
      
        pushIfNotEmpty($fileUrls, $row['certofresidency'],$path);
        pushIfNotEmpty($fileUrls, $row['certofindigency'],$path);
        pushIfNotEmpty($fileUrls, $row['certofmoral'],$path);
        pushIfNotEmpty($fileUrls, $row['certoftaxparents'],$path);
        pushIfNotEmpty($fileUrls, $row['certofaccreditation'],$path);
        pushIfNotEmpty($fileUrls, $row['salnofparents'],$path);
        pushIfNotEmpty($fileUrls, $row['certoflawschool'],$path);
        pushIfNotEmpty($fileUrls, $row['swornstatement'],$path);
        pushIfNotEmpty($fileUrls, $row['birthcert'],$path);
        pushIfNotEmpty($fileUrls, $row['philsatresult'],$path);
        pushIfNotEmpty($fileUrls, $row['certofconfirmation'],$path);
        pushIfNotEmpty($fileUrls, $row['certofadmission'],$path);
        pushIfNotEmpty($fileUrls, $row['recommendation'],$path);
        pushIfNotEmpty($fileUrls, $row['proofofenrollment'],$path);
        pushIfNotEmpty($fileUrls, $row['certofgwa'],$path);

    }
    return $fileUrls;
    
   }
function getFolderName($id){
global $conn;
$name = '';
    $sql = "SELECT lastname,middlename,firstname FROM show_applicants WHERE id='$id' ";
    $query = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($query)){

    $lastname = $row["lastname"];
    $middlename = $row["middlename"];
    $firstname = $row["firstname"];
    $name='dbNo.'.$id.'.'.$firstname.'_'.$middlename.'_'.$lastname;

    }
    return $name;
  
    
}
   // Function to push entry into array if value is not empty
function pushIfNotEmpty(&$array, $value,$path) {
    
    if (!empty($value)) {
        array_push($array, $path."/".$value);
    }
}
function encodeSpaces($url) {
    return str_replace(' ', '%20', $url);
}
?>
