<!-- list_برامج-التدريب.php -->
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
    <title>برامج التدريب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1f2937;
            padding: 1rem;
            text-align: center;
        }
        .header .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ffffff;
        }
        .header .nav-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header .nav-links li {
            margin-right: 20px;
        }
        .header .nav-links a {
            color: #ffffff;
            text-decoration: none;
        }
        .header .nav-links a:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .actions .edit {
            margin-right: 10px;
        }
        .search {
            width: 50%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">برامج التدريب</div>
        <div class="nav-links">
            <a href="index.php">الصفحة الرئيسية</a>
            <a href="profile.php">ملفي الشخصي</a>
            <a href="logout.php">تسجيل الخروج</a>
        </div>
        <div class="user-info">
            <span>مرحباً, <?php echo $_SESSION['username']; ?></span>
        </div>
    </header>
    <main>
        <div class="container mx-auto p-4">
            <h1 class="text-3xl font-bold mb-4">قائمة برامج التدريب</h1>
            <div class="actions mb-4">
                <a href="create_برامج-التدريب.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
                <input type="search" class="search" placeholder="بحث...">
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>اسم البرنامج</th>
                        <th>وصف البرنامج</th>
                        <th>تاريخ بداية البرنامج</th>
                        <th>تاريخ نهاية البرنامج</th>
                        <th>حالة البرنامج</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                </tbody>
            </table>
        </div>
    </main>
    <script>
        const searchInput = document.querySelector('.search');
        const recordsContainer = document.querySelector('#records');

        searchInput.addEventListener('input', async () => {
            const searchQuery = searchInput.value;
            const response = await fetch('../backend/برامج-التدريب.php', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                },
                params: {
                    search: searchQuery
                }
            });
            const data = await response.json();
            const recordsHtml = data.map(record => `
                <tr>
                    <td>${record.اسم_البرنامج}</td>
                    <td>${record.وصف_البرنامج}</td>
                    <td>${record.تاريخ_بداية_البرنامج}</td>
                    <td>${record.تاريخ_نهاية_البرنامج}</td>
                    <td>${record.حالة_البرنامج}</td>
                    <td class="actions">
                        <a href="edit_برامج-التدريب.php?id=${record.id}" class="edit">تعديل</a>
                        <button class="delete" data-id="${record.id}">حذف</button>
                    </td>
                </tr>
            `).join('');
            recordsContainer.innerHTML = recordsHtml;
        });

        recordsContainer.addEventListener('click', async (e) => {
            if (e.target.classList.contains('delete')) {
                const recordId = e.target.dataset.id;
                const response = await fetch('../backend/برامج-التدريب.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: recordId })
                });
                if (response.ok) {
                    location.reload();
                }
            }
        });
    </script>
</body>
</html>



// backend/برامج-التدريب.php
<?php
require_once 'config.php';

if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $query = "SELECT * FROM برامج_التدريب WHERE اسم_البرنامج LIKE '%$searchQuery%' OR وصف_البرنامج LIKE '%$searchQuery%'";
} else {
    $query = "SELECT * FROM برامج_التدريب";
}

$result = mysqli_query($conn, $query);
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

if (isset($_GET['search'])) {
    echo json_encode($data);
} else {
    echo json_encode($data);
}
?>



// backend/برامج-التدريب.php (DELETE request)
<?php
require_once 'config.php';

if (isset($_POST['id'])) {
    $recordId = $_POST['id'];
    $query = "DELETE FROM برامج_التدريب WHERE id = '$recordId'";
    mysqli_query($conn, $query);
    echo json_encode(array('success' => true));
}
?>