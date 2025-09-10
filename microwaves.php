<?php
include "config/db_connect.php";
include "include/header.php";

// Set up filters
$search = isset($_GET['name']) ? trim($_GET['name']) : '';
$min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : PHP_INT_MAX;

// Prepare SQL to fetch only microwaves
$sql = "SELECT * FROM electronics WHERE category = :category AND name LIKE :search AND price BETWEEN :min_price AND :max_price ORDER BY name ASC";
$params = [
    ':category' => 'microwaves',
    ':search' => '%' . $search . '%',
    ':min_price' => $min_price,
    ':max_price' => $max_price
];

// Execute query
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<!-- Page Content -->
<div class="flex min-h-screen bg-gray-900 text-gray-200">
    <!-- Sidebar (Filters / Nav) -->
    <aside class="w-64 bg-gray-800 shadow-xl p-6 hidden md:block">
        <h2 class="text-xl font-bold mb-4 border-b border-gray-700 pb-2">Filters</h2>
        <form method="GET" class="space-y-4">
            <input type="text" name="name" placeholder="Search microwaves..."
                value="<?php echo htmlspecialchars($search); ?>"
                class="w-full p-2 rounded-lg bg-gray-700 text-gray-200 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none">

            <div class="flex gap-2">
                <input type="number" name="min_price" placeholder="Min"
                    value="<?php echo $min_price ?: ''; ?>"
                    class="w-1/2 p-2 rounded-lg bg-gray-700 text-gray-200 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none">
                <input type="number" name="max_price" placeholder="Max"
                    value="<?php echo $max_price && $max_price != PHP_INT_MAX ? $max_price : ''; ?>"
                    class="w-1/2 p-2 rounded-lg bg-gray-700 text-gray-200 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 transition rounded-lg py-2 font-semibold shadow-md">
                Apply Filters
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">
        <h2 class="text-3xl font-bold mb-6 text-center text-indigo-400">Microwaves</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php if (empty($products)): ?>
                <p class="col-span-full text-center text-gray-400">No microwaves found.</p>
            <?php else: ?>
                <?php foreach($products as $product): ?>
                    <div class="bg-gray-800 border border-gray-700 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition duration-300 p-4">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="w-full h-52 object-cover rounded-lg">
                        <h3 class="mt-3 font-semibold text-lg text-gray-100">
                            <?php echo htmlspecialchars($product['name']) ?>
                        </h3>
                        <p class="text-indigo-400 font-bold mt-2">
                            $<?php echo number_format($product['price'], 2) ?>
                        </p>
                        <button class="mt-3 w-full bg-indigo-600 hover:bg-indigo-700 py-2 rounded-lg font-medium text-white transition">
                            View Details
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once "include/footer.php"; ?>
