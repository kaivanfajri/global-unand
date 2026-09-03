<?php


/*
 * DataTables example server-side processing script.
 *
 * Please note that this script is intentionally extremely simple to show how
 * server-side processing can be implemented, and probably shouldn't be used as
 * the basis for a large complex system. It is suitable for simple use cases as
 * for learning.
 *
 * See https://datatables.net/usage/server-side for full details on the server-
 * side processing requirements of DataTables.
 *
 * @license MIT - https://datatables.net/license_mit
 */

/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * Easy set variables
 */

// DB table to use
$table = 'mahasiswas';

// Table's primary key
$primaryKey = 'id';

// Array of database columns which should be read and sent back to DataTables.
// The `db` parameter represents the column name in the database, while the `dt`
// parameter represents the DataTables column identifier. In this case simple
// indexes
$columns = array(
    array('db' => 'nim', 'dt' => 0),
    array(
        'db' => 'foto',
        'dt' => 1,
        'formatter' => function ($d, $row) {
            return "<img class=\"avatar\" src=\"https://ui-avatars.com/api/?name=$row[2]&background=random\">";
        }
    ),
    array(
        'db' => 'nama_lengkap',
        'dt' => 2,
        'formatter' => function ($d, $row) {
            return "<span class=\"font-16\">$d</span>";
        }
    ),
    array(
        'db' => 'program_studi',
        'dt' => 3,
        'formatter' => function ($d, $row) {
            return "$row[program_studi] ($row[fakultas])";
        }
    ),
    array('db' => 'fakultas',  'dt' => 4),
    array(
        'db' => 'tahun_masuk',
        'dt' => 5,
        'formatter' => function ($d, $row) {
            return "$row[tahun_masuk] - $row[tahun_lulus]";
        }
    ),
    array('db' => 'tahun_lulus',  'dt' => 6),
    array('db' => 'telp',  'dt' => 7),
    array(
        'db' => 'pekerjaan',
        'dt' => 8,
        'formatter' => function ($d, $row) {
            return "<b>$row[pekerjaan]</b><br><div style=\"font-size: 12px;line-height: 1;\">$row[nama_perusahaan]</div>";
        }
    ),
    array('db' => 'nama_perusahaan',  'dt' => 9),
    array(
        'db' => 'verified',
        'dt' => 10,
        'formatter' => function ($d, $row) {
            if ($d) return "<span class=\"badge badge-success\">Verified</span>";
            return "<span class=\"badge badge-danger\">Unverified</span>";
        }
    ),
    array(
        'db' => 'id',
        'dt' => 11,
        'formatter' => function ($d, $row) {
            return "<a href=\"/sub-alumni/web-app/admin/mahasiswa/$d\" class=\"btn btn-icon btn-sm\" title=\"View\"><i class=\"fa fa-eye\"></i></a>";
        }
    ),
);

// SQL server connection information
$env = file_get_contents(__DIR__ . "/../../.env");
$lines = explode("\n", $env);

foreach ($lines as $line) {
    preg_match("/([^#]+)\=(.*)/", $line, $matches);
    if (isset($matches[2])) {
        putenv(trim($line));
    }
}

$sql_details = array(
    'user' => getenv('DB_USERNAME'),
    'pass' => getenv('DB_PASSWORD'),
    'db'   => getenv('DB_DATABASE'),
    'host' => getenv('DB_HOST'),
    // ,'charset' => 'utf8' // Depending on your PHP and MySQL config, you may need this
);

/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

require('ssp.class.php');

$hard_filter = $_GET['hard_filter'] ?? null;

if ($hard_filter == 'verified') {
    $hard_filter = "verified = 1";
} else if ($hard_filter == 'unverified') {
    $hard_filter = "verified = 0";
} else if ($hard_filter == 'not_completed') {
    $null_fields = [
        "foto" => "foto IS NULL OR foto = ''",
        "nama_lengkap" => "nama_lengkap IS NULL OR nama_lengkap = ''",
        "nim" => "nim IS NULL OR nim = ''",
        "telp" => "telp IS NULL OR telp = ''",
        "email" => "email IS NULL OR email = ''",
        "alamat" => "alamat IS NULL OR alamat = ''",
        "tahun_masuk" => "tahun_masuk IS NULL OR tahun_masuk = 0",
        "tahun_lulus" => "tahun_lulus IS NULL OR tahun_lulus = 0",
        "fakultas" => "fakultas IS NULL OR fakultas = ''",
        "program_studi" => "program_studi IS NULL OR program_studi = ''",
        "ijazah" => "ijazah IS NULL OR ijazah = ''"
    ];
    $hard_filter = implode(" OR ", array_values($null_fields));
    $hard_filter = "($hard_filter) AND verified = 1";
} else if ($hard_filter == 'hired') {
    $hard_filter = "nama_perusahaan IS NOT NULL AND nama_perusahaan != '-' AND verified = 1";
} else if ($hard_filter == null) {
} else if (explode("-", $hard_filter)[0] == 'departement') {
    $hard_filter = explode("-", $hard_filter)[1];

    $hard_filter = "LOWER(fakultas) LIKE LOWER('$hard_filter')";
} else if (explode("-", $hard_filter)[0] == 'city') {
    $idn = file_get_contents("data/IDN.csv");
    $idn = explode("\n", $idn);

    $hard_filter = explode("-", $hard_filter)[1];

    // id,population,mahasiswa
    $mahasiswa_id_list = array_filter($idn, function ($mahasiswa) use ($hard_filter) {
        return explode(",", $mahasiswa)[0] == $hard_filter;
    });

    $mahasiswa_id_list = join(",",explode("-",explode(",", array_values($mahasiswa_id_list)[0])[2]));

    $hard_filter = "id IN ($mahasiswa_id_list)";
} else if (explode("-", $hard_filter)[0] == 'country') {
    $hard_filter = explode("-", $hard_filter)[2];

    $db = mysqli_connect($sql_details['host'], $sql_details['user'], $sql_details['pass'], $sql_details['db']);

    $mahasiswa_id_list = $db->query("SELECT id FROM mahasiswas WHERE negara = '$hard_filter'")->fetch_all(MYSQLI_ASSOC);

    $mahasiswa_id_list = array_map(function ($mahasiswa) {
        return $mahasiswa['id'];
    }, $mahasiswa_id_list);

    $mahasiswa_id_list = join(",", $mahasiswa_id_list);

    $hard_filter = "id IN ($mahasiswa_id_list)";
}

header('content-type: application/json');
echo json_encode(
    SSP::simple($_GET, $sql_details, $table, $primaryKey, $columns, $hard_filter)
);
