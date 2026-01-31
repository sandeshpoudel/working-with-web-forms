<?php
session_start();

// Store data from page 3
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['highest_education'] = $_POST['highest_education'];
    $_SESSION['institution'] = $_POST['institution'];
    $_SESSION['course'] = $_POST['course'];
}

// Collect all data from session
$fullname = $_SESSION['fullname'] ?? '';
$dob = $_SESSION['dob'] ?? '';
$gender = $_SESSION['gender'] ?? '';
$email = $_SESSION['email'] ?? '';
$phone = $_SESSION['phone'] ?? '';
$address = $_SESSION['address'] ?? '';
$highest_education = $_SESSION['highest_education'] ?? '';
$institution = $_SESSION['institution'] ?? '';
$course = $_SESSION['course'] ?? '';

// Prepare data array
$data = [
    $fullname,
    $dob,
    $gender,
    $email,
    $phone,
    $address,
    $highest_education,
    $institution,
    $course,
    date('Y-m-d H:i:s') // Registration timestamp
];

// Define CSV file name
$filename = 'registrations.csv';

// Check if file exists, if not create with headers
if (!file_exists($filename)) {
    $headers = [
        'Full Name',
        'Date of Birth',
        'Gender',
        'Email',
        'Phone',
        'Address',
        'Highest Education',
        'Institution',
        'Course',
        'Registration Date'
    ];
    
    // Open file in write mode
    $file = fopen($filename, 'w');
    
    // Write headers
    fputcsv($file, $headers);
    
    // Close file
    fclose($file);
}

// Open file in append mode
$file = fopen($filename, 'a');

// Check if file opened successfully
if ($file === false) {
    die("Error: Unable to open file for writing.");
}

// Write data to CSV
if (fputcsv($file, $data)) {
    $success = true;
} else {
    $success = false;
}

// Close file
fclose($file);

// Clear session data
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration <?php echo $success ? 'Successful' : 'Failed'; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .message-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .success {
            color: #4CAF50;
        }
        .error {
            color: #f44336;
        }
        .icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        h2 {
            margin: 0 0 20px 0;
        }
        .data-summary {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 4px;
            margin: 20px 0;
            text-align: left;
        }
        .data-row {
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        .data-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 180px;
        }
        .value {
            color: #333;
        }
        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="message-container">
        <?php if ($success): ?>
            <div class="icon success">✅</div>
            <h2 class="success">Registration Successful!</h2>
            <p>Your registration has been saved successfully.</p>
            
            <div class="data-summary">
                <h3>Registration Summary:</h3>
                <div class="data-row">
                    <span class="label">Full Name:</span>
                    <span class="value"><?php echo htmlspecialchars($fullname); ?></span>
                </div>
                <div class="data-row">
                    <span class="label">Date of Birth:</span>
                    <span class="value"><?php echo htmlspecialchars($dob); ?></span>
                </div>
                <div class="data-row">
                    <span class="label">Gender:</span>
                    <span class="value"><?php echo htmlspecialchars($gender); ?></span>
                </div>
                <div class="data-row">
                    <span class="label">Email:</span>
                    <span class="value"><?php echo htmlspecialchars($email); ?></span>
                </div>
                <div class="data-row">
                    <span class="label">Phone:</span>
                    <span class="value"><?php echo htmlspecialchars($phone); ?></span>
                </div>
                <div class="data-row">
                    <span class="label">Address:</span>
                    <span class="value"><?php echo htmlspecialchars($address); ?></span>
                </div>
                <div class="data-row">
                    <span class="label">Highest Education:</span>
                    <span class="value"><?php echo htmlspecialchars($highest_education); ?></span>
                </div>
                <div class="data-row">
                    <span class="label">Institution:</span>
                    <span class="value"><?php echo htmlspecialchars($institution); ?></span>
                </div>
                <div class="data-row">
                    <span class="label">Course:</span>
                    <span class="value"><?php echo htmlspecialchars($course); ?></span>
                </div>
            </div>
            
            <a href="view-registrations.php" class="button">View All Registrations</a>
            <a href="page1.php" class="button" style="background-color: #2196F3;">New Registration</a>
            
        <?php else: ?>
            <div class="icon error">❌</div>
            <h2 class="error">Registration Failed!</h2>
            <p>There was an error saving your registration. Please try again.</p>
            <a href="page1.php" class="button" style="background-color: #f44336;">Try Again</a>
        <?php endif; ?>
    </div>

    <?php if ($success): ?>
    <div class="message-container" style="margin-top: 20px;">
        <h3>📝 How CSV Storage Works:</h3>
        <div class="data-summary" style="text-align: left;">
            <pre style="background: #272822; color: #f8f8f2; padding: 15px; border-radius: 4px; overflow-x: auto;">
// 1. Check if file exists, create with headers if not
if (!file_exists($filename)) {
    $headers = ['Name', 'Email', 'Phone',...];
    $file = fopen($filename, 'w');
    fputcsv($file, $headers);
    fclose($file);
}

// 2. Open file in append mode
$file = fopen($filename, 'a');

// 3. Write data as CSV row
$data = [$name, $email, $phone,...];
fputcsv($file, $data);

// 4. Close file
fclose($file);
            </pre>
            <ul>
                <li><strong>fopen($file, 'w'):</strong> Opens file in write mode (creates new)</li>
                <li><strong>fopen($file, 'a'):</strong> Opens file in append mode (adds to existing)</li>
                <li><strong>fputcsv():</strong> Writes array data as CSV format</li>
                <li><strong>fclose():</strong> Closes the file (important!)</li>
            </ul>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>