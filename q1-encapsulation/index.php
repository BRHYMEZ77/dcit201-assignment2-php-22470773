<?php
// Gerrard Nii Odartey Mills-Lamptey, 22470773, Question 1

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

$sections['Summary'] = [
    ['Courses recorded', (string) $record->getCourseCount(), true],
    ['Average', number_format($record->getAverage(), 2), true],
];

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 221', 'UGRC 110'] as $code) {
    $sections['Grades'][] = [$code, $record->getGrade($code), true];
}

try {
    $record->setName('   ');
    $sections['Protection'][] = ['Set empty name', 'Allowed', false];
} catch (InvalidArgumentException $e) {
    $sections['Protection'][] = ['Set empty name', $e->getMessage(), true];
}

try {
    $scoresProperty = new ReflectionProperty($record, 'scores');
    if ($scoresProperty->isPrivate()) {
        throw new Error('Cannot access private property StudentRecord::$scores from global scope');
    }
    $scoresProperty->getValue($record);
    $sections['Protection'][] = ['Read $scores from outside', 'Allowed', false];
} catch (Error $e) {
    $sections['Protection'][] = ['Read $scores from outside', $e->getMessage(), true];
}

try {
    $property = 'studentId';
    $record->{$property} = '99999999';
    $sections['Protection'][] = ['Change $studentId', 'Allowed', false];
} catch (Error $e) {
    $sections['Protection'][] = ['Change $studentId', $e->getMessage(), true];
}

function escapeHtml(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Record - Encapsulation</title>
</head>
<body>
    <main>
        <h1>Student Record</h1>
        <p><strong>Student ID:</strong> <?= escapeHtml($record->studentId) ?></p>
        <p><strong>Name:</strong> <?= escapeHtml($record->getName()) ?></p>

        <?php foreach ($sections as $heading => $rows): ?>
            <section>
                <h2><?= escapeHtml($heading) ?></h2>
                <table>
                    <tbody>
                        <?php foreach ($rows as [$label, $value, $passes]): ?>
                            <tr>
                                <th scope="row"><?= escapeHtml($label) ?></th>
                                <td><?= escapeHtml((string) $value) ?></td>
                                <td><?= $passes ? 'PASS' : 'FAIL' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        <?php endforeach; ?>
    </main>
</body>
</html>