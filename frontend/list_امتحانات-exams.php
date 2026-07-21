**list_امتحانات-exams.php**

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
    <title>امتحانات (Exams)</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .bg-slate-900 {
            background-color: #1A1D23 !important;
        }
        .text-indigo-500 {
            color: #6B5CFF !important;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="container mx-auto p-4">
        <header class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-indigo-500 hover:text-indigo-600">Back to Index</a>
            <div class="flex items-center">
                <span class="text-indigo-500 mr-2">Welcome, <?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="text-red-500 hover:text-red-600">Logout</a>
            </div>
        </header>
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-indigo-500 text-2xl">امتحانات (Exams)</h1>
            <a href="create_امتحانات-exams.php" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded">Add New Item</a>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="bg-gray-800 text-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full py-2 pl-10 text-sm" placeholder="Search...">
            <button id="search-btn" class="bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded">Search</button>
        </div>
        <table class="w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Actions</th>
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
            fetch('../backend/امتحانات-exams.php?search=' + searchQuery)
                .then(response => response.json())
                .then(data => {
                    recordsTable.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="px-4 py-2">${record.id}</td>
                            <td class="px-4 py-2">${record.name}</td>
                            <td class="px-4 py-2">
                                <a href="edit_امتحانات-exams.php?id=${record.id}" class="text-indigo-500 hover:text-indigo-600">Edit</a>
                                <button class="text-red-500 hover:text-red-600" onclick="deleteRecord(${record.id})">Delete</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    });
                });
        });

        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                fetch('../backend/امتحانات-exams.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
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

        fetch('../backend/امتحانات-exams.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${record.id}</td>
                        <td class="px-4 py-2">${record.name}</td>
                        <td class="px-4 py-2">
                            <a href="edit_امتحانات-exams.php?id=${record.id}" class="text-indigo-500 hover:text-indigo-600">Edit</a>
                            <button class="text-red-500 hover:text-red-600" onclick="deleteRecord(${record.id})">Delete</button>
                        </td>
                    `;
                    recordsTable.appendChild(row);
                });
            });
    </script>
</body>
</html>

**backend/امتحانات-exams.php**

<?php
// Assuming you have a database connection established
// and a table named 'exams' with columns 'id', 'name'

if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $results = $db->query("SELECT * FROM exams WHERE name LIKE '%$searchQuery%'");
} else {
    $results = $db->query("SELECT * FROM exams");
}

$data = array();
while ($row = $results->fetch_assoc()) {
    $data[] = array(
        'id' => $row['id'],
        'name' => $row['name']
    );
}

if (isset($_GET['search'])) {
    echo json_encode(array('success' => true, 'data' => $data));
} else {
    echo json_encode($data);
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_POST['id'];
    $db->query("DELETE FROM exams WHERE id = '$id'");
    echo json_encode(array('success' => true));
}
?>