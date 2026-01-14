<?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      echo "<h3>Form Submitted:</h3>";
      echo "Name: " . ($_POST["name"]) . "<br>";
      echo "Email: " .($_POST["email"]) . "<br>";
      echo "Gender: " . ($_POST["gender"]) . "<br>";
      echo "City: " .($_POST["city"]) . "<br>";
  }
  ?>