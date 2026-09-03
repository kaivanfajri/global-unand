<?php

require_once "db.php";


header('Content-Type: text/plain');
echo "name,code,pop\n";

if (isset($_GET['student'])) {
    $db = doConnect(1);

    $data = $db->query("SELECT * FROM map_international_students")->fetch_all(MYSQLI_ASSOC);

    foreach ($data as $key => $value) {
        echo $value['name'] . "," . $value['code'] . "," . $value['pop'] . "\n";
    }
}

if (isset($_GET['professor'])) {
    $db = doConnect(1);

    $data = $db->query("SELECT * FROM map_visiting_professors")->fetch_all(MYSQLI_ASSOC);

    foreach ($data as $key => $value) {
        echo $value['name'] . "," . $value['code'] . "," . $value['pop'] . "\n";
    }
}
