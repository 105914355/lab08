<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process</title>
</head>
<body>
    <?php
        include "header.inc";
        session_start();
        $initial = $_POST['initial']
        $password = $_POST['password']

        if ($username == 'admin' && $password == 'password123'){
            $_SESSION['user'] = $username;
            header('Location: welcome.php');
        } else {
            echo "Invalid login. <a href='login.html'>Try again</a>";
        }
        include "footer.inc";
    ?>
</body>
</html>

