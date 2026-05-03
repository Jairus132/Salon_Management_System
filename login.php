<?php
session_start();
include('connection.php');

/* ================= LOGIN ================= */
if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username != "" && $password != ""){

        $result = mysqli_query($con, "SELECT * FROM users WHERE username='$username' LIMIT 1");

        if($result && mysqli_num_rows($result) == 1){

            $row = mysqli_fetch_assoc($result);

            if($password === $row['password']){

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];

                // Redirect by role
                if($row['role'] == 'admin'){
                    header("Location: admin_dashboard.php");
                } elseif($row['role'] == 'stylist'){
                    header("Location: stylist_dashboard.php");
                } elseif($row['role'] == 'receptionist'){
                    header("Location: receptionist_dashboard.php");
                } elseif($row['role'] == 'client'){
                    header("Location: client_dashboard.php");
                } else {
                    $_SESSION['login_message'] = "Unknown role!";
                    header("Location: index.php");
                }
                exit();
            } else {
                $_SESSION['login_message'] = "Incorrect password!";
                header("Location: index.php");
                exit();
            }
        } else {
            $_SESSION['login_message'] = "No account found!";
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['login_message'] = "Please fill all fields!";
        header("Location: index.php");
        exit();
    }
}

/* ================= REGISTER ================= */
if(isset($_POST['register'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    $contact = trim($_POST['contact']);

    if($username=="" || $password=="" || $role==""){
        $_SESSION['register_message'] = "Fill all required fields!";
        header("Location: index.php");
        exit();
    } else {

        $check = mysqli_query($con, "SELECT id FROM users WHERE username='$username' LIMIT 1");

        if(mysqli_num_rows($check) > 0){
            $_SESSION['register_message'] = "Username already exists!";
            header("Location: index.php");
            exit();
        } else {

            // Insert user
            mysqli_query($con, "INSERT INTO users(username,password,role) VALUES('$username','$password','$role')");
            $user_id = mysqli_insert_id($con);

            // Insert into staff table if not client
            if($role != 'client'){
                $status = "Active";
                mysqli_query($con, "INSERT INTO staff(name,role,contact,status) VALUES('$username','$role','$contact','$status')");
            }

            $_SESSION['register_message'] = "Registration successful! You can now login.";
            header("Location: index.php");
            exit();
        }
    }
}
?>