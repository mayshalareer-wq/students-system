<?php

$students = [
    ["name" => "Mahmoud", "grade" => 95, "age" => 20],
    ["name" => "Mays", "grade" => 88, "age" => 21],
    ["name" => "Omar", "grade" => 76, "age" => 19],
    ["name" => "Lina", "grade" => 64, "age" => 22],
    ["name" => "Khaled", "grade" => 55, "age" => 23]
];

function calculateStatus($grade) {
    if ($grade >= 90) return "ممتاز";
    elseif ($grade >= 80) return "جيد جدا";
    elseif ($grade >= 70) return "جيد";
    elseif ($grade >= 60) return "مقبول";
    else return "راسب";
}

// حساب الإحصائيات
$max = -1;
$min = 101;
$sum = 0;
$passed = 0;

foreach ($students as $student) {
    $grade = $student["grade"];

    if ($grade > $max) $max = $grade;
    if ($grade < $min) $min = $grade;

    $sum += $grade;

    if ($grade >= 60) $passed++;
}

$average = $sum / count($students);

// تحويل البيانات إلى JSON عشان HTML يستخدمها
$data = [
    "students" => $students,
    "max" => $max,
    "min" => $min,
    "average" => round($average, 2),
    "passed" => $passed
];

echo json_encode($data);
?>