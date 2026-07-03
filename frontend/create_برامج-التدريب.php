<?php
// create_برامج-التدريب.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include_once '../config.php';
$mod_slug = 'برامج-التدريب';

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة برنامج تدريب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-5xl mx-auto p-4 pt-6 md:p-6 lg:p-8 bg-white rounded shadow-md">
        <h2 class="text-3xl text-slate-900">إضافة برنامج تدريب</h2>
        <form id="create-form" class="mt-8 space-y-6">
            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                <div class="sm:col-span-6">
                    <label for="name" class="block text-sm font-medium text-slate-900">اسم البرنامج</label>
                    <input type="text" name="name" id="name" autocomplete="given-name" class="mt-1 block w-full rounded-md border border-gray-300 py-2 pl-3 pr-12 text-base text-gray-700 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>

                <div class="sm:col-span-6">
                    <label for="description" class="block text-sm font-medium text-slate-900">وصف البرنامج</label>
                    <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-md border border-gray-300 py-2 pl-3 pr-12 text-base text-gray-700 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm"></textarea>
                </div>

                <div class="sm:col-span-6">
                    <label for="start_date" class="block text-sm font-medium text-slate-900">تاريخ البدء</label>
                    <input type="date" name="start_date" id="start_date" autocomplete="bday" class="mt-1 block w-full rounded-md border border-gray-300 py-2 pl-3 pr-12 text-base text-gray-700 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>

                <div class="sm:col-span-6">
                    <label for="end_date" class="block text-sm font-medium text-slate-900">تاريخ الانتهاء</label>
                    <input type="date" name="end_date" id="end_date" autocomplete="bday" class="mt-1 block w-full rounded-md border border-gray-300 py-2 pl-3 pr-12 text-base text-gray-700 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>

                <div class="sm:col-span-6">
                    <label for="location" class="block text-sm font-medium text-slate-900">الموقع</label>
                    <input type="text" name="location" id="location" autocomplete="location" class="mt-1 block w-full rounded-md border border-gray-300 py-2 pl-3 pr-12 text-base text-gray-700 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">إضافة</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/<?= $mod_slug ?>.php',
                    data: $(this).serialize(),
                    success: function() {
                        window.location.href = 'list_<?= $mod_slug ?>.php';
                    }
                });
            });
        });
    </script>
</body>
</html>