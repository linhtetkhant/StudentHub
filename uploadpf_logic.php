<?php

session_start();
if(isset($_SESSION['email'])){
    $_email = $_SESSION['email'];
} else {
    $data =['status' => 'error','message' => 'Please register first'];
    echo json_encode($data);
    exit();
}

include_once './db_connection.php';


$target_dir = "./profilepicture/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// Check if file is uploaded
if(!isset($_FILES["fileToUpload"]["name"])){
  $data =['status' => 'error','message' => 'Please upload a file.'];
  echo json_encode($data);

} elseif (file_exists($target_file)) {
  // Check if file already exists
  $data =['status' => 'error','message' => 'Sorry, file already exists.'];
  echo json_encode($data);
  

}elseif ($_FILES["fileToUpload"]["size"] > 3000000) {
  // Check file size
  $data =['status' => 'error','message' => 'Sorry, your file is too large.'];
  echo json_encode($data);
  
}elseif($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "jfif" ) {
  // Allow certain file formats
  $data =['status' => 'error','message' => 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.'];
  echo json_encode($data);
  
}else {
  // if everything is ok, try to upload file
  if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
    $data =['status' => 'success','message' => 'The file has been uploaded'];
    echo json_encode($data);
    $image = htmlspecialchars( basename( $_FILES["fileToUpload"]["name"]));
    $sql = "UPDATE acc_users SET profileimage = '$image' WHERE email = '$_email'";
    $result = $conn->query($sql);
  } else {
    $data =['status' => 'error','message' => 'Sorry, there was an error uploading your file.'];
    echo json_encode($data);
  }
}

?>