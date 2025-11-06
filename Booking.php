<?php include('partials/navbar.php'); ?>
<main class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-4">Booking</h1>
    <form class="max-w-lg mx-auto bg-gray-100 p-6 rounded-lg shadow-md">
        <label class="block mb-2 font-semibold">Name</label>
        <input type="text" class="w-full mb-4 p-2 border rounded" required>
        <label class="block mb-2 font-semibold">Email</label>
        <input type="email" class="w-full mb-4 p-2 border rounded" required>
        <label class="block mb-2 font-semibold">Tour</label>
        <input type="text" class="w-full mb-4 p-2 border rounded" required>
        <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">Book Now</button>
    </form>
</main>
<?php include('partials/footer.php'); ?>