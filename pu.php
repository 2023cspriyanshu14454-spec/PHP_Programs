<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['nam'];
    $email = $_POST['mail'];
    $phone = $_POST['phone'];
    $otp = $_POST['otp'];
    $city = $_POST['city'];
    $apply_for = $_POST['apply_for'];
    $program = $_POST['program'];
    $specialization = $_POST['specialization'];
    
    echo "<h3>🎉 Congratulations!!</h3>";
    echo "You have successfully registered for <b>Poornima University</b>.<br><br>";

    echo "<b>Your details are:</b><br>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Phone: " . htmlspecialchars($phone) . "<br>";
    echo "OTP: " . htmlspecialchars($otp) . "<br>";
    echo "City: " . htmlspecialchars($city) . "<br>";
    echo "Applying For: " . htmlspecialchars($apply_for) . "<br>";
    echo "Program: " . htmlspecialchars($program) . "<br>";
    echo "Specialization: " . htmlspecialchars($specialization) . "<br>";
} 
else {
    echo "Please submit the form first.";
}
?>
