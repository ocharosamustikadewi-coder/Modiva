<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$pesan = "";
$status = "";

/* ==============================
   FUNCTION AUTO BACKUP
================================= */
function auto_backup($conn){

    $backup_file = "backups/backup_before_restore_".date("Ymd_His").".sql";
    $tables = mysqli_query($conn,"SHOW TABLES");

    $output = "";

    while($row = mysqli_fetch_row($tables)){
        $table = $row[0];

        $result = mysqli_query($conn,"SELECT * FROM $table");
        $num_fields = mysqli_num_fields($result);

        $output .= "DROP TABLE IF EXISTS $table;\n";

        $create = mysqli_fetch_row(mysqli_query($conn,"SHOW CREATE TABLE $table"));
        $output .= $create[1].";\n\n";

        while($row2 = mysqli_fetch_row($result)){
            $output .= "INSERT INTO $table VALUES(";
            for($i=0;$i<$num_fields;$i++){
                $row2[$i] = addslashes($row2[$i]);
                $output .= '"'.$row2[$i].'"';
                if($i < ($num_fields-1)){
                    $output .= ',';
                }
            }
            $output .= ");\n";
        }
        $output .= "\n\n";
    }

    file_put_contents($backup_file,$output);
}

/* ==============================
   PROSES RESTORE
================================= */

if(isset($_POST['restore'])){

    if($_FILES['file']['name'] != ""){

        $file_tmp = $_FILES['file']['tmp_name'];
        $file_name = $_FILES['file']['name'];
        $file_size = $_FILES['file']['size'];
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);

        if($ext != "sql"){
            $status="error";
            $pesan="File harus berformat .sql";
        }

        elseif($file_size > 5 * 1024 * 1024){
            $status="error";
            $pesan="Ukuran file maksimal 5MB";
        }

        else{

            // 🔥 Backup dulu sebelum restore
            auto_backup($conn);

            $sql = file_get_contents($file_tmp);

            if(mysqli_multi_query($conn,$sql)){
                $status="success";
                $pesan="Restore berhasil! Backup otomatis telah dibuat.";
            }else{
                $status="error";
                $pesan="Restore gagal: ".mysqli_error($conn);
            }
        }

    }else{
        $status="error";
        $pesan="Silakan pilih file terlebih dahulu!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restore Database</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0d3b66;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: #fff;
            width: 500px;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 10px;
        }

        p {
            color: #666;
            margin-bottom: 25px;
        }

        .form-group {
            width: 100%;
            margin-bottom: 20px;
        }

        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 2px dashed #1d5fa7;
            border-radius: 8px;
            background: #f9f9f9;
            cursor: pointer;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #1d5fa7;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #154a85;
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
    </style>
</head>
<body>

<div class="card">
    <h2>Restore Database (Versi Aman)</h2>
    <p>Upload file .sql untuk mengembalikan database</p>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <input type="file" name="file" accept=".sql" required>
        </div>

        <button type="submit" name="restore" class="btn">
            Restore Sekarang
        </button>
    </form>

    <a href="dashboard.php" class="back">← Kembali ke Dashboard</a>
</div>

</body>
</html>
