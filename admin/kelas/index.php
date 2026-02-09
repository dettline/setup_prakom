<?php
    session_start();

    //Pengecekan Jika tidak ada Session role atau rolenya selain admin
    //Maka di kick ke halaman landing page
    if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
        header("location:../../index.php");
    }

    $_SESSION['menu'] = "kelas";
    //Setup untuk koneksi, baseurl dan menu admin
    include "../../includes/koneksi.php";
    include "../../includes/baseurl.php";
    include "../../includes/navbar_admin.php";
?>

<main class="flex-fill">
<div class="container py-3">
    <h5>Manajemen Kelas</h5><hr>

    <table class="table">
        <thead class="table-dark">
            <tr>
                <th>No.</th>
                <th>Nama Kelas</th>
                <th>Tahun Ajaran</th>
                <th>Waktu Dibuat</th>
                <th colspan="2">Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $sql = "SELECT * FROM tb_kelas";
                $sql_eksekusi = mysqli_query($koneksi, $sql);
                $no=1;
                while($data = mysqli_fetch_array($sql_eksekusi))
                {
            ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['nama_kelas']; ?></td>
                        <td><?= $data['tahun_ajaran']; ?></td>
                        <td><?= $data['created_at']; ?></td>
                        <td>Ubah</td>
                        <td>Hapus</td>
                    </tr>
            <?php
                }
            ?>
        </tbody>
    </table>
</div>
</main>
<?php
    include "../../includes/footer.php";
?>