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