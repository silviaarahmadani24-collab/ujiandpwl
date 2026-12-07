<?php
// Pakai BASEURL kalau ada, kalau tidak pakai nilai langsung
$base = defined('BASEURL') ? BASEURL : 'http://localhost/dpwl_silvia_022';
$base .= '/AdminLTE-3.2.0';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Starter</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?= $base; ?>/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= $base; ?>/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<?php
if (!empty($info_psn)) {
    echo "<script>alert('" . $info_psn . "');</script>";
}
?>
<div class="wrapper">

  <!-- Navbar -->