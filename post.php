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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-50 min-h-screen font-sans flex flex-col">

    <!-- Header -->
    <header class="bg-blue-600 text-white py-6 shadow-lg">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl font-bold">View Post</h1>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8 flex-grow">
        <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-2xl font-bold text-gray-800"><?php echo htmlspecialchars($post['title']); ?></h2>
            <p class="text-sm text-gray-500 mt-1">Category: <?php echo htmlspecialchars($post['category']); ?></p>
            <p class="mt-4 text-gray-700"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
            <div class="mt-6 flex justify-between">
                <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Edit</a>
                <a href="index.php" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">Back</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
     <footer class="bg-blue-600 text-white py-4 text-center">
        &copy; 2025 My Blog | Built by <span class="font-semibold">Mohamed Mukhtar</span>
    </footer>


</body>
</html>
