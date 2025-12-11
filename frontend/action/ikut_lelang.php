<?php
session_start();
include '../../config/connection.php';

$id_lelang   = intval($_POST['id_lelang']);
$id_barang   = intval($_POST['id_barang']);
$penawaran   = intval($_POST['penawaran_harga']);
$id_user     = $_SESSION['id_user'] ?? 0;

if ($id_user == 0) {
    die("Anda harus login untuk menawar");
}

// Simpan history penawaran
$query = "INSERT INTO history_lelang (id_lelang, id_barang, id_user, penawaran_harga)
          VALUES ($id_lelang, $id_barang, $id_user, $penawaran)";
mysqli_query($connect, $query) or die(mysqli_error($connect));

// Update harga akhir di tb_lelang
mysqli_query($connect, "UPDATE tb_lelang SET harga_akhir = $penawaran WHERE id_lelang = $id_lelang");

// Pastikan $id_barang terbawa
include __DIR__ . "/daftar_penawar.php";
