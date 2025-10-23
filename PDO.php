<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $ad = $_POST['ad'];
    $email = $_POST['email'];

    
    try {
        $db = new PDO("mysql:host=localhost;dbname=test_db;charset=utf8", "root", "");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "Bağlantı başarılı!<br>";

        $stmt = $db->prepare("INSERT INTO kullanicilar (ad, email) VALUES (:ad, :email)");
        $stmt->bindParam(':ad', $ad);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $sorgu = $db->query("SELECT * FROM kullanicilar");
        while ($satir = $sorgu->fetch(PDO::FETCH_ASSOC)) {
            echo $satir['id'] . " - " . $satir['ad'] . "<br>";
        }
    } catch (PDOException $e) {
        echo "HATA: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Ekle</title>
</head>
<body>
    <h2>Yeni Kullanıcı Ekle</h2>
    <form action="" method="POST">
        <label>Ad:</label>
        <input type="text" name="ad" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <input type="submit" value="Kaydet">
    </form>
</body>
</html>

