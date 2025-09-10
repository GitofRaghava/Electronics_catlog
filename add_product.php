<?php
include "include/header.php";
?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-400 py-12 px-4">
    <div class="w-full max-w-lg bg-white bg-opacity-90 rounded-xl shadow-lg p-8">
        <h2 class="text-3xl font-extrabold text-center text-indigo-700 mb-6">Add New Product</h2>
        <form action="uploads.php" method="POST" enctype="multipart/form-data" class="space-y-5">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                <input type="text" id="name" name="name" required class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select name="category" id="category" required class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="mobiles">Mobiles</option>
                    <option value="microwaves">Microwaves</option>
                    <option value="refrigerators">Refrigerators</option>
                    <option value="washing machines">Washing Machines</option>
                </select>
            </div>
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
                <input type="number" id="price" name="price" required class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Product Image</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif" required class="w-full border border-gray-300 px-3 py-2 rounded bg-white">
                <p class="text-xs text-gray-500 mt-1">Max 2MB. JPG, PNG, GIF only.</p>
            </div>

            <div>
                <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white font-bold py-2 rounded shadow hover:from-indigo-600 hover:to-pink-600 transition">Add Product</button>
            </div>
        </form>
    </div>
</div>
<?php include 'include/footer.php'; ?>