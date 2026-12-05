<?php
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="password"], select { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32;
                  padding: 10px; width: 320px; }
    </style>
</head>
<body>
    <h1>Pendaftaran User</h1>

    <?php if ($status === "sukses") { ?>
        <p class="sukses">Data user berhasil disimpan.</p>
    <?php } ?>

    <form action="proses_users.php" method="post">

        <label for="username">Username</label>
        <input type="text" id="username" name="username">

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap">

        <label for="email">Email</label>
        <input type="text" id="email" name="email">

        <label for="password">Password</label>
        <input type="password" id="password" name="password">

        <label for="konfirmasi_password">Konfirmasi Password</label>
        <input type="password" id="konfirmasi_password" name="konfirmasi_password">

        <label for="role">Role</label>
        <select id="role" name="role">
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
        </select>

        <button type="submit">Simpan</button>
    </form>

    <p><a href="form_anggota.php">Ke form anggota</a></p>
</body>
</html>