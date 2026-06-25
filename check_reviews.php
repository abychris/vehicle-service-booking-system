<?php
$conn = new mysqli('localhost','root','','vehicle_service_db');
$r = $conn->query('SHOW COLUMNS FROM reviews');
while ($row = $r->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
$r2 = $conn->query('SELECT r.*, u.full_name FROM reviews r JOIN users u ON r.user_id=u.id');
echo "Reviews Count: " . $r2->num_rows . "\n";
while ($row = $r2->fetch_assoc()) {
    print_r($row);
}
