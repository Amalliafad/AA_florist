<?php
header("Content-Type: application/json");

require "middleware.php";

// Hanya ADMIN yang boleh menghapus data bunga
onlyRole(["admin"]);

$data = json_decode(file_get_contents("php://input"), true);
$id = $data["id"] ?? null;

if (!$id) {
  echo json_encode([
    "status" => false,
    "message" => "ID bunga wajib diisi"
  ]);
  exit;
}



echo json_encode([
  "status" => true,
  "message" => "Data bunga berhasil dihapus",
  "bunga_id" => $id,
  "dihapus_oleh" => $GLOBALS["user"]["role"]
]);
?>
