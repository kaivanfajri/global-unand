<?php
require_once "db.php";

function response($status, $message, $data = [], $data_length = 0) {
    header("Content-Type: application/json");
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data,
    ]);
    die;
}

// Kerjasama
$db = doConnect(4);

$indonesia_id = $db->query("SELECT id FROM tb_negara WHERE negara = 'Indonesia'")->fetch_object()->id;

$domestik = (int) $db->query("SELECT COUNT(*) as total FROM tb_mitra WHERE negara_id = $indonesia_id")->fetch_object()->total;
$international = (int) $db->query("SELECT COUNT(*) as total FROM tb_mitra WHERE negara_id != $indonesia_id")->fetch_object()->total;

// SDGs
// $db = doConnect(5);

// $research = (int) $db->query("SELECT COUNT(*) as total FROM tb_news")->fetch_object()->total;

// WCU
$db = doConnect(1);

$international_student = (int) $db->query("SELECT SUM(pop) as total FROM map_international_students WHERE name != 'Indonesia'")->fetch_object()->total;
$visiting_professor = (int) $db->query("SELECT SUM(pop) as total FROM map_visiting_professors WHERE name != 'Indonesia'")->fetch_object()->total;
$research = (int) $db->query("SELECT COUNT(*) as total FROM research")->fetch_object()->total;

// Inovasi
$db = doConnect(3);

$total_produk = (int) $db->query("SELECT COUNT(*) as total FROM produks")->fetch_object()->total;

// Alumni
$db = doConnect(2);

$total_alumni = (int) $db->query("SELECT COUNT(*) as total FROM mahasiswas WHERE verified = 1")->fetch_object()->total;



$data = [
    "kerjasama" => [
        "domestik" => $domestik,
        "international" => $international,
    ],
    "inovasi" => [
        "total_produk" => $total_produk,
    ],
    "alumni" => [
        "total_alumni" => $total_alumni,
    ],
    "wcu" => [
        "international_student" => $international_student,
        "visiting_professor" => $visiting_professor,
    ],
    "sdgs" => [
        "research" => $research,
    ],
];

response(200, 'success', $data);

