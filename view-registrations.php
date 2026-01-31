<?php
$filename = 'registrations.csv';

// Check if file exists
if (!file_exists($filename)) {
    $fileExists = false;
    $registrations = [];
} else {
    $fileExists = true;
    
    // Open file in read mode
    $file = fopen($filename, 'r');
    
    // Read all data
    $registrations = [];
    $headers = [];
    $rowNumber = 0;
    
    while (($row = fgetcsv($file)) !== false) {
        if ($rowNumber == 0) {
            // First row is headers
            $headers = $row;
        } else {
            // Data rows
            $registrations[] = $row;
        }
        $rowNumber++;
    }
    
    // Close file
    fclose($file);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Registrations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
        }
        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            flex: 1;
            margin: 0 10px;
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
        }
        .stat-label {
            font-size: 14px;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        tbody tr:hover {
            background-color: #f5f5f5;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .no-data {
            text-align: center;
            padding: 50px;
            color: #999;
        }
        .no-data-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        .actions {
            margin-top: 30px;
            text-align: center;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            margin: 0 10px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }
        .button:hover {
            background-color: #45a049;
        }
        .button.secondary {
            background-color: #2196F3;
        }
        .button.secondary:hover {
            background-color: #0b7dda;
        }
        .search-box {
            margin-bottom: 20px;
            text-align: right;
        }
        #searchInput {
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-male {
            background-color: #2196F3;
            color: white;
        }
        .badge-female {
            background-color: #E91E63;
            color: white;
        }
        .badge-other {
            background-color: #9C27B0;
            color: white;
        }
        .code-section {
            background: #272822;
            color: #f8f8f2;
            padding: 20px;
            border-radius: 4px;
            margin: 30px 0;
            overflow-x: auto;
        }
        .code-section h3 {
            color: #f8f8f2;
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Student Registrations</h1>
        <p class="subtitle">All registered students in the system</p>

        <?php if ($fileExists && count($registrations) > 0): ?>
            <div class="stats">
                <div class="stat-box">
                    <div class="stat-number"><?php echo count($registrations); ?></div>
                    <div class="stat-label">Total Registrations</div>
                </div>
                <div class="stat-box" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="stat-number"><?php echo count($headers); ?></div>
                    <div class="stat-label">Data Fields</div>
                </div>
                <div class="stat-box" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="stat-number"><?php echo date('Y'); ?></div>
                    <div class="stat-label">Current Year</div>
                </div>
            </div>

            <div class="search-box">
                <input type="text" id="searchInput" placeholder="🔍 Search registrations..." onkeyup="searchTable()">
            </div>

            <div style="overflow-x: auto;">
                <table id="registrationTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <?php foreach ($headers as $header): ?>
                                <th><?php echo htmlspecialchars($header); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($registrations as $index => $registration): ?>
                            <tr>
                                <td><strong><?php echo $index + 1; ?></strong></td>
                                <?php foreach ($registration as $colIndex => $field): ?>
                                    <td>
                                        <?php 
                                        // Special formatting for gender
                                        if ($headers[$colIndex] == 'Gender') {
                                            $badgeClass = 'badge-' . strtolower($field);
                                            echo "<span class='badge $badgeClass'>" . htmlspecialchars($field) . "</span>";
                                        } else {
                                            echo htmlspecialchars($field);
                                        }
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="code-section">
                <h3>📝 How We Read the CSV File:</h3>
                <pre>
// Open file in read mode
$file = fopen('registrations.csv', 'r');

// Read data row by row
$headers = [];
$data = [];
$rowNumber = 0;

while (($row = fgetcsv($file)) !== false) {
    if ($rowNumber == 0) {
        $headers = $row;  // First row = headers
    } else {
        $data[] = $row;   // Other rows = data
    }
    $rowNumber++;
}

// Close file
fclose($file);

// Display in HTML table
foreach ($data as $row) {
    echo "&lt;tr&gt;";
    foreach ($row as $cell) {
        echo "&lt;td&gt;" . htmlspecialchars($cell) . "&lt;/td&gt;";
    }
    echo "&lt;/tr&gt;";
}
                </pre>
            </div>

        <?php else: ?>
            <div class="no-data">
                <div class="no-data-icon">📭</div>
                <h2>No Registrations Yet</h2>
                <p>There are no registrations in the system. Start by adding your first registration!</p>
            </div>
        <?php endif; ?>

        <div class="actions">
            <a href="page1.php" class="button">➕ New Registration</a>
            <a href="demo-methods.html" class="button secondary">🔙 Back to Demo</a>
            <?php if ($fileExists && count($registrations) > 0): ?>
                <a href="export-csv.php" class="button" style="background-color: #FF9800;">📥 Download CSV</a>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function searchTable() {
            // Get search input
            var input = document.getElementById("searchInput");
            var filter = input.value.toUpperCase();
            var table = document.getElementById("registrationTable");
            var tr = table.getElementsByTagName("tr");

            // Loop through all table rows
            for (var i = 1; i < tr.length; i++) {
                var found = false;
                var td = tr[i].getElementsByTagName("td");
                
                // Loop through all columns
                for (var j = 0; j < td.length; j++) {
                    if (td[j]) {
                        var txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                
                // Show/hide row based on search
                if (found) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>