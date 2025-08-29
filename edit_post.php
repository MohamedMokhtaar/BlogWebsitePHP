<?php
include("config.php");

// Get post ID
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Fetch post
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];

    $stmt = $conn->prepare("UPDATE posts SET title=?, content=?, category=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $content, $category, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-50 min-h-screen font-sans flex flex-col">

    <!-- Header -->
    <header class="bg-blue-600 text-white py-6 shadow-lg">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl font-bold">Edit Post</h1>
        </div>
    </header>

    <!-- Main Form -->
    <main class="container mx-auto px-4 py-8 flex-grow">
        <form method="POST" class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-lg space-y-4">
            <div>
                <label class="block font-semibold text-gray-700">Title</label>
                <input type="text" name="title" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" value="<?php echo htmlspecialchars($post['title']); ?>">
            </div>
            <div>
                <label class="block font-semibold text-gray-700">Content</label>
                <textarea name="content" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" rows="6"><?php echo htmlspecialchars($post['content']); ?></textarea>
            </div>
            <div>
                <label class="block font-semibold text-gray-700">Category</label>
                <input type="text" name="category" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" value="<?php echo htmlspecialchars($post['category']); ?>">
            </div>
            <div class="text-center space-x-2">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Update Post</button>
                <a href="index.php" class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">Cancel</a>
            </div>
        </form>
    </main>

    <!-- Footer -->
      <footer class="bg-blue-600 text-white py-4 text-center">
        &copy; 2025 My Blog | Built by <span class="font-semibold">Mohamed Mukhtar</span>
    </footer>


</body>
</html>
