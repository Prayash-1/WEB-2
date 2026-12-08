<?php
$records = [
    ["roll"=>11, "name"=>"aarav ", "course"=>"BIM", "marks"=>78],
    ["roll"=>12, "name"=>"pooja ", "course"=>"BIM", "marks"=>92],
    ["roll"=>13, "name"=>"bikram ", "course"=>"BIT", "marks"=>68],
    ["roll"=>14, "name"=>"anita ", "course"=>"BIM", "marks"=>86],
    ["roll"=>15, "name"=>"roshan ", "course"=>"BIT", "marks"=>81]
];

foreach ($records as &$st) {
    $st['name'] = ucwords(strtolower($st['name']));
}
unset($st);

$findRoll = 13;
foreach ($records as $st) {
    if ($st['roll'] == $findRoll) {
        echo "Found: " . $st['name'] . "<br>";
    }
}

usort($records, function($x, $y) {
    return $y['marks'] <=> $x['marks'];
});

$pts = array_column($records, 'marks');
echo "Average marks: " . array_sum($pts) / count($pts);

echo "<table border='1' cellpadding='6'>";
echo "<tr><th>Roll</th><th>Name</th><th>Course</th><th>Marks</th></tr>";

foreach ($records as $st) {
    echo "<tr>";
    echo "<td>".$st['roll']."</td>";
    echo "<td>".$st['name']."</td>";
    echo "<td>".$st['course']."</td>";
    echo "<td>".$st['marks']."</td>";
    echo "</tr>";
}
echo "</table>";
?>