<?php 
  $preUrl = explode("/", $_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
  $url    = (isset($_SERVER['HTTPS']) ? "https":"http")."://".$preUrl[0]."/".$preUrl[1]."/";
  define("base_url", $url);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="<?= base_url . "assets/css/bootstrap.min.css" ?>">
  <title>Document</title>
</head>
<body>