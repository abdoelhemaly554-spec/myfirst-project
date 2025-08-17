<?php
// تحرير النتيجة لو موجودة وصحيحة
if (isset($result) && $result instanceof mysqli_result) {
    mysqli_free_result($result);
}

// قفل الاتصال لو موجود وصحيح
if (isset($conn) && $conn instanceof mysqli) {
    mysqli_close($conn);
}
?>