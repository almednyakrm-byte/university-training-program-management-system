<?php
session_start();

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
    <title>نظام إدارة برامج التدريب في الجامعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .stats-grid div {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .stats-grid div h2 {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
        }
        .stats-grid div p {
            color: #fff;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="glassmorphism-card mx-auto p-4 mt-4">
        <h2 class="text-3xl text-slate-900 font-bold mb-4">نظام إدارة برامج التدريب في الجامعات</h2>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>
    <div class="glassmorphism-card mx-auto p-4 mt-4">
        <h2 class="text-3xl text-slate-900 font-bold mb-4">إحصائيات</h2>
        <div class="stats-grid">
            <div>
                <h2 id="total-modules"></h2>
                <p>برامج التدريب</p>
            </div>
            <div>
                <h2 id="total-students"></h2>
                <p>طلاب</p>
            </div>
            <div>
                <h2 id="total-teachers"></h2>
                <p>اساتذة</p>
            </div>
        </div>
    </div>
    <div class="glassmorphism-card mx-auto p-4 mt-4">
        <h2 class="text-3xl text-slate-900 font-bold mb-4">روابط سريعة</h2>
        <ul>
            <li><a href="modules.php" class="text-slate-900 hover:text-indigo-500">برامج التدريب</a></li>
            <li><a href="students.php" class="text-slate-900 hover:text-indigo-500">طلاب</a></li>
            <li><a href="teachers.php" class="text-slate-900 hover:text-indigo-500">اساتذة</a></li>
        </ul>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-modules').innerText = data.total_modules;
                document.getElementById('total-students').innerText = data.total_students;
                document.getElementById('total-teachers').innerText = data.total_teachers;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Note: You need to create a PHP file named `api/stats.php` in the same directory to fetch the stats data. This file should return a JSON response with the stats data.


<?php
// api/stats.php

// Assuming you have a database connection
$conn = mysqli_connect("localhost", "username", "password", "database");

// Fetch stats data from database
$query = "SELECT COUNT(*) as total_modules, COUNT(*) as total_students, COUNT(*) as total_teachers FROM modules, students, teachers";
$result = mysqli_query($conn, $query);

$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data = $row;
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($data);
?>


This code assumes you have a database connection and the necessary tables and columns to fetch the stats data. You need to modify the code to fit your specific database schema and requirements.