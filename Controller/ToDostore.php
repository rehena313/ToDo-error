<?php
session_start();
$title = $_REQUEST['title'];
$detail = $_REQUEST['detail'];
$deadline = $_REQUEST['deadline'];
$errors = [];

//*title validate
if(empty($title)){
 $errors['title_error'] = "title?";
} else if(strlen($title) > 6){
  $errors['title_error'] = "exceed limits";  
}
    
//*description validate
if(strlen($detail) > 10){
 $errors['detail_error'] = "exceed limits";    
}
//*error occured
if(count($errors) > 0){
    //*redirect with errors
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_REQUEST;
    header("location: ../index.php");
}
?>