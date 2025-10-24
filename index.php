    <?php
    session_start();
    require __DIR__ . '/db.php'; // Database connection

   

    // Get logged-in user
    $user = $_SESSION['user'] ?? null;

    // Fetch categories/products (basic example)
    $categories = $conn->query("SELECT * FROM categories");
    ?>
    

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MangoTrove - MongoDB E-Commerce</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
            :root {
                --primary: #F59E0B;
                --primary-dark: #D97706;
                --secondary: #1E40AF;
                --dark: #1F2937;
                --light: #F3F4F6;
            }
            
            body {
                font-family: 'Poppins', sans-serif;
                background-color: #f8fafc;
            }
            
            .gradient-text {
                background: linear-gradient(45deg, #F59E0B, #D97706);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
            
            .product-card:hover {
                transform: translateY(-5px);
                transition: transform 0.3s ease;
            }
            
            .cart-item:hover {
                background-color: #f3f4f6;
            }
            
            @media (max-width: 768px) {
                .mobile-menu {
                    display: none;
                }
                
                .mobile-menu.active {
                    display: flex;
                }
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        

        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <span class="text-xl font-bold gradient-text">MangoTrove</span>
                        <div class="hidden md:flex items-center ml-10 space-x-4">
                            <a href="#" class="text-gray-800 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium">Home</a>
                            <a href="#" class="text-gray-800 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium">Shop</a>
                            <a href="#" class="text-gray-800 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium">Categories</a>
                            <a href="#" class="text-gray-800 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium">About</a>

                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button id="cart-btn" class="text-gray-800 hover:text-orange-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span id="cart-count" class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                            </button>
                        </div>
                       <?php
    function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
    ?>
    <!-- inside the navbar right side -->
    <div class="flex items-center space-x-4">
      <div class="relative">
        <!-- your cart button stays the same -->
      </div>

      <?php if(isset($_SESSION['user'])): ?>
        <span class="hidden md:inline text-sm text-gray-700">
          Welcome <?= e($_SESSION['user']['name']) ?>
        </span>
        <a href="logout.php" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-medium">
          Logout
        </a>
      <?php else: ?>
        <a href="clogin.php" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-md text-sm font-medium">Login</a>
        <a href="cregister.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">Register</a>
        <a href="admin_login.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">Admin</a>
      <?php endif; ?>

      <!-- mobile menu button ... -->
    </div>


                        <button id="mobile-menu-button" class="md:hidden text-gray-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Mobile menu -->
            <div id="mobile-menu" class="mobile-menu md:hidden">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                    <a href="#" class="block text-gray-800 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium">Home</a>
                    <a href="#" class="block text-gray-800 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium">Shop</a>
                    <a href="#" class="block text-gray-800 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium">Categories</a>
                    <a href="#" class="block text-gray-800 hover:text-orange-500 px-3 py-2 rounded-md text-sm font-medium">About</a>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="bg-gradient-to-r from-orange-100 to-yellow-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:w-1/2 mb-8 md:mb-0">
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Fresh Finds in <span class="gradient-text">MangoDB</span></h1>
                        <p class="text-lg text-gray-600 mb-6">Discover our curated collection of products powered by MongoDB's flexible document database.</p>
                       <a href="category.php" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-md text-lg font-medium inline-block">Shop Now</a>

                    </div>
                    <div class="md:w-1/2">
                        <img src="https://placehold.co/600x400" alt="Modern e-commerce website dashboard with product listings and shopping cart" class="rounded-lg shadow-xl" />
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Categories -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Shop by Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="h-48 bg-cover bg-center" style="background-image: url('https://placehold.co/400x300');">
                        <div class="bg-black bg-opacity-40 h-full flex items-center justify-center">
                            <h3 class="text-white text-xl font-bold px-4 py-2 rounded">Electronics</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="h-48 bg-cover bg-center" style="background-image: url('https://placehold.co/400x300');">
                        <div class="bg-black bg-opacity-40 h-full flex items-center justify-center">
                            <h3 class="text-white text-xl font-bold px-4 py-2 rounded">Clothing</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="h-48 bg-cover bg-center" style="background-image: url('https://placehold.co/400x300');">
                        <div class="bg-black bg-opacity-40 h-full flex items-center justify-center">
                            <h3 class="text-white text-xl font-bold px-4 py-2 rounded">Home & Garden</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="h-48 bg-cover bg-center" style="background-image: url('https://placehold.co/400x300');">
                        <div class="bg-black bg-opacity-40 h-full flex items-center justify-center">
                            <h3 class="text-white text-xl font-bold px-4 py-2 rounded">Books</h3>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="bg-gray-50 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Featured Products</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8" id="products-container">
                    <!-- Products will be loaded here from MongoDB -->
                </div>
            </div>
        </section>

        <!-- Cart Modal -->
        <div id="cart-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full">
            <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Your Shopping Cart</h3>
                    <button id="close-cart" class="text-gray-500 hover:text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <div class="border-b pb-4 mb-4" id="cart-items">
                    <!-- Cart items will be loaded here -->
                    <p class="text-gray-500 text-center py-8">Your cart is empty</p>
                </div>
                
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-600">Total:</p>
                        <p class="text-xl font-bold" id="cart-total">$0.00</p>
                    </div>
                    <button class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-md text-lg font-medium">Checkout</button>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h4 class="text-xl font-bold mb-4">MangoTrove</h4>
                        <p class="text-gray-400">E-commerce powered by MongoDB's flexible document database.</p>
                    </div>
                    <div>
                        <h5 class="text-lg font-semibold mb-4">Quick Links</h5>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-400 hover:text-white">Home</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white">Shop</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white">About Us</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-lg font-semibold mb-4">Customer Service</h5>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-400 hover:text-white">FAQ</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white">Shipping Policy</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white">Returns & Refunds</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white">Privacy Policy</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="text-lg font-semibold mb-4">Connect With Us</h5>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z" />
                                </svg>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.166c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                    <p>&copy; 2023 MangoTrove. All rights reserved.</p>
                </div>
            </div>
        </footer>

        <script>
            // MongoDB Product Data (Simulated - In a real app, you would fetch from your backend API)
            const products = [
                {
                    _id: "64a4b15e7599f3dbd72fc101",
                    name: "Wireless Bluetooth Earbuds",
                    description: "Premium sound quality with noise cancellation and 24-hour battery life.",
                    price: 79.99,
                    category: "Electronics",
                    image: "https://placehold.co/400x300",
                    stock: 15,
                    rating: 4.5
                },
                {
                    _id: "64a4b15e7599f3dbd72fc102",
                    name: "Organic Cotton T-Shirt",
                    description: "Comfortable and sustainable clothing made from 100% organic cotton.",
                    price: 29.99,
                    category: "Clothing",
                    image: "https://placehold.co/400x300",
                    stock: 42,
                    rating: 4.2
                },
                {
                    _id: "64a4b15e7599f3dbd72fc103",
                    name: "Smart Watch Pro",
                    description: "Track your fitness, receive notifications, and monitor health metrics.",
                    price: 199.99,
                    category: "Electronics",
                    image: "https://placehold.co/400x300",
                    stock: 8,
                    rating: 4.7
                },
                {
                    _id: "64a4b15e7599f3dbd72fc104",
                    name: "Premium Coffee Beans",
                    description: "Arabica beans sourced from Ethiopia with rich flavor and aroma.",
                    price: 14.99,
                    category: "Food",
                    image: "https://placehold.co/400x300",
                    stock: 36,
                    rating: 4.8
                }
            ];

            // Cart state
            let cart = [];

            // DOM Elements
            const productsContainer = document.getElementById('products-container');
            const cartBtn = document.getElementById('cart-btn');
            const cartModal = document.getElementById('cart-modal');
            const closeCartBtn = document.getElementById('close-cart');
            const cartItemsEl = document.getElementById('cart-items');
            const cartTotalEl = document.getElementById('cart-total');
            const cartCountEl = document.getElementById('cart-count');
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            // Render products
            function renderProducts() {
                productsContainer.innerHTML = '';
                products.forEach(product => {
                    const productEl = document.createElement('div');
                    productEl.classList.add('bg-white', 'rounded-lg', 'shadow-md', 'overflow-hidden', 'product-card');
                    productEl.innerHTML = `
                        <div class="h-48 bg-gray-100 flex items-center justify-center">
                            <img src="${product.image}" alt="${product.name}" class="object-contain h-full" />
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">${product.name}</h3>
                            <p class="text-gray-600 text-sm mb-3">${product.description}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-orange-500">$${product.price.toFixed(2)}</span>
                                <button class="add-to-cart bg-orange-500 hover:bg-orange-600 text-white px-3 py-1 rounded" 
                                        data-id="${product._id}" 
                                        data-name="${product.name}" 
                                        data-price="${product.price}">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    `;
                    productsContainer.appendChild(productEl);
                });

                // Add event listeners to all "Add to Cart" buttons
                document.querySelectorAll('.add-to-cart').forEach(button => {
                    button.addEventListener('click', addToCart);
                });
            }

            // Add to cart function
            function addToCart(e) {
                const id = e.target.getAttribute('data-id');
                const name = e.target.getAttribute('data-name');
                const price = parseFloat(e.target.getAttribute('data-price'));
                
                // Check if item already exists in cart
                const existingItem = cart.find(item => item.id === id);
                
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({
                        id,
                        name,
                        price,
                        quantity: 1
                    });
                }
                
                updateCart();
            }

            // Update cart UI
            function updateCart() {
                cartCountEl.textContent = cart.reduce((total, item) => total + item.quantity, 0);
                
                // Calculate total
                const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                cartTotalEl.textContent = `$${total.toFixed(2)}`;

                
                // Render cart items
                if (cart.length === 0) {
                    cartItemsEl.innerHTML = '<p class="text-gray-500 text-center py-8">Your cart is empty</p>';
                } else {
                    cartItemsEl.innerHTML = cart.map(item => `
                        <div class="flex justify-between items-center py-3 px-2 cart-item">
                            <div class="flex-1">
                                <h4 class="font-medium">${item.name}</h4>
                                <p class="text-gray-600">$${item.price.toFixed(2)} x ${item.quantity}</p>
                            </div>
                            <div class="flex items-center">
                                <button class="text-gray-500 hover:text-orange-500 mr-2 remove-item" data-id="${item.id}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                                <span class="font-bold">$${(item.price * item.quantity).toFixed(2)}</span>
                            </div>
                        </div>
                    `).join('');
                    
                    // Add event listeners to remove buttons
                    document.querySelectorAll('.remove-item').forEach(button => {
                        button.addEventListener('click', removeFromCart);
                    });
                }
            }

            // Remove from cart function
            function removeFromCart(e) {
                const id = e.target.closest('button').getAttribute('data-id');
                cart = cart.filter(item => item.id !== id);
                updateCart();
            }

            // MongoDB API Functions (Simulated)
            async function fetchProducts() {
                // In a real app, you would fetch from your backend API
                // Example:
                // const response = await fetch('/api/products');
                // return await response.json();
                return products;
            }

            async function createOrder(orderData) {
                // In a real app, you would post to your backend API
                // Example:
                // const response = await fetch('/api/orders', {
                //     method: 'POST',
                //     headers: {
                //         'Content-Type': 'application/json'
                //     },
                //     body: JSON.stringify(orderData)
                // });
                // return await response.json();
                
                console.log('Order created:', orderData);
                return { success: true, orderId: new Date().getTime().toString() };
            }

            // Event Listeners
            cartBtn.addEventListener('click', () => {
                cartModal.classList.remove('hidden');
            });

            closeCartBtn.addEventListener('click', () => {
                cartModal.classList.add('hidden');
            });

            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('active');
            });

            // Initialize
            document.addEventListener('DOMContentLoaded', () => {
                renderProducts();
                
                // Simulate fetching products from MongoDB
                fetchProducts().then(fetchedProducts => {
                    // products = fetchedProducts; // Uncomment in real implementation
                    renderProducts();
                });
            });
        </script>
    </body>
    </html>