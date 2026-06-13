<?php
$conn = mysqli_connect("localhost", "root", "", "db_konsultasi_hukum");

// ambil data layanan
$layanan = mysqli_query($conn, "SELECT * FROM layanan_hukum");

// ambil data pelanggan
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
?>

<h2>Form Pembayaran</h2>

<form method="POST">

    Layanan:
    <select name="id_layanan">
        <?php while($l = mysqli_fetch_assoc($layanan)) { ?>
            <option value="<?= $l['id_layanan']; ?>">
                <?= $l['nama_layanan']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Pelanggan:
    <select name="id_pelanggan">
        <?php while($p = mysqli_fetch_assoc($pelanggan)) { ?>
            <option value="<?= $p['id_pelanggan']; ?>">
                <?= $p['nama']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Report Pembayaran:
    <input type="text" name="report"><br><br>

    <button name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {

    $id_layanan = $_POST['id_layanan'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $report = $_POST['report'];

    // ambil nama pelanggan
    $getP = mysqli_query($conn, "SELECT nama FROM pelanggan WHERE id_pelanggan='$id_pelanggan'");
    $dataP = mysqli_fetch_assoc($getP);
    $nama_pelanggan = $dataP['nama'];

    mysqli_query($conn, "INSERT INTO pembayaran 
    (id_layanan, id_pelanggan, nama_pelanggan, report_pembayaran)
    VALUES 
    ('$id_layanan', '$id_pelanggan', '$nama_pelanggan', '$report')");

    echo "Data pembayaran berhasil disimpan!";
}
?>