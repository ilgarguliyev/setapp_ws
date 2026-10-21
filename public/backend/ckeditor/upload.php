<?php
if(isset($_FILES['upload']['name'])){
 $file = $_FILES['upload']['tmp_name'];
 $file_name = $_FILES['upload']['name'];
 $file_name_array = explode(".", $file_name);
 $extension = end($file_name_array);
 $allowed_extension = array("jpg","jpeg","png","gif");
 if(in_array($extension,$allowed_extension)){
  $base_url = $_GET['base_url'];
  $fcpath = $_GET['fcpath'];
  $image = rand().'.'.$extension;
  move_uploaded_file($file,$fcpath.'uploads/'.$image);
  $function_number = $_GET['CKEditorFuncNum'];
  $url = $base_url.'uploads/'.$image;
  $message = '';
  echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($function_number, '$url', '$message');</script>";
 }
}