<?php
// تعريف مصفوفة الأخطاء حتى لو الصفحة GET (عشان ما يطلعش تحذيرات)
$errors = [
    'fristNameError' => '',
    'LastNameError'  => '',
    'EmailError'     => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // لاحظ إن اسم الحقل هنا fristName
    $fristName = mysqli_real_escape_string($conn, $_POST['fristName'] ?? '');
    $lastName  = mysqli_real_escape_string($conn, $_POST['lastName'] ?? '');
    $email     = mysqli_real_escape_string($conn, $_POST['email'] ?? '');

    if ($fristName === '') {
        $errors['fristNameError'] = 'يرجى ادخال الاسم الاول';
    } if ($lastName === '') {
        $errors['LastNameError'] = 'يرجى ادخال الاسم الاخير';
    } if ($email === '') {
        $errors['EmailError'] = 'يرجى ادخال الايميل';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['EmailError'] = 'يرجى ادخال الايميل الصحيح';
    } else {
        // استخدام Prepared Statements أكثر أمانًا
        $stmt = mysqli_prepare($conn, "INSERT INTO users (fristName, lastName, email) VALUES (?, ?, ?)");
        if (!$stmt) {
            echo 'Prepare failed: ' . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($stmt, "sss", $fristName, $lastName, $email);
            if (mysqli_stmt_execute($stmt)) {
                echo "✅ Data inserted successfully!";
            } else {
                echo '❌ Execute error: ' . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>