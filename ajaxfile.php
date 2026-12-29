<?php

include 'config.php';

// Read DataTables request values
$draw = isset($_POST['draw']) ? (int)$_POST['draw'] : 0;
$start = isset($_POST['start']) ? (int)$_POST['start'] : 0;
$length = isset($_POST['length']) ? (int)$_POST['length'] : 10;

$searchValue = isset($_POST['search']['value']) && is_string($_POST['search']['value'])
    ? trim($_POST['search']['value'])
    : '';

if ($start < 0) {
    $start = 0;
}

if ($length < 1 || $length > 100) {
    $length = 10;
}

// Total number of records
$result = mysqli_query($con, "SELECT COUNT(*) AS total FROM employee");
$totalRecords = (int)mysqli_fetch_assoc($result)['total'];

// Number of records matching the search
$searchTerm = "%" . $searchValue . "%";

$stmt = mysqli_prepare($con, "SELECT COUNT(*) FROM employee
        WHERE emp_name LIKE ? OR email LIKE ? OR city LIKE ?");
mysqli_stmt_bind_param($stmt, "sss", $searchTerm, $searchTerm, $searchTerm);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $totalRecordwithFilter);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Only these columns and directions can be used for sorting
$columns = [
    0 => 'emp_name',
    1 => 'email',
    2 => 'gender',
    3 => 'salary',
    4 => 'city'
];

$columnIndex = isset($_POST['order'][0]['column']) ? (int)$_POST['order'][0]['column'] : 0;
$columnName = isset($columns[$columnIndex]) ? $columns[$columnIndex] : 'emp_name';

$columnSortOrder = isset($_POST['order'][0]['dir']) && $_POST['order'][0]['dir'] === 'desc'
    ? 'DESC'
    : 'ASC';

// Fetch records
$stmt = mysqli_prepare($con, "SELECT emp_name, email, gender, salary, city
        FROM employee
        WHERE emp_name LIKE ? OR email LIKE ? OR city LIKE ?
        ORDER BY $columnName $columnSortOrder
        LIMIT ?, ?");
mysqli_stmt_bind_param($stmt, "sssii", $searchTerm, $searchTerm, $searchTerm, $start, $length);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $emp_name, $email, $gender, $salary, $city);

$data = [];

while (mysqli_stmt_fetch($stmt)) {
    $data[] = [
        "emp_name" => $emp_name,
        "email" => $email,
        "gender" => $gender,
        "salary" => $salary,
        "city" => $city
    ];
}

mysqli_stmt_close($stmt);

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => (int)$totalRecordwithFilter,
    "data" => $data
]);
