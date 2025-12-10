<?php
$key = "12345678901234567890123456789012";

$iv = "1234567890123456";

$input_text = "";
$encrypted_text = "";
$decrypted_text = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $input_text = $_POST["text"] ?? "";

    if (isset($_POST["encrypt"])) {
        $encrypted = openssl_encrypt($input_text, "AES-256-CBC", $key, 0, $iv);
        $encrypted_text = base64_encode($encrypted);
    }

    if (isset($_POST["decrypt"])) {
        $decoded = base64_decode($input_text);
        $decrypted_text = openssl_decrypt($decoded, "AES-256-CBC", $key, 0, $iv);
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>AES Encryption Assignment</title>
    <style>
        body { font-family: Arial; direction: rtl; margin: 40px; }
        textarea { width: 100%; height: 120px; }
        .box { margin-top: 20px; padding: 15px; border: 1px solid #aaa; }
    </style>
</head>
<body>

<h2>نموذج التشفير AES-256-CBC</h2>

<form method="POST">
    <label>أدخل النص هنا:</label><br>
    <textarea name="text"><?= htmlspecialchars($input_text) ?></textarea><br><br>

    <button type="submit" name="encrypt">تشفير</button>
    <button type="submit" name="decrypt">فك التشفير</button>
</form>

<?php if ($encrypted_text): ?>
<div class="box">
    <strong>النص المُشفر (Base64):</strong>
    <p><?= htmlspecialchars($encrypted_text) ?></p>
</div>
<?php endif; ?>

<?php if ($decrypted_text): ?>
<div class="box">
    <strong>النص بعد فك التشفير:</strong>
    <p><?= htmlspecialchars($decrypted_text) ?></p>
</div>
<?php endif; ?>

</body>
</html>
