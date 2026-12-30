<?php
/** Kerangka halaman login & daftar (bagian atas). Set $judul sebelum include. */
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($judul ?? '') ?> – Catat Servis</title>
  <link rel="icon" type="image/png" href="assets/favicon.png">
  <link rel="apple-touch-icon" href="assets/apple-touch-icon.png">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <div class="login">

    <!-- ================= Hero (Panel Kiri) ================= -->
    <div class="hero">
      <div class="brand">
        <div class="logo">
          <img src="assets/logo.png" alt="Logo Catat Servis" width="48" height="48">
        </div>
        <div>
          <b>Catat Servis</b>
          <span>Kendaraan Pribadi</span>
        </div>
      </div>

      <div>
        <h2>Riwayat servis kendaraan, rapi dalam satu tempat.</h2>
        <p>Catat setiap perawatan, pantau odometer, dan jangan lewatkan jadwal servis berikutnya.</p>
      </div>

      <ul>
        <li>Catat servis dalam hitungan detik</li>
        <li>Pengingat jadwal servis otomatis</li>
        <li>Laporan biaya perawatan bulanan</li>
      </ul>
    </div>

    <!-- ================= Kotak (Panel Kanan) ================= -->
    <div class="lbox">
      <div class="card">