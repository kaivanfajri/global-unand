<?php

require_once "db.php";

function response($status, $message, $data = [], $data_length = 0)
{
    header("Content-Type: application/json");
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data,
    ]);
    die;
}


$type = $_GET['type'] ?? false;

$db = doConnect(0);

if (!$type) response("error", "Type invalid");

if ($type == "wcu") {
    $isPopular = isset($_GET['popular']);

    $order = ($isPopular) ? "ORDER BY n.dilihat DESC" : "ORDER BY n.tanggal DESC";
    $data = $db->query("SELECT n.*
                          FROM news n
                          JOIN kategoris k ON k.id = n.id_kategori
                         WHERE k.nama_kategori = 'World Class University'
                               $order")->fetch_all(MYSQLI_ASSOC);
    $data = array_map(function ($item) {
        $kontent = substr(strip_tags(htmlspecialchars_decode($item['kontent'])), 0, 100);
        $kontent = strlen($item['kontent']) > 100 ? $kontent . '...' : $kontent;
        $item['kontent'] = $kontent;
        $item['tags'] = ($item['tags'] == null) ? [] : json_decode($item['tags'], true);
        return $item;
    }, $data);

    response("success", "Success get all data", $data);
}

if ($type == "alumni") {
    $isPopular = isset($_GET['popular']);

    $order = ($isPopular) ? "ORDER BY n.dilihat DESC" : "ORDER BY n.tanggal DESC";
    $data = $db->query("SELECT n.*
                          FROM news n
                          JOIN kategoris k ON k.id = n.id_kategori
                         WHERE k.nama_kategori = 'Alumni Unand'
                               $order")->fetch_all(MYSQLI_ASSOC);
    $data = array_map(function ($item) {
        $kontent = substr(strip_tags(htmlspecialchars_decode($item['kontent'])), 0, 100);
        $kontent = strlen($item['kontent']) > 100 ? $kontent . '...' : $kontent;
        $item['kontent'] = $kontent;
        $item['tags'] = ($item['tags'] == null) ? [] : json_decode($item['tags'], true);
        return $item;
    }, $data);

    response("success", "Success get all data", $data);
}

if ($type == "inovasi") {
    $isPopular = isset($_GET['popular']);

    $order = ($isPopular) ? "ORDER BY n.dilihat DESC" : "ORDER BY n.tanggal DESC";
    $data = $db->query("SELECT n.*
                          FROM news n
                          JOIN kategoris k ON k.id = n.id_kategori
                         WHERE k.nama_kategori = 'Hilirisasi Riset'
                               $order")->fetch_all(MYSQLI_ASSOC);
    $data = array_map(function ($item) {
        $kontent = substr(strip_tags(htmlspecialchars_decode($item['kontent'])), 0, 100);
        $kontent = strlen($item['kontent']) > 100 ? $kontent . '...' : $kontent;
        $item['kontent'] = $kontent;
        $item['tags'] = ($item['tags'] == null) ? [] : json_decode($item['tags'], true);
        return $item;
    }, $data);

    response("success", "Success get all data", $data);
}

if ($type == "kerjasama") {
    $isPopular = isset($_GET['popular']);

    $order = ($isPopular) ? "ORDER BY n.dilihat DESC" : "ORDER BY n.tanggal DESC";
    $data = $db->query("SELECT n.*
                          FROM news n
                          JOIN kategoris k ON k.id = n.id_kategori
                         WHERE k.nama_kategori = 'Kerja Sama'
                               $order")->fetch_all(MYSQLI_ASSOC);
    $data = array_map(function ($item) {
        $kontent = substr(strip_tags(htmlspecialchars_decode($item['kontent'])), 0, 100);
        $kontent = strlen($item['kontent']) > 100 ? $kontent . '...' : $kontent;
        $item['kontent'] = $kontent;
        $item['tags'] = ($item['tags'] == null) ? [] : json_decode($item['tags'], true);
        return $item;
    }, $data);

    response("success", "Success get all data", $data);
}

if ($type == "sdgs") {
    $isPopular = isset($_GET['popular']);

    $order = ($isPopular) ? "ORDER BY n.dilihat DESC" : "ORDER BY n.tanggal DESC";
    $data = $db->query("SELECT n.*
                          FROM news n
                          JOIN kategoris k ON k.id = n.id_kategori
                         WHERE k.nama_kategori = 'SDGs'
                               $order")->fetch_all(MYSQLI_ASSOC);
    $data = array_map(function ($item) {
        $kontent = substr(strip_tags(htmlspecialchars_decode($item['kontent'])), 0, 100);
        $kontent = strlen($item['kontent']) > 100 ? $kontent . '...' : $kontent;
        $item['kontent'] = $kontent;
        $item['tags'] = ($item['tags'] == null) ? [] : json_decode($item['tags'], true);
        return $item;
    }, $data);

    response("success", "Success get all data", $data);
}

if ($type == "research") {
    $db = doConnect(1);

    $data = $db->query("SELECT *
                      FROM research")->fetch_all(MYSQLI_ASSOC);

    $data = array_map(function ($item) {
        $content = substr(strip_tags(htmlspecialchars_decode($item['content'])), 0, 100);
        $content = strlen($item['content']) > 100 ? $content . '...' : $content;
        $item['kontent'] = $content;
        unset($item['content']);
        $item['thumbnail'] = $item['gambar'];
        unset($item['gambar']);
        $item['tags'] = ($item['tags'] == null) ? [] : json_decode($item['tags'], true);
        $item['isResearch'] = true;
        return $item;
    }, $data);

    response("success", "Success get all data", $data);
}
