**list_اساتذة.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اساتذة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-slate-900 {
            background-color: #1A1D23;
        }
        .text-indigo-500 {
            color: #6B5CF2;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="container mx-auto p-4">
        <header class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-indigo-500 hover:text-white">Back to Index</a>
            <div class="flex items-center">
                <p class="text-indigo-500 mr-2">Welcome, <?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-indigo-500 hover:text-white">Logout</a>
            </div>
        </header>
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-indigo-500 text-2xl">List of Asatidha</h1>
            <a href="create_اساتذة.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" placeholder="Search..." class="bg-gray-800 text-white p-2 rounded">
            <button id="search-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Search</button>
        </div>
        <table class="w-full border-collapse border border-slate-600">
            <thead>
                <tr>
                    <th class="border border-slate-600 p-2">ID</th>
                    <th class="border border-slate-600 p-2">Name</th>
                    <th class="border border-slate-600 p-2">Actions</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const recordsTable = document.getElementById('records');

        searchBtn.addEventListener('click', () => {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/اساتذة.php', {
                    method: 'GET',
                    params: { search: searchQuery }
                })
                .then(response => response.json())
                .then(data => {
                    const records = data.records;
                    recordsTable.innerHTML = '';
                    records.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-slate-600 p-2">${record.id}</td>
                            <td class="border border-slate-600 p-2">${record.name}</td>
                            <td class="border border-slate-600 p-2">
                                <a href="edit_اساتذة.php?id=${record.id}" class="text-indigo-500 hover:text-white">Edit</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">Delete</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    });
                });
            } else {
                fetch('../backend/اساتذة.php')
                .then(response => response.json())
                .then(data => {
                    const records = data.records;
                    recordsTable.innerHTML = '';
                    records.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-slate-600 p-2">${record.id}</td>
                            <td class="border border-slate-600 p-2">${record.name}</td>
                            <td class="border border-slate-600 p-2">
                                <a href="edit_اساتذة.php?id=${record.id}" class="text-indigo-500 hover:text-white">Edit</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">Delete</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    });
                });
            }
        });

        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                fetch('../backend/اساتذة.php', {
                    method: 'DELETE',
                    params: { id }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Record deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting record!');
                    }
                });
            }
        }
    </script>
</body>
</html>

**Note:** This code assumes that you have a backend PHP script (`../backend/اساتذة.php`) that handles GET and DELETE requests for the `اساتذة` module. The backend script should return JSON data in the following format:
json
{
    "records": [
        {
            "id": 1,
            "name": "John Doe"
        },
        {
            "id": 2,
            "name": "Jane Doe"
        }
    ]
}

For DELETE requests, the backend script should return a JSON object with a `success` property indicating whether the deletion was successful or not.