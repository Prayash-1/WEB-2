<?php
$info = [
    'name' => 'Gita Sharma',
    'address' => 'Bhaktapur',
    'email' => 'gita@sharma.com',
    'phone' => 98123456,
    'website' => 'www.gitasharma.com'
];

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Information</th><th>Details</th></tr>";

foreach ($info as $key => $value) {
    echo "<tr>";
    echo "<td>" . ucfirst($key) . "</td>";
    echo "<td>" . htmlspecialchars((string)$value) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>