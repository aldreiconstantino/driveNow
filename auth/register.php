<?php

include '../config/dbcon.php';

$message = "";
if($_SERVER["REQUEST_METHOD"]== "POST"){
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $middle_initial = strtoupper(trim($_POST['middle_initial']));
    $address = trim($_POST['address']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if(empty($email)){
        $message = "Enter an Email Address";
    }

    if(empty($first_name) || empty($last_name) || empty($email) || empty($password)|| empty($confirm_password)){

    $message = "please fill in all required fields.";

    }elseif($password != $confirm_password){
        $message = "Password do not matched.";
    }else{
        $harsh_password = password_hash($password ,PASSWORD_DEFAULT);
    
        $check = $conn->prepare(" SELECT * FROM users WHERE email = ?");
        $check->bind_param('s',$email);
        $check->execute();
        $result = $check->get_result();
    
        if($result->num_rows > 0){
            $message = "Email is already Registered";
        }else {
            $verification_code = bin2hex(random_bytes(16)); 
             $stmt1 = $conn->prepare("INSERT INTO users (first_name,last_name,middle_initial,address,email,password,verification_code) VALUES(?,?,?,?,?,?,?)");
            $stmt1->bind_param('sssssss',$first_name,$last_name,$middle_initial,$address,$email,$password,$verification_code);
            if($stmt1->execute()){
                $message = "Register Successfully";

            }
            else{
                $message = "Error:" .$conn->error;
            }
        }
    }

}
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



require '../vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // use your SMTP server
    $mail->SMTPAuth = true;
    $mail->Username = 'bannasaging08@gmail.com';
    $mail->Password = 'xepa qlze wggt mywj'; // use app password for Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('bannasaging08@gmail.com', 'DriveGo');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Verify Your DriveGo Account';
    $mail->Body    = "Hi $first_name,<br><br>Click the link below to verify your account:<br>
                      <a href='http://localhos/register.php?code=$verification_code'>Verify Account</a><br><br>Thanks!";

    $mail->send();
    $message = "Registration successful! Check your email to verify your account.";
} catch (Exception $e) {
    $message = "Registration successful, but verification email could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DriveNow Registration</title>
    
</head>
<body>
    <div class="register-container">
        <h2>Register</h2>
<?php
if($message != ''){
    echo "<p class='message'>$message</p>";
}
?>
        <form method="POST" action="">

<!-- STEP 1 -->
<div class="step" id="step1">
    <h3>Step 1: Personal Information</h3>

    First Name:
    <input type="text" name="first_name" required>

    Middle Initial:
    <input type="text" name="middle_initial" maxlength="1">

    Last Name:
    <input type="text" name="last_name" required>

    <button type="button" onclick="nextStep(2)">Next</button>
</div>

<!-- STEP 2 -->
<div class="step" id="step2" style="display:none;">

<h3>Email Verification</h3>

<input type="email" id="email" name="email" placeholder="Enter your email" required>

<button type="button" onclick="sendCode()">Send Code</button>

<br><br>

<input type="text" id="code" placeholder="Enter verification code">

<button type="button" onclick="verifyCode()">Verify</button>

<br><br>

<button id="nextBtn" onclick="showStep(3)" disabled>Next</button>

</div>

<!-- STEP 3 -->
<div class="step" id="step3" style="display:none;">
    <h3>Step 3: Account Security</h3>

    Password:
    <input type="password" name="password" required>

    Confirm Password:
    <input type="password" name="confirm_password" required>

    <button type="button" onclick="prevStep(2)">Back</button>
    <button type="submit">Register</button>
</div>

</form>
        <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
</body>
<script>
    function nextStep(step){
    document.querySelectorAll(".step").forEach(s => s.style.display = "none");
    document.getElementById("step"+step).style.display = "block";
}

function prevStep(step){
    document.querySelectorAll(".step").forEach(s => s.style.display = "none");
    document.getElementById("step"+step).style.display = "block";
}
function sendCode(){

    let email = document.getElementById("email").value;

    fetch("register.php",{
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"email="+email
    })
    .then(res => res.text())
    .then(data => alert(data));

}
    
</script>
</html>