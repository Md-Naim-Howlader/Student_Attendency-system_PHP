<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Attendece system in PHP</title>
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.min.css" />
  </head>
  <?php
    include "./lib/StudentManager.php";
    $stdManage = new StudentManager;
  ?>

  <body>
    <header class="mb-3">
      <div class="container">
        <div class="bg-light border py-3 text-center rounded">
          <h2>Student Attendnce System in PHP</h2>
        </div>
      </div>
    </header>