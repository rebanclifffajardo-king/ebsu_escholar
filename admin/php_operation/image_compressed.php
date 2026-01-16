<?php 


function resize_image($userid,$name,$temp,$location,$new_width,$new_height,$submitreqname=''){
  // Content type //header('Content-Type: image/jpeg');
  if($submitreqname!=''){
    $ext=strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $curname=str_replace($ext, "", $name);
    $newimagename=$submitreqname.'.'.$ext;
  }else{
    $ext=strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $curname=str_replace($ext, "", $name);
    $newimagename=$curname."user_id--_".$userid.'.'.$ext;
  }
  
  // Get new dimensions
  list($width, $height) = getimagesize($temp);

  if($width<$new_width){ // if the orig image size is less than the new image size, it will only copy not resizing 
    move_uploaded_file($temp, $location.$newimagename);
  }else{
  
  
  ini_set('memory_limit', '500M');
  switch ($ext) {
    case 'jpg': $image=imagecreatefromjpeg($temp); $str="jpg"; break;
    case 'png': $image=imagecreatefrompng($temp); $str="png"; break;
    case 'gif': $image=imagecreatefromgif($temp); $str="gif"; break;
    case 'bmp': $image=imagecreatefromwbmp($temp); $str="bmp"; break;
    case 'jpeg': $image=imagecreatefromjpeg($temp); $str="jpeg"; break;
    default: $str = "Unsupported type"; break;
  } 

  $imagenew = imagecreatetruecolor($new_width, $new_height);
  // preserve transparency
  if($ext=='png' || $ext=='gif' ){
    imagecolortransparent($imagenew, imagecolorallocatealpha($imagenew, 0, 0, 0, 127));
    imagealphablending($imagenew, false);
    imagesavealpha($imagenew, true);
  }

  // Resample //  Copy and resize part of an image with resampling
  imagecopyresampled($imagenew, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

  // Output // creates a JPEG file from the given image
  switch ($ext) {
    case 'jpg': imagejpeg($imagenew, $location.$newimagename, 100);break;
    case 'png': imagepng($imagenew, $location.$newimagename, 9); break;
    case 'gif': imagegif($imagenew, $location.$newimagename, 9); break;
    case 'bmp': imagewbmp($imagenew, $location.$newimagename, 100); break;
    case 'jpeg': imagejpeg($imagenew, $location.$newimagename, 100); break;
    default: $str = "Unsupported type"; break;
  } 
}

}
function compressed($temp,$image,$newimg,$name){
  $zip = new ZipArchive;
  if ($zip->open($temp.$name.'.zip', ZipArchive::CREATE) === TRUE) {
  //$zip->addFile('mariabirthday18.jpg', 'mariabirthday18.jpg');
  //$zip->addFile('graywoodsepia_big.jpg', 'graywoodsepia_big.jpg');
    $ext=strtolower(pathinfo($image, PATHINFO_EXTENSION));
    //$curname=str_replace($ext, "", $image);
    $imgname=$newimg.'.'.$ext;
    if(file_exists($temp.$imgname)){
      $zip->addFile($temp.$imgname, $imgname);
    }
  //$zip->setCompressionName('mariabirthday18.jpg', ZipArchive::CM_DEFLATE);
  //$zip->setCompressionName('mariabirthday18.jpg', ZipArchive::CM_DEFLATE);
    $zip->close(); 
    if(file_exists($temp.$imgname)){
      unlink($temp.$imgname);
    }
  //echo 'ok';
  } else {
    //echo 'failed';
  }
}

function uncompressed($temp,$file,$extractfile){
  $zip=new ZipArchive;
  $res=$zip->open($temp.$file);
  if($res==TRUE){
   // $zip->extractTo($temp, $extractfile);
    $zip->extractTo($temp);
    $zip->close();
    //echo 'yes';
  }else{
    //echo 'no';
  }
}
  

/*function uncompressed($strimage){
  $file_name = $strimage.".gz";
  if(file_exists($file_name)){
    // Raising this value may increase performance
    $buffer_size = 4096; // read 4kb at a time
    $out_file_name = str_replace('.gz', '', $file_name); 
    // Open our files (in binary mode)
    $file = gzopen($file_name, 'rb');
    $out_file = fopen($out_file_name, 'wb'); 

    // Keep repeating until the end of the input file
    while (!gzeof($file)) {
      // Read buffer-size bytes
      // Both fwrite and gzread and binary-safe
      fwrite($out_file, gzread($file, $buffer_size));
    }
    // Files are done, close files
    fclose($out_file);
    gzclose($file);
    if(file_exists($file_name)){
      unlink($file_name);
    }
  }

  //$bytes = file_put_contents($destination, gzopen($gzip_path, r));
}*/
?>