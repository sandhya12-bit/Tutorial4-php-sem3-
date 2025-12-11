<?php
// 1. Simulate form data
$name = "John Doe";
$email = "john@example.com";
$message = "Hello there!";

// 2. Sanitize input
$name = htmlspecialchars(trim($name));
$email = htmlspecialchars(trim($email));
$message = htmlspecialchars(trim($message));

// 3. Format as CSV line
$timestamp = date("Y-m-d H:i:s");
$line = "$timestamp, $name, $email, $message\n";

// 4. Append to contacts.csv
file_put_contents("contacts.csv", $line, FILE_APPEND);

// 5. Read and display all contacts in an HTML table
$rows = file("contacts.csv", FILE_IGNORE_NEW_LINES);

echo "<h2>Contact Logs</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr>
        <th>Timestamp</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
     </tr>";

foreach ($rows as $row) {
    $cols = explode(",", $row);  // split by comma
    echo "<tr>";
    foreach ($cols as $col) {
        echo "<td>" . trim($col) . "</td>";
    }
    echo "</tr>";
}

echo "</table>";
?>
