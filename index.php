<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form Input Produk</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Form Input Produk</h3>
        </div>

        <div class="card-body">

            <form action="proses.php" method="POST" enctype="multipart/form-data" id="formProduk">

                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama" id="nama" class="form-control">
                </div>

                <!-- Harga -->
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" id="harga" class="form-control">
                </div>

                <!-- Deskripsi -->
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control"></textarea>
                </div>

                <!-- Gambar -->
                <div class="mb-3">
                    <label class="form-label">Upload Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="form-control">
                </div>

                <!-- Kategori -->
                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="kategori" id="kategori" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Fashion">Fashion</option>
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                    </select>
                </div>

                <!-- Tombol -->
                <button type="submit" class="btn btn-primary">
                    Simpan Produk
                </button>

            </form>

        </div>
    </div>
</div>

<!-- Validasi JavaScript -->
<script>
document.getElementById("formProduk").addEventListener("submit", function(e){

    let nama = document.getElementById("nama").value.trim();
    let harga = document.getElementById("harga").value.trim();
    let deskripsi = document.getElementById("deskripsi").value.trim();
    let gambar = document.getElementById("gambar").value;
    let kategori = document.getElementById("kategori").value;

    if(nama === ""){
        alert("Nama produk wajib diisi!");
        e.preventDefault();
        return;
    }

    if(harga === "" || harga <= 0){
        alert("Harga harus lebih dari 0!");
        e.preventDefault();
        return;
    }

    if(deskripsi === ""){
        alert("Deskripsi wajib diisi!");
        e.preventDefault();
        return;
    }

    if(gambar === ""){
        alert("Gambar wajib diupload!");
        e.preventDefault();
        return;
    }

    if(kategori === ""){
        alert("Kategori wajib dipilih!");
        e.preventDefault();
        return;
    }

});
</script>

</body>
</html>