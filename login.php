<?php
session_start();
require_once "connexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "
        SELECT user.*
        FROM user
        INNER JOIN administrator ON user.id = administrator.id
        WHERE user.email = :email
        AND user.password = :password
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":email" => $email,
        ":password" => $password
    ]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["name"];

        header("Location: admin.php");
        exit();
    } else {
        echo "<script>
            alert('Email ou mot de passe incorrect, ou vous n’êtes pas admin');
            window.location.href = 'index.php';
        </script>";
        exit();
    }
}
?>