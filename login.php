<?php 

session_start(); 

include('connect.php');

if (isset($_POST['uname']) && isset($_POST['psw'])) {

    function validate($data){

       $data = trim($data);

       $data = stripslashes($data);

       $data = htmlspecialchars($data);

       return $data;

    }

    $uname = validate($_POST['uname']);

    $pass = validate($_POST['psw']);

    if (empty($uname)) {

        header("Location: wrong.html");

        exit();

    }else if(empty($pass)){

        header("Location: wrong.html");

        exit();

    }else{

        $sql = "SELECT * FROM logins WHERE user_name='$uname' AND password='$pass'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {

            $row = mysqli_fetch_assoc($result);

            if ($row['user_name'] === $uname && $row['password'] === $pass) {

                echo "Logged in!";

                $_SESSION['user_name'] = $row['user_name'];

                $_SESSION['name'] = $row['name'];

                $_SESSION['email'] = $row['email'];

                header("Location: homepage.html");

                exit();

            }else{

                header("Location: wrong.html");

                exit();

            }

        }else{

            header("Location: wrong.html");

            exit();

        }

    }

}else{

    header("Location: wrong.html");

    exit();

}