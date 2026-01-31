# 📚 Unit 5: Working with Web Forms - Complete Study Guide

## 📖 Table of Contents
- [Introduction](#introduction)
- [Learning Objectives](#learning-objectives)
- [Prerequisites](#prerequisites)
- [Project Structure](#project-structure)
- [Setup Instructions](#setup-instructions)
- [Topic Breakdown](#topic-breakdown)
  - [5.1 Creating Simple Web Form](#51-creating-simple-web-form)
  - [5.2 Creating Multipage Web Form](#52-creating-multipage-web-form)
  - [5.3 Retrieving Form Data (GET vs POST)](#53-retrieving-form-data-get-vs-post)
  - [5.4 Storing Form Data to CSV](#54-storing-form-data-to-csv)
  - [5.5 Reading CSV and Displaying as HTML Table](#55-reading-csv-and-displaying-as-html-table)
- [Key Concepts](#key-concepts)
- [Common Issues & Solutions](#common-issues--solutions)
- [Practice Exercises](#practice-exercises)
- [Additional Resources](#additional-resources)

---

## 🎯 Introduction

Welcome to Unit 5! In this unit, you'll learn everything about working with web forms - from creating simple forms to storing and retrieving data using CSV files. This is a crucial skill for web development as forms are the primary way users interact with web applications.

**What You'll Build:**
- A simple registration form
- A multi-page student registration system
- A data storage system using CSV files
- A complete CRUD (Create, Read) application

---

## 🎓 Learning Objectives

By the end of this unit, you will be able to:

✅ Create HTML forms with various input types (text, email, radio, checkbox, select)  
✅ Understand and implement multipage forms using PHP sessions  
✅ Differentiate between GET and POST methods and use them appropriately  
✅ Store form data permanently in CSV files  
✅ Read CSV files and display data in HTML tables  
✅ Implement basic form validation  
✅ Handle user input securely (prevent XSS attacks)  

---

## 📋 Prerequisites

Before starting this unit, make sure you have:

1. **Basic HTML Knowledge**
   - HTML tags and structure
   - Form elements (input, select, textarea)

2. **Basic PHP Knowledge**
   - Variables and data types
   - Arrays
   - Control structures (if, while, for)
   - Functions

3. **Software Requirements**
   - XAMPP, WAMP, or MAMP (local server)
   - Text editor (VS Code, Sublime Text, or any IDE)
   - Web browser (Chrome, Firefox)

---

## 📁 Project Structure

```
unit-5-web-forms/
│
├── README.md                          # This file - Your complete guide
│
├── 5.1-simple-form/
│   ├── simple-form.html              # Basic single-page form
│   └── process-form.php              # Processes simple form data
│
├── 5.2-multipage-form/
│   ├── page1.php                     # Step 1: Personal Information
│   ├── page2.php                     # Step 2: Contact Information
│   ├── page3.php                     # Step 3: Education Information
│   └── save-registration.php         # Saves all data to CSV
│
├── 5.3-get-post-demo/
│   ├── demo-methods.html             # Demonstrates GET vs POST
│   └── retrieve-data.php             # Shows how to retrieve data
│
├── 5.4-csv-storage/
│   └── save-to-csv.php               # Example of saving to CSV
│
├── 5.5-display-data/
│   ├── view-registrations.php        # Displays all registrations
│   └── export-csv.php                # Downloads CSV file
│
├── data/
│   └── registrations.csv             # Auto-generated data file
│
└── assets/
    ├── css/
    │   └── style.css                 # Optional: External CSS
    └── js/
        └── script.js                 # Optional: External JavaScript
```

---

## ⚙️ Setup Instructions

### Step 1: Install Local Server

**For Windows:**
1. Download [XAMPP](https://www.apachefriends.org/)
2. Install XAMPP
3. Start Apache from XAMPP Control Panel

**For Mac:**
1. Download [MAMP](https://www.mamp.info/)
2. Install MAMP
3. Start servers from MAMP

### Step 2: Set Up Project

1. **Locate your htdocs folder:**
   - XAMPP: `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac)
   - MAMP: `/Applications/MAMP/htdocs/` (Mac)

2. **Create project folder:**
   ```bash
   # Navigate to htdocs
   cd C:\xampp\htdocs\    # Windows
   cd /Applications/XAMPP/htdocs/    # Mac with XAMPP
   
   # Create project folder
   mkdir unit-5-web-forms
   cd unit-5-web-forms
   ```

3. **Copy all provided files** into the folder following the structure above

4. **Set folder permissions** (Important for CSV file creation):
   - Right-click on `data` folder → Properties → Security
   - Give full permissions (Read, Write, Execute)

### Step 3: Access in Browser

Open your browser and navigate to:
```
http://localhost/unit-5-web-forms/
```

---

## 📚 Topic Breakdown

### 5.1 Creating Simple Web Form

#### 📄 Files: `simple-form.html`, `process-form.php`

#### What You'll Learn:
- HTML form structure
- Form input types (text, email, tel, radio, select, checkbox)
- Form attributes (action, method, name, id)
- Basic CSS styling for forms

#### Key Concepts:

**1. Form Structure:**
```html
<form action="process-form.php" method="POST">
    <!-- Form fields go here -->
</form>
```

- `action`: Where to send the form data
- `method`: How to send the data (GET or POST)

**2. Input Types:**
```html
<!-- Text Input -->
<input type="text" name="fullname" required>

<!-- Email Input (with validation) -->
<input type="email" name="email" required>

<!-- Radio Buttons -->
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female

<!-- Dropdown Select -->
<select name="course">
    <option value="BCA">BCA</option>
    <option value="CSIT">CSIT</option>
</select>

<!-- Checkbox -->
<input type="checkbox" name="terms" required>
```

**3. The `name` Attribute:**
- **CRITICAL**: The `name` attribute is how PHP identifies form data
- Without `name`, data won't be sent to the server
- Example: `<input type="text" name="username">` → Access in PHP as `$_POST['username']`

#### How It Works:

1. **User fills the form** → Enters data in input fields
2. **User clicks Submit** → Browser sends data to server
3. **Server receives data** → PHP processes using `$_POST`
4. **Server responds** → Displays confirmation or error

#### Try It Yourself:

1. Open `simple-form.html` in browser
2. Fill out the form
3. Submit and see the data displayed
4. View `process-form.php` source code
5. Modify the form - add new fields

#### 💡 Important Notes:

- Always use `required` attribute for mandatory fields
- Use appropriate input types for better mobile experience
- The `name` attribute must match in HTML and PHP
- Use labels for accessibility: `<label for="email">Email:</label>`

---

### 5.2 Creating Multipage Web Form

#### 📄 Files: `page1.php`, `page2.php`, `page3.php`, `save-registration.php`

#### What You'll Learn:
- PHP sessions for maintaining state
- Multi-step form implementation
- Data persistence across pages
- Progress indicators

#### Key Concepts:

**1. PHP Sessions:**

Sessions allow you to store user data across multiple pages.

```php
// Start session (MUST be at the top of every page)
<?php
session_start();
?>

// Store data in session
$_SESSION['fullname'] = $_POST['fullname'];

// Retrieve data from session
$fullname = $_SESSION['fullname'];

// Destroy session (clear all data)
session_destroy();
```

**2. Why Use Sessions?**

Without sessions:
- Page 1 → Page 2: Data from Page 1 is LOST ❌

With sessions:
- Page 1 → Store in session → Page 2 → Retrieve from session ✅

**3. Flow Diagram:**

```
┌──────────┐     ┌──────────┐     ┌──────────┐     ┌──────────┐
│  Page 1  │────→│  Page 2  │────→│  Page 3  │────→│   Save   │
│ Personal │     │ Contact  │     │ Education│     │ to CSV   │
│   Info   │     │   Info   │     │   Info   │     │          │
└──────────┘     └──────────┘     └──────────┘     └──────────┘
     │                │                │                 │
     ↓                ↓                ↓                 ↓
  SESSION          SESSION          SESSION          DATABASE
   STORE            STORE            STORE           /CSV FILE
```

#### How It Works:

**Step 1 - page1.php:**
```php
<?php session_start(); ?>
<!-- User fills: Name, DOB, Gender -->
<form action="page2.php" method="POST">
    <!-- Form fields -->
</form>
```

**Step 2 - page2.php:**
```php
<?php
session_start();
// Store Page 1 data
$_SESSION['fullname'] = $_POST['fullname'];
$_SESSION['dob'] = $_POST['dob'];
$_SESSION['gender'] = $_POST['gender'];
?>
<!-- User fills: Email, Phone, Address -->
<form action="page3.php" method="POST">
    <!-- Form fields -->
</form>
```

**Step 3 - page3.php:**
```php
<?php
session_start();
// Store Page 2 data
$_SESSION['email'] = $_POST['email'];
$_SESSION['phone'] = $_POST['phone'];
$_SESSION['address'] = $_POST['address'];
?>
<!-- User fills: Education details -->
<form action="save-registration.php" method="POST">
    <!-- Form fields -->
</form>
```

**Step 4 - save-registration.php:**
```php
<?php
session_start();
// Store Page 3 data
$_SESSION['highest_education'] = $_POST['highest_education'];
$_SESSION['institution'] = $_POST['institution'];
$_SESSION['course'] = $_POST['course'];

// Now collect ALL data from session
$fullname = $_SESSION['fullname'];
$dob = $_SESSION['dob'];
$gender = $_SESSION['gender'];
$email = $_SESSION['email'];
// ... and so on

// Save to CSV
// Clear session
session_destroy();
?>
```

#### Try It Yourself:

1. Start with `page1.php`
2. Fill the form and click "Next"
3. Notice how your data persists
4. Complete all 3 pages
5. Check the generated CSV file in `data/` folder

#### 💡 Important Notes:

- **ALWAYS** call `session_start()` at the very top of PHP files
- Session data is stored on the server, not in the browser
- Clear sessions with `session_destroy()` after saving data
- Sessions expire after browser closes or timeout

#### Common Mistakes:

❌ **Wrong:**
```php
<html>
<head>
<?php session_start(); ?>  // Too late!
```

✅ **Correct:**
```php
<?php session_start(); ?>  // First line!
<html>
<head>
```

---

### 5.3 Retrieving Form Data (GET vs POST)

#### 📄 Files: `demo-methods.html`, `retrieve-data.php`

#### What You'll Learn:
- Difference between GET and POST
- When to use each method
- Security implications
- Data retrieval techniques

#### Key Concepts:

**1. GET Method:**

```html
<form action="retrieve-data.php" method="GET">
    <input type="text" name="search">
    <button type="submit">Search</button>
</form>
```

**How it works:**
- Data is sent in the URL
- Example: `retrieve-data.php?search=hello&page=1`
- Visible in browser address bar
- Can be bookmarked

**Retrieve in PHP:**
```php
$search = $_GET['search'];
$page = $_GET['page'];
```

**2. POST Method:**

```html
<form action="retrieve-data.php" method="POST">
    <input type="password" name="password">
    <button type="submit">Login</button>
</form>
```

**How it works:**
- Data is sent in HTTP request body
- NOT visible in URL
- Cannot be bookmarked
- More secure than GET

**Retrieve in PHP:**
```php
$password = $_POST['password'];
```

**3. Comparison Table:**

| Feature | GET | POST |
|---------|-----|------|
| **Visibility** | Visible in URL | Hidden from URL |
| **Security** | ❌ Less secure | ✅ More secure |
| **Data Size** | Limited (~2048 chars) | Unlimited |
| **Bookmarkable** | ✅ Yes | ❌ No |
| **Browser History** | ✅ Saved | ❌ Not saved |
| **Cache** | ✅ Can be cached | ❌ Not cached |
| **Use Cases** | Search, filters, pagination | Login, registration, file upload |

**4. When to Use Each:**

**Use GET for:**
✅ Search queries  
✅ Filters and sorting  
✅ Pagination  
✅ Sharing URLs  
✅ Non-sensitive data  

**Use POST for:**
✅ Passwords  
✅ Personal information  
✅ File uploads  
✅ Large amounts of data  
✅ Database modifications  

**5. Security Best Practice:**

**ALWAYS sanitize user input:**

```php
// ❌ DANGEROUS - vulnerable to XSS attacks
echo $_POST['username'];

// ✅ SAFE - prevents XSS attacks
echo htmlspecialchars($_POST['username']);
```

**What is XSS?**
- Cross-Site Scripting attack
- Attacker injects malicious code
- `htmlspecialchars()` converts special characters to HTML entities

Example:
```php
// User input: <script>alert('Hacked!');</script>

// Without sanitization:
echo $_POST['input'];  // Executes the script! ❌

// With sanitization:
echo htmlspecialchars($_POST['input']);
// Output: &lt;script&gt;alert('Hacked!');&lt;/script&gt;
// Displays as text, doesn't execute ✅
```

**6. Complete Example:**

```php
<?php
// Check which method was used
$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // Retrieve GET data
    if (isset($_GET['username'])) {
        $username = htmlspecialchars($_GET['username']);
        echo "Username: $username";
    }
    
} elseif ($method == 'POST') {
    // Retrieve POST data
    if (isset($_POST['username'])) {
        $username = htmlspecialchars($_POST['username']);
        echo "Username: $username";
    }
}

// Or use $_REQUEST for both GET and POST
$data = htmlspecialchars($_REQUEST['username']);
```

#### Try It Yourself:

1. Open `demo-methods.html`
2. Try the GET form - notice the URL changes
3. Try the POST form - URL stays the same
4. Open browser DevTools → Network tab
5. Submit both forms and compare the requests

#### 💡 Important Notes:

- GET is NOT inherently "insecure" - it's just visible
- POST is NOT inherently "secure" - always use HTTPS
- Use `isset()` to check if data exists before accessing
- Never trust user input - always validate and sanitize

---

### 5.4 Storing Form Data to CSV

#### 📄 Files: `save-registration.php`, `save-to-csv.php`

#### What You'll Learn:
- CSV file format
- File operations (open, write, close)
- Creating and appending to files
- File permissions

#### Key Concepts:

**1. What is CSV?**

CSV = Comma-Separated Values

Example CSV file:
```csv
Name,Email,Phone
John Doe,john@example.com,1234567890
Jane Smith,jane@example.com,9876543210
```

**Structure:**
- First row: Headers (column names)
- Other rows: Data
- Columns separated by commas
- Each row on a new line

**2. PHP File Operations:**

```php
// Open file
$file = fopen('data.csv', 'w');  // Write mode (overwrites)
$file = fopen('data.csv', 'a');  // Append mode (adds to end)
$file = fopen('data.csv', 'r');  // Read mode

// Write to file
fputcsv($file, $dataArray);      // Writes array as CSV row

// Read from file
$row = fgetcsv($file);           // Reads one CSV row as array

// Close file
fclose($file);
```

**3. File Modes Explained:**

| Mode | Description | If File Exists | If File Doesn't Exist |
|------|-------------|----------------|----------------------|
| `'r'` | Read only | Opens it | Error ❌ |
| `'w'` | Write only | Deletes content | Creates it |
| `'a'` | Append | Keeps content | Creates it |
| `'r+'` | Read & Write | Opens it | Error ❌ |

**4. Complete Save Process:**

```php
<?php
// Step 1: Prepare data
$data = [
    'John Doe',
    'john@example.com',
    '1234567890',
    'BCA'
];

// Step 2: Define filename
$filename = 'registrations.csv';

// Step 3: Check if file exists (for headers)
if (!file_exists($filename)) {
    // File doesn't exist - create with headers
    $file = fopen($filename, 'w');
    $headers = ['Name', 'Email', 'Phone', 'Course'];
    fputcsv($file, $headers);
    fclose($file);
}

// Step 4: Open file in append mode
$file = fopen($filename, 'a');

// Step 5: Check if file opened successfully
if ($file === false) {
    die("Error: Cannot open file for writing.");
}

// Step 6: Write data
if (fputcsv($file, $data)) {
    echo "Data saved successfully!";
} else {
    echo "Error saving data!";
}

// Step 7: Close file
fclose($file);
?>
```

**5. Why Close Files?**

```php
// ❌ BAD - File not closed
$file = fopen('data.csv', 'w');
fputcsv($file, $data);
// Forgot fclose($file);

// Problems:
// - File may be locked
// - Data may not be fully written
// - Memory leak
// - Other processes can't access the file
```

```php
// ✅ GOOD - File properly closed
$file = fopen('data.csv', 'w');
fputcsv($file, $data);
fclose($file);
```

**6. Error Handling:**

```php
// Check if file opened
$file = fopen('data.csv', 'a');
if ($file === false) {
    die("Cannot open file!");
}

// Check if write succeeded
if (!fputcsv($file, $data)) {
    echo "Write failed!";
}

// Always close
fclose($file);
```

**7. Real-World Example:**

```php
<?php
// Collect form data
$fullname = htmlspecialchars($_POST['fullname']);
$email = htmlspecialchars($_POST['email']);
$phone = htmlspecialchars($_POST['phone']);
$course = htmlspecialchars($_POST['course']);

// Prepare data array
$data = [
    $fullname,
    $email,
    $phone,
    $course,
    date('Y-m-d H:i:s')  // Timestamp
];

$filename = 'data/registrations.csv';

// Ensure data directory exists
if (!file_exists('data')) {
    mkdir('data', 0777, true);
}

// Add headers if new file
if (!file_exists($filename)) {
    $file = fopen($filename, 'w');
    $headers = ['Name', 'Email', 'Phone', 'Course', 'Date'];
    fputcsv($file, $headers);
    fclose($file);
}

// Append data
$file = fopen($filename, 'a');

if ($file && fputcsv($file, $data)) {
    fclose($file);
    echo "Registration successful!";
} else {
    fclose($file);
    echo "Registration failed!";
}
?>
```

#### Try It Yourself:

1. Fill out the registration form
2. Submit the form
3. Check `data/registrations.csv` file
4. Open the CSV in Excel or text editor
5. Submit another registration
6. See how new data is appended

#### 💡 Important Notes:

- CSV files can be opened in Excel, Google Sheets
- Always close files after opening
- Use append mode (`'a'`) to add data without deleting existing data
- Check file permissions if you get "permission denied" error
- Store CSV files outside public directory for security

#### Common Issues:

**Issue 1: Permission Denied**
```
Solution: Right-click folder → Properties → Security → 
Give write permissions
```

**Issue 2: File Not Found**
```php
// Create directory if it doesn't exist
if (!file_exists('data')) {
    mkdir('data', 0777, true);
}
```

**Issue 3: Data Not Saving**
```php
// Always check if operations succeed
if (!fputcsv($file, $data)) {
    echo "Error: " . error_get_last()['message'];
}
```

---

### 5.5 Reading CSV and Displaying as HTML Table

#### 📄 Files: `view-registrations.php`, `export-csv.php`

#### What You'll Learn:
- Reading CSV files line by line
- Converting CSV data to HTML tables
- Dynamic table generation
- File download functionality

#### Key Concepts:

**1. Reading CSV Files:**

```php
// Open file in read mode
$file = fopen('data.csv', 'r');

// Read one line
$row = fgetcsv($file);  // Returns array

// Read all lines
while (($row = fgetcsv($file)) !== false) {
    // Process each row
    print_r($row);
}

// Close file
fclose($file);
```

**2. Understanding fgetcsv():**

```php
// CSV file content:
// Name,Email,Phone
// John,john@email.com,123456

$file = fopen('data.csv', 'r');

// First read
$row1 = fgetcsv($file);
// Result: ['Name', 'Email', 'Phone']

// Second read
$row2 = fgetcsv($file);
// Result: ['John', 'john@email.com', '123456']

// Third read
$row3 = fgetcsv($file);
// Result: false (end of file)

fclose($file);
```

**3. Complete Read Process:**

```php
<?php
$filename = 'registrations.csv';

// Check if file exists
if (!file_exists($filename)) {
    echo "No data available.";
    exit;
}

// Open file
$file = fopen($filename, 'r');

// Storage arrays
$headers = [];
$data = [];
$rowNumber = 0;

// Read line by line
while (($row = fgetcsv($file)) !== false) {
    if ($rowNumber == 0) {
        // First row = headers
        $headers = $row;
    } else {
        // Other rows = data
        $data[] = $row;
    }
    $rowNumber++;
}

// Close file
fclose($file);

// Now you have:
// $headers = ['Name', 'Email', 'Phone']
// $data = [
//     ['John', 'john@email.com', '123456'],
//     ['Jane', 'jane@email.com', '789012']
// ]
?>
```

**4. Generating HTML Table:**

```php
<table border="1">
    <thead>
        <tr>
            <?php foreach ($headers as $header): ?>
                <th><?php echo htmlspecialchars($header); ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data as $row): ?>
            <tr>
                <?php foreach ($row as $cell): ?>
                    <td><?php echo htmlspecialchars($cell); ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
```

**5. Step-by-Step Table Generation:**

```php
// Step 1: Start table
echo "<table>";

// Step 2: Create header row
echo "<thead><tr>";
foreach ($headers as $header) {
    echo "<th>" . htmlspecialchars($header) . "</th>";
}
echo "</tr></thead>";

// Step 3: Create data rows
echo "<tbody>";
foreach ($data as $row) {
    echo "<tr>";
    foreach ($row as $cell) {
        echo "<td>" . htmlspecialchars($cell) . "</td>";
    }
    echo "</tr>";
}
echo "</tbody>";

// Step 4: Close table
echo "</table>";
```

**6. Adding Search Functionality:**

```html
<!-- HTML Search Box -->
<input type="text" id="searchInput" onkeyup="searchTable()" 
       placeholder="Search...">

<table id="dataTable">
    <!-- Table content -->
</table>

<script>
function searchTable() {
    // Get search term
    let input = document.getElementById("searchInput");
    let filter = input.value.toUpperCase();
    let table = document.getElementById("dataTable");
    let rows = table.getElementsByTagName("tr");
    
    // Loop through rows (skip header row)
    for (let i = 1; i < rows.length; i++) {
        let found = false;
        let cells = rows[i].getElementsByTagName("td");
        
        // Check each cell
        for (let j = 0; j < cells.length; j++) {
            let cellText = cells[j].textContent || cells[j].innerText;
            if (cellText.toUpperCase().indexOf(filter) > -1) {
                found = true;
                break;
            }
        }
        
        // Show/hide row
        rows[i].style.display = found ? "" : "none";
    }
}
</script>
```

**7. File Download (Export CSV):**

```php
<?php
// export-csv.php

$filename = 'data/registrations.csv';

// Check if file exists
if (!file_exists($filename)) {
    die("No data to export.");
}

// Set headers for download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="export-' 
       . date('Y-m-d') . '.csv"');
header('Pragma: no-cache');
header('Expires: 0');

// Output file content
readfile($filename);
exit;
?>
```

**Understanding Headers:**
- `Content-Type: text/csv` → Tells browser it's a CSV file
- `Content-Disposition: attachment` → Forces download instead of display
- `filename="..."` → Suggests filename for download
- `readfile()` → Outputs file content directly

**8. Complete Example with Styling:**

```php
<!DOCTYPE html>
<html>
<head>
    <title>View Registrations</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>
    <h1>All Registrations</h1>
    
    <?php
    $file = fopen('registrations.csv', 'r');
    $rowNum = 0;
    
    echo "<table>";
    while (($row = fgetcsv($file)) !== false) {
        if ($rowNum == 0) {
            // Header row
            echo "<thead><tr>";
            foreach ($row as $cell) {
                echo "<th>" . htmlspecialchars($cell) . "</th>";
            }
            echo "</tr></thead><tbody>";
        } else {
            // Data row
            echo "<tr>";
            foreach ($row as $cell) {
                echo "<td>" . htmlspecialchars($cell) . "</td>";
            }
            echo "</tr>";
        }
        $rowNum++;
    }
    echo "</tbody></table>";
    
    fclose($file);
    ?>
    
    <a href="export-csv.php">Download CSV</a>
</body>
</html>
```


## 📚 Additional Resources

### Documentation
- [PHP Manual - File System](https://www.php.net/manual/en/book.filesystem.php)
- [PHP Manual - Sessions](https://www.php.net/manual/en/book.session.php)
- [MDN - HTML Forms](https://developer.mozilla.org/en-US/docs/Learn/Forms)


### Practice Platforms
- [W3Schools PHP Tutorial](https://www.w3schools.com/php/)
- [PHP Exercises](https://www.w3resource.com/php-exercises/)


**Good luck with your studies!** 🚀