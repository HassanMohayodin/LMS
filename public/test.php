<?php
$serverName = "localhost";
$connectionOptions = [
    "Database" => "LMS",
    "Uid" => "ci_user1",
    "PWD" => "CiPassword123!"
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn) {
    echo "✅ Connection Successful!";
    sqlsrv_close($conn);
} else {
    echo "❌ Connection Failed!";
    print_r(sqlsrv_errors());
}
?>