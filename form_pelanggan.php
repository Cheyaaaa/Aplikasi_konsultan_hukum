<?php
$conn = mysqli_connect("localhost", "root", "", "db_konsultasi_hukum");
?>

<h2>Form Pelanggan</h2>

<form method="POST">
    Nama: <input type="text" name="nama"><br><br>
    Alamat: <input type="text" name="alamat"><br><br>
    Email: <input type="text" name="email"><br><br>
    Telp: <input type="text" name="telp"><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];

    mysqli_query($conn, "INSERT INTO pelanggan 
    (nama, alamat, email, telp) VALUES 
    ('$nama', '$alamat', '$email', '$telp')");

    echo "Data pelanggan berhasil disimpan!";
}
?>