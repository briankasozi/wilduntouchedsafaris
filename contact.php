<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - WUT Adventures</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.0/dist/tailwind.min.css" rel="stylesheet">
    <link rel="icon" href="/public/favicon.ico">
</head>
<body class="bg-white text-gray-900">
    <?php include('partials/navbar.php'); ?>
    <main class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-4">Contact Us</h1>
        <form class="max-w-lg mx-auto bg-gray-100 p-6 rounded-lg shadow-md">
            <label class="block mb-2 font-semibold">Name</label>
            <input type="text" class="w-full mb-4 p-2 border rounded" required>
            <label class="block mb-2 font-semibold">Email</label>
            <input type="email" class="w-full mb-4 p-2 border rounded" required>
            <label class="block mb-2 font-semibold">Message</label>
            <textarea class="w-full mb-4 p-2 border rounded" rows="4" required></textarea>
            <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">Send</button>
        </form>
    </main>
    <?php include('partials/footer.php'); ?>
</body>
</html>