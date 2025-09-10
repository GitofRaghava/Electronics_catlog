<?php 
include "config/db_connect.php";
include "include/header.php";

// filter inputs 
$search = isset($_GET['product_name']) ? trim($_GET['product_name']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$min_price = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : PHP_INT_MAX;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';

// allowed only for the options preventing sql injections
$sortoptions = [
    'name_asc' => 'name ASC',
    'name_desc' => 'name DESC',
    'price_asc' => 'price ASC',
    'price_desc' => 'price DESC'
];

// user choice or default value 
$orderBy = $sortoptions[$sort] ?? 'name ASC';

// sql query with filters
$sql = "SELECT * FROM electronics WHERE name LIKE :search AND price BETWEEN :min_price AND :max_price";
$params = [
    ':search' => "%" . $search . "%",
    ':min_price' =>  $min_price,
    ":max_price" =>  $max_price 
];

// add category if provided
if(!empty($search)){
    $sql .= " AND name LIKE :search";
    $params[':search'] = "%" . $search . "%";
}

// add sorting
$sql .= " ORDER BY $orderBy";

// preparing and executing the query
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<!-- Page Layout -->
<div class="flex flex-col md:flex-row mt-6 max-w-7xl mx-auto px-4 gap-6">
    
    <!-- Sidebar Filter -->
    <aside class="w-full md:w-1/4 bg-gray-900 text-gray-100 rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold mb-4">Filter Products</h3>
        <form method="GET" class="space-y-4">
            <!-- Search -->
            <div>
                <label class="block text-sm mb-1">Search</label>
                <input type="text" name="product_name" value="<?php echo htmlspecialchars($search); ?>" 
                       class="w-full p-2 rounded-lg bg-gray-800 text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <!-- Category -->
            <div>
                <label class="block text-sm mb-1">Category</label>
                <select name="category" class="w-full p-2 rounded-lg bg-gray-800 text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">All</option>
                    <option value="mobiles" <?php echo $category == 'mobiles' ? 'selected' : ''; ?>>Mobile</option>
                    <option value="refrigerators" <?php echo $category == 'refrigerators' ? 'selected' : ''; ?>>Refrigerator</option>
                    <option value="washing machine" <?php echo $category == 'washing machine' ? 'selected' : ''; ?>>Washing Machine</option>
                    <option value="microwave" <?php echo $category == 'microwave' ? 'selected' : ''; ?>>Microwave</option>
                </select>
            </div>
            <!-- Price Range -->
            <div>
                <label class="block text-sm mb-1">Min Price</label>
                <input type="number" name="min_price" value="<?php echo htmlspecialchars($min_price); ?>" 
                       class="w-full p-2 rounded-lg bg-gray-800 text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm mb-1">Max Price</label>
                <input type="number" name="max_price" value="<?php echo $max_price == PHP_INT_MAX ? '' : htmlspecialchars($max_price); ?>" 
                       class="w-full p-2 rounded-lg bg-gray-800 text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <!-- Sorting -->
            <div>
                <label class="block text-sm mb-1">Sort By</label>
                <select name="sort" class="w-full p-2 rounded-lg bg-gray-800 text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Name (A-Z)</option>
                    <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Name (Z-A)</option>
                    <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Price (Low-High)</option>
                    <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Price (High-Low)</option>
                </select>
            </div>
            <!-- Submit -->
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold p-2 rounded-lg transition-all">Apply</button>
        </form>
    </aside>

    <!-- Products Section -->
    <main class="flex-1">
        <h2 class="text-3xl font-bold mb-6 text-black-100 text-center">All Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php if (empty($products)): ?>
                <p class="col-span-full text-center text-gray-400">No products found.</p>
            <?php else: ?>
                <?php foreach($products as $product) :?>
                    <div class="bg-gray-800 rounded-xl shadow-md hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 p-4">
                        <img src="<?php echo htmlspecialchars($product['image']) ?>" 
                             alt="<?php echo htmlspecialchars($product['name']) ?>" 
                             class="w-full h-48 object-cover rounded-lg mb-3">
                        
                        <h3 class="mt-1 font-semibold text-lg text-gray-100">
                            <?php echo htmlspecialchars($product['name'])?>
                        </h3>
                        
                        <p class="text-sm text-gray-400">
                            <?php echo htmlspecialchars($product['category'])?>
                        </p>
                        
                        <p class="text-indigo-400 font-bold mt-2 text-lg">
                            $<?php echo number_format($product['price'],2)?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php
require_once 'include/footer.php';
?>
