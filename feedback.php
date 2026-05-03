<?php
session_start();
include('connection.php');

if(isset($_POST['submit_feedback'])){
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    $insert = mysqli_query($con, "
        INSERT INTO feedback (name,email,message)
        VALUES ('$name','$email','$message')
    ");

    if($insert){
        $_SESSION['feedback_success'] = "Thank you for your feedback!";
    } else {
        $_SESSION['feedback_error'] = "Oops! Something went wrong. Try again.";
    }

    // Redirect back to the index page
    header("Location: index.php#contact");
    exit;
}
?>