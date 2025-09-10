<?php include "config/db_connect.php"?>
<?php include "include/header.php"?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold mb-8 text-center text-gray-800 dark:text-blue">Home</h2>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php
        // query
        $sql = "SELECT * FROM electronics WHERE 1";
        $params = [];
        // filtering
        if(!empty($_GET['product_name'])){
            $sql .= " AND LOWER(name) LIKE :name";
            $params[':name'] = strtolower($_GET['product_name']) . "%";
        }
        if(!empty($_GET['category'])){
            $sql .= " AND category = :category";
            $params[':category'] =  $_GET['category'];
        }
        if(!empty($_GET['min_price'])){
            $sql .= " AND price >= :min_price";
            $params[':min_price'] = $_GET['min_price'];
        }
        if(!empty($_GET['max_price'])){
            $sql .= " AND price <= :max_price";
            $params[':max_price'] = $_GET['max_price'];
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        // displaying 
        if ($products) {
            foreach ($products as $product) { ?>
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-md overflow-hidden transition transform hover:scale-105 hover:shadow-xl">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="w-full h-48 object-cover rounded-t-2xl">
                    <div class="p-4">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 truncate">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Category: <span class="capitalize"><?php echo htmlspecialchars($product['category']); ?></span>
                        </p>
                        <p class="text-blue-600 dark:text-blue-400 font-bold mt-2 text-lg">
                            $<?php echo number_format($product['price'], 2); ?>
                        </p>
                    </div>
                </div>
            <?php }
        } else {
            echo "<p class='text-center col-span-full text-gray-500 dark:text-gray-400'>No products found.</p>";
        }
        ?>
    </div>
</div>

<?php include 'include/footer.php'; ?>
