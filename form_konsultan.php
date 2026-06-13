<?php
$conn = mysqli_connect("localhost", "root", "", "db_konsultasi_hukum");
?>

<h2>Form Konsultan</h2>

<form method="POST">
    NIP: <input type="text" name="nip_konsultan"><br><br>
    Nama: <input type="text" name="nama"><br><br>
    Alamat: <input type="text" name="alamat"><br><br>
    Email: <input type="text" name="email"><br><br>
    Telp: <input type="text" name="telp"><br><br>

    <button name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $nip = $_POST['nip_konsultan'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];

    mysqli_query($conn, "INSERT INTO konsultan 
    (nip_konsultan, nama, alamat, email, telp) VALUES 
    ('$nip', '$nama', '$alamat', '$email', '$telp')");

    echo "Data berhasil disimpan!";
}
?>