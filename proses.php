<?php
session_start();

$tema = $_COOKIE['tema'] ?? 'light';
$isDark = $tema === 'dark';
$bgColor = $isDark ? '#121212' : '#f7f7f7';
$textColor = $isDark ? '#fff' : '#111';
$cardColor = $isDark ? '#1f1f1f' : '#fff';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Biodata</title>
    <style>
        body {
            background-color: <?= $bgColor ?>;
            color: <?= $textColor ?>;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background: <?= $cardColor ?>;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            width: 320px;
        }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background-color: <?= $isDark ? '#4fa3ff' : '#0056b3' ?>;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: <?= $isDark ? '#6cb8ff' : '#003d80' ?>;
        }
    </style>
</head>
<body>
    <form method="POST" action="Untitled-1.php">
        <h2>Form Biodata</h2>
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" placeholder="Contoh: Muhammad Sultan" required>

        <label for="umur">Umur</label>
        <input type="number" id="umur" name="umur" placeholder="Contoh: 20" required>

        <label for="tema">Warna Tema</label>
        <select name="tema" id="tema">
            <option value="light" <?= $tema === 'light' ? 'selected' : '' ?>>Light</option>
            <option value="dark" <?= $tema === 'dark' ? 'selected' : '' ?>>Dark</option>
        </select>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
