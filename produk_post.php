<?php
header("Content-Type: application/json");

require "middleware.php";

// HANYA ADMIN yang boleh menambah data bunga
onlyRole(["admin"]);

$data = json_decode(file_get_contents("php://input"), true);

$nama  = $data["nama"] ?? "";
$stok  = $data["stok"] ?? 0;
$harga = $data["harga"] ?? 0;

if (!$nama) {
  echo json_encode([
    "status" => false,
    "message" => "Nama bunga wajib diisi"
  ]);
  exit;
}


echo json_encode([
  "status" => true,
  "message" => "Data bunga berhasil ditambahkan",
  "ditambahkan_oleh" => $GLOBALS["user"]["role"],
  "data" => [
    "nama" => $nama,
    "stok" => $stok,
    "harga" => $harga
  ]
]);
?>
