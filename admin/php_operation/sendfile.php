<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload Form</title>
</head>
<body>
    <h2>Upload a File</h2>
    <form action="uploadblob copy.php" method="post" enctype="multipart/form-data">
        <label for="file">Select file to upload:</label><br>
        <input type="file" id="file" name="file"><br><br>
        <input type="submit" value="Upload File">
    </form>
    <img src="https://ebsublob.blob.core.windows.net/ebsu/institution_submission/13/ReportCard-20240429083553.pdf" alt="image">
    return: <?php 
       $url = "https://ebsublob.blob.core.windows.net/ebsu/profile_pic/pic-ij5tb-20240423170102.png";
       $header_response = get_headers($url);
       if ($header_response) {
           if ( strpos( $header_response[0], "404" ) !== false ){
             // PDF DOES NOT EXIST
               echo "FILE DOES NOT EXIST";
           }else{
             // PDF EXISTS!!
               echo "FILE EXISTS";
           }
       }else {
           echo "FILE DOES NOT EXIST";
       }
    ?>
</body>
</html>