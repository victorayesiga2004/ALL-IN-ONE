<?php
$result = mysqli_query($conn, "
SELECT audit_log.*, users.name 
FROM audit_log 
JOIN users ON audit_log.user_id = users.user_id
ORDER BY log_date DESC
");
?>