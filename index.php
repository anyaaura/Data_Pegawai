<?php
include 'koneksi.php';

// 1. TAMBAH PEGAWAI (Create)
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    mysqli_query($conn, "INSERT INTO tbl_pegawai (nama, jabatan) VALUES ('$nama', '$jabatan')");
    header("Location: index.php");
}

// 2. UBAH JABATAN (Update)
// Mengubah jabatan menjadi 'Senior' sebagai simulasi update sederhana
if (isset($_GET['promosi'])) {
    $id = $_GET['promosi'];
    mysqli_query($conn, "UPDATE tbl_pegawai SET jabatan='Senior Staff' WHERE id=$id");
    header("Location: index.php");
}

// 3. HAPUS PEGAWAI (Delete)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tbl_pegawai WHERE id=$id");
    header("Location: index.php");
}

// 4. TAMPILKAN DATA (Read)
$pegawai = mysqli_query($conn, "SELECT * FROM tbl_pegawai");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pegawai Sky</title>
    <style>
        body { font-family: sans-serif; background: #e0f2fe; color: #0369a1; padding: 40px; }
        .box { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
        h2 { text-align: center; margin-top: 0; color: #0284c7; }
        form { display: flex; flex-direction: column; gap: 10px; margin-bottom: 25px; }
        input { padding: 10px; border: 1px solid #bae6fd; border-radius: 6px; outline: none; }
        input:focus { border-color: #38bdf8; }
        button { background: #0ea5e9; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        button:hover { background: #0284c7; }
        ul { list-style: none; padding: 0; }
        li { background: #f0f9ff; padding: 12px; margin-bottom: 8px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; border: 1px solid #bae6fd; }
        .info { display: flex; flex-direction: column; }
        .jabatan { font-size: 12px; color: #64748b; }
        .actions a { text-decoration: none; font-size: 13px; font-weight: bold; margin-left: 10px; }
        .btn-promo { color: #0d9488; }
        .btn-del { color: #ef4444; }
    </style>
</head>
<body>

<div class="box">
    <h2>👥 Data Pegawai</h2>
    
    <!-- Form Input (Create) -->
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Pegawai..." required>
        <input type="text" name="jabatan" placeholder="Jabatan (cth: Staff, Admin)..." required>
        <button type="submit" name="tambah">Tambah Pegawai</button>
    </form>

	<!-- Pastikan bagian ini ada di bawah </form> -->
    <ul>
        <?php while($row = mysqli_fetch_assoc($pegawai)): ?>
            <li>
                <div class="info">
                    <strong><?= htmlspecialchars($row['nama']) ?></strong>
                    <span class="jabatan"><?= htmlspecialchars($row['jabatan']) ?></span>
                </div>
                <div class="actions">
                    <?php if($row['jabatan'] != 'Senior Staff'): ?>
                        <a href="index.php?promosi=<?= $row['id'] ?>" class="btn-promo">Promosi</a>
                    <?php endif; ?>
                    <a href="index.php?hapus=<?= $row['id'] ?>" class="btn-del" onclick="return confirm('Hapus?')">Hapus</a>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>

    <!-- Daftar Pegawai (Read) -->
    <ul>
        <?php while($row = mysqli_fetch_assoc($pegawai)): ?>
            <li>
                <div class="info">
                    <strong><?= htmlspecialchars($row['nama']) ?></strong>
                    <span class="jabatan"><?= htmlspecialchars($row['jabatan']) ?></span>
                </div>
                <div class="actions">
                    <?php if($row['jabatan'] != 'Senior Staff'): ?>
                        <a href="index.php?promosi=<?= $row['id'] ?>" class="btn-promo">Promosi</a>
                    <?php endif; ?>
                    <a href="index.php?hapus=<?= $row['id'] ?>" class="btn-del" onclick="return confirm('Hapus data pegawai?')">Hapus</a>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>
</div>

</body>
</html>