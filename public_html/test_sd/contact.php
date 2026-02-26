<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">

       <link rel="icon" type="image/ico" href="/static/ACS_Logo-nav.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="/static/css/styles.css" rel="stylesheet">
    <link href="/static/css/about.css" rel="stylesheet">
    <style>
        button {
  background: none!important;
  border: none;
  padding: 0!important;
  /*optional*/
  font-family: arial, sans-serif;
  /*input has OS specific font-family*/
  color: #069;
  text-decoration: underline;
  cursor: pointer;
}
        </style>
  </head>
<body>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Passion+One&display=swap" rel="stylesheet">
<?php
include('header.php');
?>
<div class='w-100 h-100 vert-div'>
    <div style='margin: auto; text-align: center;'>
        <h1 class='hammer cream-c'>Email address: <button id='copBtn' onclick='myFunction()'>acrides.help@gmail.com</button></h1>
        <br>
        <h1 class='hammer cream-c'>Tech/Website Inquiries:</h1>
        <h1 class='hammer cream-c'>Jojo: <button id='cop' onclick='thisFunction()'>battusainew@gmail.com</button></h1>
    <div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script>
    function myFunction() {
        var copyText = document.getElementById("copBtn");
        var tempInput = document.createElement("input");
        tempInput.value = copyText.innerText;

        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);

        alert("Copied the text: " + copyText.innerText);
    }

    function thisFunction() {
        var copyText = document.getElementById("cop");
        var tempInput = document.createElement("input");
        tempInput.value = copyText.innerText;

        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);

        alert("Copied the text: " + copyText.innerText);
    }
</script>
</body>

</html>