<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json; charset=UTF-8");

include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$nama = $data["nama_barang"];
$kategori = $data["kategori"];
$kondisi = $data["kondisi"];
$tanggal = $data["tanggal_masuk"];
$keterangan = $data["keterangan"];
$jumlah = $data["jumlah"];
$lokasi = $data["lokasi"];

$sql = "INSERT INTO inventory (nama_barang, kategori, kondisi, tanggal_masuk, keterangan, jumlah, lokasi)
VALUES ('$nama', '$kategori', '$kondisi', '$tanggal', '$keterangan', $jumlah, '$lokasi')";

if ($conn->query($sql) === TRUE) {
  echo json_encode(["message" => "Barang berhasil ditambahkan"]);
} else {
  echo json_encode(["message" => "Gagal menambahkan barang", "error" => $conn->error]);
}
?>
