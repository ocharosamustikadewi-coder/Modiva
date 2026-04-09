<?php
session_start();
require_once "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$backupDir = __DIR__ . "/backups/";
$message = "";

// Buat folder jika belum ada
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// PROSES BACKUP
if (isset($_POST['backup'])) {

    $timestamp = date("Ymd_His");
    $randomHash = substr(md5(uniqid()), 0, 6);
    $fileName = "backup_" . $timestamp . "_" . $randomHash . ".sql";
    $backupFile = $backupDir . $fileName;

    $dbName = $conn->query("SELECT DATABASE()")->fetch_row()[0];

    $command = "mysqldump --user=root --password= --host=localhost $dbName > \"$backupFile\"";
    system($command);

    if (file_exists($backupFile)) {
        $message = "<div class='success'>Backup berhasil dibuat!</div>";
    } else {
        $message = "<div class='error'>Backup gagal dibuat!</div>";
    }
}

// Ambil daftar file backup
$files = array_diff(scandir($backupDir), array('.', '..'));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Backup Database</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: linear-gradient(135deg, #0d3b66);
            padding: 40px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: white;
        }

        .btn-backup {
            background: #0d3b66;
        }

        .btn-download {
            background: #1a7f37;
        }

        .btn-delete {
            background: #a30000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background: #f5f5f5;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #1d5fa7;
            font-size: 14px;
        }

        .back:hover {
            text-decoration: underline;
        }


        .success {
            background: #e6ffed;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            color: #1a7f37;
        }

        .error {
            background: #ffe6e6;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            color: #a30000;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Backup Database</h2>

    <?= $message ?>

    <form method="POST">
        <button type="submit" name="backup" class="btn btn-backup">
            + Buat Backup Baru
        </button>
    </form>

    <h3>History Backup</h3>

    <table>
        <tr>
            <th>Nama File</th>
            <th>Ukuran</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($files as $file): ?>
        <tr>
            <td><?= htmlspecialchars($file) ?></td>
            <td><?= round(filesize($backupDir . $file)/1024,2) ?> KB</td>
            <td>
                <a href="download_backup.php?file=<?= urlencode($file) ?>">
                    <button class="btn btn-download">Download</button>
                </a>
                <a href="delete_backup.php?file=<?= urlencode($file) ?>" onclick="return confirm('Yakin hapus backup ini?')">
                    <button class="btn btn-delete">Hapus</button>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

    <div style="text-align:center; margin-top:20px;">
        <a href="dashboard.php" class="back">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>

</body>
</html>
