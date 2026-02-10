<?php
require_once 'API/init.php';

$result = mysqli_query($conn, "SHOW TABLES LIKE 'fan_club_gift_imei_table_store'");
if (mysqli_num_rows($result) > 0) {
    echo "Table exists\n";
} else {
    echo "Table does not exist\n";
}

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM fan_club_gift_imei_table_store");
$row = mysqli_fetch_assoc($result);
echo "Records in table: " . $row['count'] . "\n";

$result = mysqli_query($conn, "SELECT DISTINCT store_name FROM fan_club_gift_imei_table_store WHERE store_name IS NOT NULL AND store_name != '' LIMIT 10");
echo "Store names:\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['store_name'] . "\n";
}

$result = mysqli_query($conn, "SELECT DISTINCT gift_name FROM fan_club_gift_imei_table_store WHERE gift_name IS NOT NULL AND gift_name != '' LIMIT 10");
echo "\nGift names:\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['gift_name'] . "\n";
}

mysqli_close($conn);
?>
