<?php

//$_FILES to show the parameters of $_FILES

print_r($_FILES);

//to declare the file to be upload

$finfo=new finfo(FILEINFO_MIME_TYPE);
$mime_type=$finfo->file($_FILES("image")["tmp_name"]);

//to declare the accepted file type

$mime_types=["image/jpeg","image/gif","image/png"];

//to validate the file

if (! in_array($_FILES["image"]["type"],$mime_types)){
    exit("Invalid file");
}

