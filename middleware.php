<?php
header("Content-Type: application/json");

// Ambil header Authorization
$headers = getallheaders();
$auth = $headers["Authorization"] ?? "";

if (!$auth) {
  echo json_encode([
    "status" => false,
    "message" => "Token tidak ditemukan"
  ]);
  exit;
}

// Ambil token
$token = str_replace("Bearer ", "", $auth);
$parts = explode(".", $token);

if (count($parts) !== 3) {
  echo json_encode([
    "status" => false,
    "message" => "Format token tidak valid"
  ]);
  exit;
}

list($h, $p, $s) = $parts;

// Verifikasi signature
$secret = "jwtsecret";
$verify = base64_encode(
  hash_hmac("sha256", "$h.$p", $secret, true)
);

if ($verify !== $s) {
  echo json_encode([
    "status" => false,
    "message" => "Signature token tidak valid"
  ]);
  exit;
}

// Decode payload
$data = json_decode(base64_decode($p), true);

// Cek expired
if (!isset($data["exp"]) || $data["exp"] < time()) {
  echo json_encode([
    "status" => false,
    "message" => "Token sudah expired"
  ]);
  exit;
}

// Simpan user ke global
$GLOBALS["user"] = $data;


function onlyRole($roles = []) {
  if (!isset($GLOBALS["user"]["role"])) {
    echo json_encode([
      "status" => false,
      "message" => "Role tidak ditemukan di token"
    ]);
    exit;
  }

  if (!in_array($GLOBALS["user"]["role"], $roles)) {
    echo json_encode([
      "status" => false,
      "message" => "Akses ditolak. Role tidak sesuai",
      "role" => $GLOBALS["user"]["role"]
    ]);
    exit;
  }
}
?>
