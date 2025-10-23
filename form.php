<?php
$mesaj = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad = htmlspecialchars($_POST["kullanici_adi"]);
    if (empty($ad)) {
        $mesaj = "<p style='color:red;'>Lütfen adınızı giriniz.</p>";
    } else {
        $mesaj = "<p style='color:green;'>Hoş geldin, $ad!</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>PHP Form</title></head>
<body>
<?php echo $mesaj; ?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
    <input type="text" name="kullanici_adi" placeholder="Adınız">
    <input type="submit" value="Gönder">
</form>
<?php
if (isset($_GET["urun"])) {
    $urun = htmlspecialchars($_GET["urun"]);
    echo "<p>Şu anda '$urun' adlı ürünü inceliyorsunuz.</p>";
}
?>
</body>
</html>
