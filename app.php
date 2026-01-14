<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h2>Application Submitted Successfully!</h2>";
    echo "Thank you, " . $_POST['name'] . ".<br>";
    echo "We have received your resume.";
}
?>
