<?php
  session_start();
  include "../includes/koneksi.php";

  $email    = $_POST['email'];
  $password = $_POST['password'];

  $hash_pass = md5($password);

  $sql = "SELECT * FROM tb_users WHERE email='$email'
          AND password='$hash_pass'";
  $query = mysqli_query($koneksi, $sql);
  $hitung = mysqli_num_rows($query);
  $data = mysqli_fetch_array($query);

  if($hitung == 1)
  {
    $_SESSION['id_user']  = $data['id_user'];
    $_SESSION['nama']     = $data['nama'];
    $_SESSION['email']    = $data['email'];
    $_SESSION['role']     = $data['role'];
    $_SESSION['menu']     = "beranda";
    header("location:../admin");
  }
  else
  {
    echo "<h3 style='background:red; color:white;'>Kombinasi Nama Pengguna dan Katasandi Tidak Ditemukan</h3>";
    echo "<a href='index.php'>Kembali ke Halaman Masuk</a>";
  }

?>