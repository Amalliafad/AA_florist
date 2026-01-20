<?php
header("Content-Type: application/json");

require "middleware.php";

// ADMIN & STAFF boleh update data bunga
onlyRole(["admin", "staff"]);

$data = json_decode(file_get_contents("php://input"), true);

$id    = $data["id"] ?? null;
$stok  = $data["stok"] ?? null;
$harga = $data["harga"] ?? null;

if (!$id || $stok === null) {
  echo json_encode([
    "status" => false,
    "message" => "ID bunga dan stok wajib diisi"
  ]);
  exit;
}


echo json_encode([
  "status" => true,
  "message" => "Data bunga berhasil diperbarui",
  "bunga_id" => $id,
  "stok_baru" => $stok,
  "harga_baru" => $harga,
  "diubah_oleh" => $GLOBALS["user"]["role"]
]);
?>
