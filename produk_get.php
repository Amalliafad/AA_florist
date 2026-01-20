<?php
header("Content-Type: application/json");

$ALLOW_ROLE = ["admin","staff","user","akuntan"];
require "middleware.php";

// GET /bunga -> SEMUA ROLE BOLEH

$bunga = [
  ["id"=>1, "nama"=>"Mawar Merah", "stok"=>20, "harga"=>15000],
  ["id"=>2, "nama"=>"Tulip", "stok"=>10, "harga"=>25000],
  ["id"=>3, "nama"=>"Anggrek", "stok"=>5, "harga"=>50000]
];

echo json_encode([
  "user" => $GLOBALS["user"],   
  "data" => $bunga
]);
