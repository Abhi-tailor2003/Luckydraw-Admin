<?php
include 'init.php';
$result = $conn->query('DESCRIBE fan_club_gift_imei_table');
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
}
?>
