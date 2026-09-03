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

$db = doConnect(5);

$data = $db->query("SELECT name_knowledge
                      FROM tb_knowledge")->fetch_all(MYSQLI_ASSOC);

$data = array_column($data, 'name_knowledge');

response(200, 'success', $data);
