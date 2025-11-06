<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tours - WUT Adventures</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.0/dist/tailwind.min.css" rel="stylesheet">
    <link rel="icon" href="/public/favicon.ico">
</head>
<body class="bg-white text-gray-900">
    <?php include('partials/navbar.php'); ?>
    <main class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-4">Our Tours</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-md p-4">
                <img src="/public/lovable-uploads/1 day Jinja rafting tour.jpg" alt="Jinja Rafting" class="rounded mb-2 w-full h-48 object-cover">
                <h2 class="text-xl font-semibold mb-2">Jinja Rafting Tour</h2>
                <p>Experience thrilling white-water rafting in Jinja.</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <img src="/public/lovable-uploads/3 days Bwindi forest gorilla safari.JPG" alt="Bwindi Gorilla Safari" class="rounded mb-2 w-full h-48 object-cover">
                <h2 class="text-xl font-semibold mb-2">Bwindi Gorilla Safari</h2>
                <p>Meet the majestic gorillas in Bwindi Forest.</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <img src="/public/lovable-uploads/Great Wildebeest migration-wild untouched adventure.webp" alt="Wildebeest Migration" class="rounded mb-2 w-full h-48 object-cover">
                <h2 class="text-xl font-semibold mb-2">Wildebeest Migration</h2>
                <p>Witness the great migration in the wild.</p>
            </div>
        </div>
    </main>
    <?php include('partials/footer.php'); ?>
</body>
</html>