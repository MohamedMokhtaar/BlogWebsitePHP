<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];

    $stmt = $conn->prepare("INSERT INTO posts(title, content, category) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $content, $category);
    $stmt->execute();
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-50 min-h-screen font-sans flex flex-col">

    <!-- Header -->
    <header class="bg-blue-600 text-white py-6 shadow-lg">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl font-bold">Add New Post</h1>
        </div>
    </header>

    <!-- Main Form -->
    <main class="container mx-auto px-4 py-8 flex-grow">
        <form method="POST" class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-lg space-y-4">
            <div>
                <label class="block font-semibold text-gray-700">Title</label>
                <input type="text" name="title" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="block font-semibold text-gray-700">Content</label>
                <textarea name="content" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" rows="6"></textarea>
            </div>
            <div>
                <label class="block font-semibold text-gray-700">Category</label>
                <input type="text" name="category" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div class="text-center">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Add Post</button>
            </div>
        </form>
    </main>

    <!-- Footer -->
      <footer class="bg-blue-600 text-white py-4 text-center">
        &copy; 2025 My Blog | Built by <span class="font-semibold">Mohamed Mukhtar</span>
    </footer>


</body>
</html>
