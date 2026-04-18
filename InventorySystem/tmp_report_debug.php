<?php
$m = new mysqli('192.168.0.229', 'root', '', 'stock');
if ($m->connect_error) { echo 'connect_error:' . $m->connect_error . PHP_EOL; exit; }
$q1 = "SELECT id,username,firstname,lastname,email FROM users WHERE username='staff@staff.com' OR email='staff@staff.com'";
$r1 = $m->query($q1);
while ($row = $r1->fetch_assoc()) { echo 'USER ' . json_encode($row) . PHP_EOL; }
$q2 = "SELECT ug.user_id, ug.group_id, g.group_name FROM user_group ug LEFT JOIN groups g ON g.id=ug.group_id WHERE ug.user_id IN (SELECT id FROM users WHERE username='staff@staff.com' OR email='staff@staff.com')";
$r2 = $m->query($q2);
while ($row = $r2->fetch_assoc()) { echo 'GROUP ' . json_encode($row) . PHP_EOL; }
$q3 = "SELECT id,bill_no,paid_status,user_id,FROM_UNIXTIME(date_time,'%Y-%m-%d') as order_date,net_amount FROM orders WHERE user_id IN (SELECT id FROM users WHERE username='staff@staff.com' OR email='staff@staff.com') ORDER BY id DESC LIMIT 20";
$r3 = $m->query($q3);
while ($row = $r3->fetch_assoc()) { echo 'ORDER ' . json_encode($row) . PHP_EOL; }
?>
