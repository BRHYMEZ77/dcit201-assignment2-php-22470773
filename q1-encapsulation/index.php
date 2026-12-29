<?php
//Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 1

declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';


$record = new StudentRecord('10912345', '  Ama Mensah  ');
$sections = [];

foreach (['DCIT 201' => 84, 'DCIT 203' => 76.5, 'MATH 223' => 63, 'STAT 221' => 48] as $code => $score) {
    $ok = $record->addScore($code, $score);
    $sections['Valid scores'][] = ["Add $code: $score", $ok ? 'Accepted' : 'Rejected', $ok];
}

$bad = [
    ['Score above 100', 'DCIT 205', 105],
    ['Duplicate course', 'DCIT 201', 90],
    ['Badly formatted code', 'dcit201', 70],
];
foreach ($bad as [$label, $code, $score]) {
    $ok = $record->addScore($code, $score);
    $sections['Invalid scores'][] = ["$label ($code, $score)", $ok ? 'Accepted' : 'Rejected', !$ok];
}