<?php
 
class Notification{
    public $message;
    public $subject;
}
 

function getNotification($status, $type){
    global $conn;
    $notification = new Notification();
    $sql = "SELECT * FROM tbl_auto_notification WHERE status='$status' AND type='$type'  ";
    $query = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($query)){
        $notification->message= $row['message'];
        $notification->subject= $row['subject'];
    }
    return $notification;
    
}



?>