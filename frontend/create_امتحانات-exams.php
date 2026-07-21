**create_امتحانات-exams.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $exam_name = trim($_POST['exam_name']);
    $exam_description = trim($_POST['exam_description']);
    $exam_date = trim($_POST['exam_date']);
    $exam_time = trim($_POST['exam_time']);

    if (!empty($exam_name) && !empty($exam_description) && !empty($exam_date) && !empty($exam_time)) {
        // Insert data into database
        $query = "INSERT INTO exams (exam_name, exam_description, exam_date, exam_time) VALUES (?, ?, ?, ?)";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("ssss", $exam_name, $exam_description, $exam_date, $exam_time);
        $stmt->execute();
        $stmt->close();

        // Redirect back to list page
        header('Location: list_امتحانات.php');
        exit;
    } else {
        $error = 'Please fill in all fields.';
    }
}

// Close database connection
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة امتحان جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1a1a1a;
        }
        .text-indigo-500 {
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 mt-4 bg-slate-900 rounded-lg shadow-md">
        <h1 class="text-3xl text-indigo-500 font-bold mb-4">إضافة امتحان جديد</h1>
        <form id="exam-form" class="w-full max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
            <div class="mb-4">
                <label for="exam_name" class="block text-gray-700 text-sm font-bold mb-2">اسم الامتحان</label>
                <input type="text" id="exam_name" name="exam_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="اسم الامتحان">
            </div>
            <div class="mb-4">
                <label for="exam_description" class="block text-gray-700 text-sm font-bold mb-2">وصف الامتحان</label>
                <textarea id="exam_description" name="exam_description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="وصف الامتحان"></textarea>
            </div>
            <div class="mb-4">
                <label for="exam_date" class="block text-gray-700 text-sm font-bold mb-2">تاريخ الامتحان</label>
                <input type="date" id="exam_date" name="exam_date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="تاريخ الامتحان">
            </div>
            <div class="mb-4">
                <label for="exam_time" class="block text-gray-700 text-sm font-bold mb-2">وقت الامتحان</label>
                <input type="time" id="exam_time" name="exam_time" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="وقت الامتحان">
            </div>
            <button type="submit" id="submit-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#exam-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/امتحانات-exams.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_امتحانات.php';
                        } else {
                            alert('Error: ' + response);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

**backend/امتحانات-exams.php**

<?php
// Include database connection
require_once '../config/db.php';

// Check if form data has been submitted
if (isset($_POST['exam_name']) && isset($_POST['exam_description']) && isset($_POST['exam_date']) && isset($_POST['exam_time'])) {
    // Insert data into database
    $query = "INSERT INTO exams (exam_name, exam_description, exam_date, exam_time) VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ssss", $_POST['exam_name'], $_POST['exam_description'], $_POST['exam_date'], $_POST['exam_time']);
    $stmt->execute();
    $stmt->close();

    // Return success message
    echo 'success';
} else {
    // Return error message
    echo 'Error: Invalid form data.';
}
?>