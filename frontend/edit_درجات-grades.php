**edit_درجات-grades.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$existingRecord = json_decode(file_get_contents('../backend/درجات-grades.php?id=' . $id), true);

// Check if record exists
if (empty($existingRecord)) {
    echo 'Record not found';
    exit;
}

// Set page title
$pageTitle = 'Edit درجات (Grades)';

// Include header
include 'header.php';

?>

<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold leading-tight text-slate-900 mb-4"><?= $pageTitle ?></h1>

    <form id="edit-form" class="bg-white rounded-lg shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-900">Name:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white rounded-lg border border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $existingRecord['name'] ?>">
            </div>
            <div>
                <label for="grade" class="block text-sm font-medium text-slate-900">Grade:</label>
                <input type="number" id="grade" name="grade" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white rounded-lg border border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $existingRecord['grade'] ?>">
            </div>
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Update</button>
    </form>
</main>

<script>
    // Fetch existing record details via GET
    fetch('../backend/درجات-grades.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('grade').value = data.grade;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();

        // Send AJAX PUT request
        fetch('../backend/درجات-grades.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: <?= $id ?>,
                name: document.getElementById('name').value,
                grade: document.getElementById('grade').value
            })
        })
        .then(response => response.json())
        .then(data => {
            // Redirect to list page on success
            window.location.href = 'list_درجات-grades.php';
        })
        .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/درجات-grades.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record from database
$existingRecord = // Fetch record from database using $id

// Return existing record as JSON
header('Content-Type: application/json');
echo json_encode($existingRecord);

// Update existing record via PUT
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $grade = $_POST['grade'];

    // Update record in database
    // ...

    // Return success message as JSON
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Record updated successfully']);
}