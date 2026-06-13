<?php
$conn = mysqli_connect("localhost", "root", "", "db_konsultasi_hukum");

// ambil data pelanggan
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");

// ambil data konsultan
$konsultan = mysqli_query($conn, "SELECT * FROM konsultan");
?>

<h2>Form Layanan Hukum</h2>

<form method="POST">

    Pelanggan:
    <select name="id_pelanggan">
        <?php while($p = mysqli_fetch_assoc($pelanggan)) { ?>
            <option value="<?= $p['id_pelanggan']; ?>">
                <?= $p['nama']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Konsultan:
    <select name="nip_konsultan">
        <?php while($k = mysqli_fetch_assoc($konsultan)) { ?>
            <option value="<?= $k['nip_konsultan']; ?>">
                <?= $k['nama']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Nama Layanan:
    <input type="text" name="nama_layanan"><br><br>

    <button name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {

    $id_pelanggan = $_POST['id_pelanggan'];
    $nip_konsultan = $_POST['nip_konsultan'];
    $nama_layanan = $_POST['nama_layanan'];

    // ambil nama pelanggan
    $getP = mysqli_query($conn, "SELECT nama FROM pelanggan WHERE id_pelanggan='$id_pelanggan'");
    $dataP = mysqli_fetch_assoc($getP);
    $nama_pelanggan = $dataP['nama'];

    // ambil nama konsultan
    $getK = mysqli_query($conn, "SELECT nama FROM konsultan WHERE nip_konsultan='$nip_konsultan'");
    $dataK = mysqli_fetch_assoc($getK);
    $nama_konsultan = $dataK['nama'];

    mysqli_query($conn, "INSERT INTO layanan_hukum 
    (id_pelanggan, nama_pelanggan, nip_konsultan, nama_konsultan, nama_layanan)
    VALUES 
    ('$id_pelanggan', '$nama_pelanggan', '$nip_konsultan', '$nama_konsultan', '$nama_layanan')");

    echo "Data layanan berhasil disimpan!";
}
?>