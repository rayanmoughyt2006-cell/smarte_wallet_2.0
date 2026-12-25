<?php 

require_once './config/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER</title>
</head>
<body>
    <form action="" method="post">
    <label for="nom">nom</label>
    <input type="" name="name" id="nom"><br>
    <label for="email">emial</label>
    <input type="email" name="email" id="email"><br>
    <label for="password">mot de passe</label>
    <input type="password" name="password" id="password"><br>
    <button type="">submit</button>
    </form>
</body>
</html>

<?php 

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $email  = trim($_POST["email"] ?? '');
    $name = trim($_POST['name'] ??'');
    $password = trim($_POST['password'] ??'');
    htmlspecialchars($email);
    htmlspecialchars($name);
    htmlspecialchars($password);

    $adduser = $pdo->prepare("INSERT INTO USERS (nom, email, password) values (?, ?, ?)");
    $adduser->execute([$name, $email, $password]);
}
?>