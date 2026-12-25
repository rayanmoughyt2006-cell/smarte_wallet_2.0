<?php
require_once "./config/db.php";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="">email</label>
        <input type="email" name="name"><br>
        <label for="">password</label>
        <input type="text" name="password"><br>
        <button>submit</button>
    </form>
</body>
</html>

<?php
session_start();
if($_SERVER["REQUEST_METHOD"] === "POST")
    {
        $email = trim($_POST["email"]?? "");
        $password = trim($_POST["password"] ?? "");
        htmlspecialchars($email);
        htmlspecialchars($password);
        $test = $pdo->prepare("SELECT * FROM USERS");
        $test->execute();
        $affich = $test->fetchALL(PDO::FETCH_ASSOC);
        $check = true;
        foreach ($affich as $index) {
            if($email === $index["email"])
                {$check = false;}
            echo $index["email"] . "\n";
        }
        var_dump($check);
    }

