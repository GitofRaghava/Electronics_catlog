<footer class="bg-gray-900 text-gray-200 mt-8">
    <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-8">
        <!-- About Us -->
        <div>
            <h3 class="text-lg font-semibold mb-2">About Us</h3>
            <p class="text-sm">Your trusted electronics store with the latest and greatest in tech.</p>
        </div>

        <!-- Quick Links -->
        <div>
            <h3 class="text-lg font-semibold mb-2">Quick Links</h3>
            <ul class="space-y-1 text-sm">
                <li><a href="./index.php" class="hover:text-white">Home</a></li>
                <li><a href="./electronics.php" class="hover:text-white">All Products</a></li>
                <li><a href="./mobiles.php" class="hover:text-white">Mobiles</a></li>
                <li><a href="./refrigerators.php" class="hover:text-white">Refrigerators</a></li>
                <li><a href="./washingmachine.php" class="hover:text-white">Washing Machines</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div>
            <h3 class="text-lg font-semibold mb-2">Contact</h3>
            <p class="text-sm flex items-center">
                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 12H8m8 0a8 8 0 11-16 0 8 8 0 0116 0z" /></svg>
                support@electronics.com
            </p>
            <p class="text-sm flex items-center">
                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2zm10-10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                (123) 456-7890
            </p>
        </div>

        <!-- Newsletter -->
        <div>
            <h3 class="text-lg font-semibold mb-2">Newsletter</h3>
            <form class="flex flex-col space-y-2">
                <input type="email" placeholder="Your email" required
                       class="px-3 py-2 rounded text-gray-900 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded transition">
                    Subscribe
                </button>
            </form>
        </div>
    </div>

    <div class="bg-gray-800 text-center py-4 text-sm">
        <p>© <?php echo date('Y'); ?> <strong>ElectraByte</strong>. All rights reserved.</p>
    </div>
</footer>