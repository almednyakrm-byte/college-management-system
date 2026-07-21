**edit_امتحانات-exams.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get exam ID from URL
$id = $_GET['id'];

// Fetch exam details via GET
$exam = json_decode(file_get_contents('../backend/امتحانات-exams.php?id=' . $id), true);

// Check if exam exists
if (empty($exam)) {
    echo 'Exam not found';
    exit;
}

// Set page title and mod slug
$page_title = 'تعديل امتحان';
$mod_slug = 'exams';

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<!-- Edit Exam Form -->
<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= $page_title ?></h1>
    <form id="exam-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">اسم الامتحان</label>
            <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $exam['name'] ?>">
        </div>
        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">وصف الامتحان</label>
            <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= $exam['description'] ?></textarea>
        </div>
        <div class="mb-4">
            <label for="date" class="block text-gray-700 text-sm font-bold mb-2">تاريخ الامتحان</label>
            <input type="date" id="date" name="date" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $exam['date'] ?>">
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">تعديل</button>
    </form>
</div>

<!-- Include footer -->
<?php include 'footer.php'; ?>

<!-- JavaScript -->
<script>
    // Fetch exam details via GET
    fetch('../backend/امتحانات-exams.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('date').value = data.date;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX PUT request
    document.getElementById('exam-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const formData = new FormData(this);
        fetch('../backend/امتحانات-exams.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>


**backend/امتحانات-exams.php**

<?php
// Check if exam ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'Exam ID not set'));
    exit;
}

// Get exam ID
$id = $_GET['id'];

// Fetch exam details from database
$exam = get_exam($id);

// Output exam details as JSON
echo json_encode($exam);

// Function to get exam details from database
function get_exam($id) {
    // Database connection code here
    // ...
    // Return exam details as array
    return array(
        'id' => $id,
        'name' => 'Exam Name',
        'description' => 'Exam Description',
        'date' => '2022-01-01'
    );
}
?>