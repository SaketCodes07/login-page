<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $reached = $_POST['reached'] ?? '';

    $file = 'data.csv';

    // Open file for appending
    $fp = fopen($file, 'a');

    // If file is new, add headers first
    if (filesize($file) === 0) {
        fputcsv($fp, ['Email', 'Reached Us']);
    }

    // Add the data row
    fputcsv($fp, [$email, $reached]);

    fclose($fp);

    echo "Thank you! Your response has been recorded.";
} else {
    echo "Invalid request.";
}
