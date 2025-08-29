<?php
include("config.php");
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-50 min-h-screen font-sans flex flex-col">

    <!-- Header -->
    <header class="bg-blue-600 text-white py-6 shadow-lg">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl font-bold">My Blog</h1>
            <p class="text-sm opacity-90">Read, create and manage posts easily</p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8 flex-grow">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-700">All Posts</h2>
            <a href="add_post.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Add New Post</a>
        </div>

        <!--  Posts -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p class="text-gray-600 mt-2 line-clamp-3"><?php echo htmlspecialchars($row['content']); ?></p>
                    </div>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-sm text-gray-500">Category: <?php echo htmlspecialchars($row['category']); ?></span>
                        <div class="space-x-2">
                            <a href="post.php?id=<?php echo $row['id']; ?>" class="text-blue-600 hover:underline">View</a>
                            <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="text-green-600 hover:underline">Edit</a>
                            <a href="delete_post.php?id=<?php echo $row['id']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete this post?')">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-blue-600 text-white py-4 text-center">
        &copy; 2025 My Blog | Built by <span class="font-semibold">Mohamed Mukhtar</span>
    </footer>

</body>
</html>
