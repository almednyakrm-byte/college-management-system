<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الكليات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-slate-900">نظام إدارة الكليات</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism p-4 mb-4">
            <h2 class="text-2xl font-bold text-slate-900">مرحباً بكم</h2>
            <p class="text-gray-600">نظام إدارة الكليات يتيح لك إدارة طلابك، محاضراتك، امتحاناتك، ودرجاتك بسهولة.</p>
        </div>
        <div class="glassmorphism p-4 mb-4">
            <h2 class="text-2xl font-bold text-slate-900">إحصائيات</h2>
            <div class="stats-grid">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-slate-900">طلاب</h3>
                    <p class="text-gray-600" id="students-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-slate-900">محاضرات</h3>
                    <p class="text-gray-600" id="lessons-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-slate-900">امتحانات</h3>
                    <p class="text-gray-600" id="exams-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-slate-900">درجات</h3>
                    <p class="text-gray-600" id="grades-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism p-4 mb-4">
            <h2 class="text-2xl font-bold text-slate-900">إدارة</h2>
            <div class="flex justify-between items-center mb-4">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='students.php'">طلاب</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='lessons.php'">محاضرات</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='exams.php'">امتحانات</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='grades.php'">درجات</button>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('students-count').innerHTML = data.students_count;
                document.getElementById('lessons-count').innerHTML = data.lessons_count;
                document.getElementById('exams-count').innerHTML = data.exams_count;
                document.getElementById('grades-count').innerHTML = data.grades_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium glassmorphism card layout with a specific color palette. It also includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a Javascript API call from the backend files.