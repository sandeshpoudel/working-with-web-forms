<?php
$filename = 'registrations.csv';

// Check if file exists
if (!file_exists($filename)) {
    die("No data available to export.");
}

// Set headers to download file
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="student-registrations-' . date('Y-m-d') . '.csv"');

// Read and output file
readfile($filename);
exit;
?>