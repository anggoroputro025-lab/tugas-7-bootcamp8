<?php

$error = [];

// Ambil data form
$nama       = htmlspecialchars(trim($_POST['nama']));
$harga      = htmlspecialchars(trim($_POST['harga']));
$deskripsi  = htmlspecialchars(trim($_POST['deskripsi']));
$kategori   = htmlspecialchars(trim($_POST['kategori']));

// Validasi Nama
if (empty($nama)) {
    $error[] = "Nama produk wajib diisi.";
}

// Validasi Harga
if (empty($harga)) {
    $error[] = "Harga wajib diisi.";
} elseif (!is_numeric($harga) || $harga <= 0) {
    $error[] = "Harga harus berupa angka dan lebih dari 0.";
}

// Validasi Deskripsi
if (empty($deskripsi)) {
    $error[] = "Deskripsi wajib diisi.";
}

// Validasi Kategori
if (empty($kategori)) {
    $error[] = "Kategori wajib dipilih.";
}

// Validasi Gambar
if ($_FILES['gambar']['error'] == 0) {

    $namaFile = $_FILES['gambar']['name'];
    $tmpFile  = $_FILES['gambar']['tmp_name'];
    $sizeFile = $_FILES['gambar']['size'];

    $extValid = ['jpg', 'jpeg', 'png'];
    $ext      = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    // Validasi ekstensi
    if (!in_array($ext, $extValid)) {
        $error[] = "Format gambar harus JPG, JPEG, atau PNG.";
    }

    // Validasi ukuran max 2MB
    if ($sizeFile > 2 * 1024 * 1024) {
        $error[] = "Ukuran gambar maksimal 2MB.";
    }

} else {
    $error[] = "Gambar wajib diupload.";
}

// Jika ada error
if (count($error) > 0) {

    echo "<h3>Terjadi Error :</h3>";
    echo "<ul>";

    foreach($error as $e){
        echo "<li>$e</li>";
    }

    echo "</ul>";

    echo "<a href='index.php'>Kembali</a>";

} else {

    // Buat folder uploads jika belum ada
    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    // Rename file gambar
    $namaBaru = time() . "_" . $namaFile;

    // Upload gambar
    move_uploaded_file($tmpFile, "uploads/" . $namaBaru);

    // Tampilkan hasil
    echo "
    <h2>Data Produk Berhasil Disimpan</h2>

    <table border='1' cellpadding='10'>
        <tr>
            <td>Nama Produk</td>
            <td>$nama</td>
        </tr>

        <tr>
            <td>Harga</td>
            <td>Rp. $harga</td>
        </tr>

        <tr>
            <td>Deskripsi</td>
            <td>$deskripsi</td>
        </tr>

        <tr>
            <td>Kategori</td>
            <td>$kategori</td>
        </tr>

        <tr>
            <td>Gambar</td>
            <td>
                <img src='uploads/$namaBaru' width='200'>
            </td>
        </tr>
    </table>

    <br>

    <a href='index.php'>Input Lagi</a>
    ";
}
?>