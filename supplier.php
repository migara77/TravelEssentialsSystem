<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Tasks</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
            z-index: 50;
            overflow-y: auto;
        }

        .modal.active {
            display: flex;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 900px;
            animation: scaleUp 0.3s ease-in-out;
        }

        @keyframes scaleUp {
            from {
                transform: scale(0.8);
            }
            to {
                transform: scale(1);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            font-size: 1.8rem;
            font-weight: bold;
            color: #1f2937;
        }

        .modal-close {
            cursor: pointer;
            background: #f87171;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.2s ease;
        }

        .modal-close:hover {
            background: #ef4444;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #e5e7eb;
        }

        th {
            background: #f3f4f6;
            font-weight: bold;
        }

        td img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        /* Gallery Styling */
        .gallery img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
            transition: transform 0.3s ease;
        }

        .gallery img:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
  <!-- Navigation Bar -->
<nav class="bg-gradient-to-r from-green-400 via-green-550 to-green-800 h-[100px] flex items-center text-white sticky top-0 shadow-lg z-10">
  <div class="container mx-auto flex justify-between items-center">
    <!-- Logo -->
    <a href="#" class="flex items-center">
      <img src="\TravelEssentialsSystem\Images\logo.png" alt="PackPath Logo" class="h-[230px] w-auto">
    </a>

    <!-- Hamburger Menu Button (Visible on small screens) -->
    <div class="md:hidden flex items-center">
      <button id="hamburger-icon" class="relative w-10 h-8 focus:outline-none">
        <div class="absolute bg-white h-1 w-6 rounded-lg transition-all duration-300 top-0 transform" id="line1"></div>
        <div class="absolute bg-white  h-1 w-6 rounded-lg transition-all duration-300 top-3 transform" id="line2"></div>
        <div class="absolute bg-white  h-1 w-6 rounded-lg transition-all duration-300 bottom-0 transform" id="line3"></div>
      </button>
    </div>

    <!-- Navigation Links (Hidden on small screens) -->
    <div class="hidden md:flex space-x-6">
      <a href="index.php" class="hover:text-green-500 transition duration-300 font-semibold tracking-wider">Home</a>
      <a href="shop.php" class="hover:text-green-500 transition duration-300 font-semibold tracking-wider">Shop</a>
      <a href="Packages.php" class="hover:text-green-500 transition duration-300 font-semibold tracking-wider">Packages</a>
      <a href="TripPlan.php" class="hover:text-green-500 transition duration-300 font-semibold tracking-wider">Plan Trip</a>
      <a href="Community.php" class="hover:text-green-500 transition duration-300 font-semibold tracking-wider">Community</a>
      <a href="OurStory.php" class="hover:text-green-500 transition duration-300 font-semibold tracking-wider">Our Story</a>
      <a href="Contact_Us.php" class="hover:text-green-500 transition duration-300 tracking-wider">Contact Us</a>
      <a href="help.php" class="hover:text-green-500 transition duration-300 font-semibold tracking-wider">Help</a>
    </div>

    <!-- Cart, Login, Sign Up, Profile -->
    <div class="flex items-center space-x-9">
      <a href="Cart.php" class="relative flex flex-col items-center">
        <i class="fas fa-shopping-cart text-white hover:text-yellow-300 text-xl"></i>
        <span class="text-xs text-white mt-1">Cart</span>
        <span class="absolute top-0 right-0 bg-red-600 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">3</span>
      </a>
      <a href="Login.php" class="hover:text-yellow-300 flex flex-col items-center">
        <i class="fas fa-sign-in-alt text-white hover:text-yellow-300 text-xl"></i>
        <span class="text-xs text-white mt-1">Login</span>
      </a>
      <a href="SignUp.php" class="hover:text-yellow-300 flex flex-col items-center">
        <i class="fas fa-user-plus text-white hover:text-yellow-300 text-xl"></i>
        <span class="text-xs text-white mt-1">Sign Up</span>
      </a>
      <a href="Profile.php" class="hover:text-yellow-300 flex flex-col items-center">
        <i class="fas fa-user-circle text-white hover:text-yellow-300 text-xl"></i>
        <span class="text-xs text-white mt-1">Profile</span>
      </a>
    </div>
  </div>
</nav>

<!-- Mobile Menu (Hidden by default) -->
<div id="mobile-menu" class="md:hidden hidden">
  <div class="p-4 bg-green-100 text-green-700">
    <a href="index.php" class="block p-3 text-lg font-semibold hover:text-green-500 transition duration-300 tracking-wider">Home</a>
    <a href="Shop.php" class="block p-3 text-lg font-semibold hover:text-green-500 transition duration-300 tracking-wider">Shop</a>
    <a href="Packages.php" class="block p-3 text-lg font-semibold hover:text-green-500 transition duration-300 tracking-wider">Packages</a>
    <a href="TripPlan.php" class="block p-3 text-lg font-semibold hover:text-green-500 transition duration-300 tracking-wider">Plan Trip</a>
    <a href="Community.php" class="block p-3 text-lg font-semibold hover:text-green-500 transition duration-300 tracking-wider">Community</a>
    <a href="OurStory.php" class="block p-3 text-lg font-semibold hover:text-green-500 transition duration-300 tracking-wider">Our Story</a>
    <a href="Contact_Us.php" class="hover:text-green-500 transition duration-300 tracking-wider">Contact Us</a>
    <a href="Help.php" class="block p-3 text-lg font-semibold hover:text-green-500 transition duration-300 tracking-wider">Help</a>
  </div>
</div>

<!-- JavaScript to Toggle Mobile Menu and Change Hamburger Icon Color -->
<script>
  const hamburgerIcon = document.getElementById('hamburger-icon');
  const mobileMenu = document.getElementById('mobile-menu');
  const line1 = document.getElementById('line1');
  const line2 = document.getElementById('line2');
  const line3 = document.getElementById('line3');

  hamburgerIcon.addEventListener('click', () => {
    // Toggle mobile menu visibility
    mobileMenu.classList.toggle('hidden');

    // Toggle hamburger lines animation
    line1.classList.toggle('rotate-45');
    line2.classList.toggle('opacity-0');
    line3.classList.toggle('-rotate-45');

    // Change color to white when menu is opened
    if (mobileMenu.classList.contains('hidden')) {
      hamburgerIcon.style.backgroundColor = ''; // Reset to default
      line1.style.backgroundColor = 'green'; 
      line2.style.backgroundColor = 'green';
      line3.style.backgroundColor = 'green';
    } else {
      hamburgerIcon.style.backgroundColor = 'white'; // Set background to white when menu is opened
      line1.style.backgroundColor = 'white'; 
      line2.style.backgroundColor = 'white';
      line3.style.backgroundColor = 'white';
    }
  });
</script>


<!-- Main Layout with Sidebar -->
<div class="flex">
  <!-- Sidebar -->
  <aside class="bg-white text-green-800 font-semibold w-1/5 h-screen p-6 fixed z-10 border-4 border-green-500">
    <h1 class="text-2xl font-bold mb-8">Supplier Dashboard</h1>
    <ul class="space-y-4">
      <div class="border-b-2 border-green-500 py-2">
        <li><a href="#inventory" class="nav-link hover:text-accent block">Inventory Management</a></li>
      </div>
      <div class="border-b-2 border-green-500 py-2">
        <li><a href="#rental" class="nav-link hover:text-accent block">Rental Management</a></li>
      </div>
      <div class="border-b-2 border-green-500 py-2">
        <li><a href="#order" class="nav-link hover:text-accent block">Order Fulfillment</a></li>
      </div>
    </ul>
  </aside>

  <!-- Main Content -->
  <section id="content" class="flex-1 p-10 ml-[20%] grid grid-cols-1 gap-6">
    <!-- Inventory Management -->
    <div id="inventory" class="content-section bg-white rounded-lg shadow-lg p-6">
      <div class="w-full h-60">
        <img src="https://th.bing.com/th/id/R.f4ee19fb248d1d60ecccc3b199f7c995?rik=M8QuNtoesfbplw&pid=ImgRaw&r=0" alt="Inventory Management" class="w-full h-full object-cover rounded">
      </div>
      <h2 class="text-xl font-bold mt-4 text-green-600">Product and Inventory Management</h2>
      <p class="mt-2 text-gray-700">Manage products, update stock, and provide customizable bundles for travelers.</p>
      <button onclick="showModal('inventoryModal')" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Manage Inventory</button>
    </div>

    <!-- Rental Management -->
    <div id="rental" class="content-section bg-white rounded-lg shadow-lg p-6">
      <div class="w-full h-60">
        <img src="https://th.bing.com/th/id/OIP.OFSJv-xSSnZ7iTPYnq_50wHaD4?rs=1&pid=ImgDetMain" alt="Rental Management" class="w-full h-full object-cover rounded">
      </div>
      <h2 class="text-xl font-bold mt-4 text-green-600">Rental and Marketplace</h2>
      <p class="mt-2 text-gray-700">List items for rental or sale, manage rental requests, and handle transactions.</p>
      <button onclick="showModal('rentalModal')" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Manage Rentals</button>
    </div>

    <!-- Order Fulfillment -->
    <div id="order" class="content-section bg-white rounded-lg shadow-lg p-6">
      <div class="w-full h-60">
        <img src="https://th.bing.com/th/id/OIP.tt07y8L5ubHLEAvdmL--2gHaE8?rs=1&pid=ImgDetMain" alt="Order Fulfillment" class="w-full h-full object-cover rounded">
      </div>
      <h2 class="text-xl font-bold mt-4 text-green-600">Order Fulfillment</h2>
      <p class="mt-2 text-gray-700">Process orders, communicate with users, and collaborate on promotions.</p>
      <button onclick="showModal('orderModal')" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Fulfill Orders</button>
    </div>
  </section>
</div>

<script>
  // Function to switch content based on sidebar selection
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const section = this.getAttribute('href').substring(1);

      // Hide all sections
      document.querySelectorAll('.content-section').forEach(content => {
        content.classList.add('hidden');
      });

      // Show the selected section
      document.getElementById(section).classList.remove('hidden');
    });
  });
</script>




    <!-- Modals -->
    <!-- Inventory Modal -->
    <div id="inventoryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Inventory Management</h2>
                <button class="modal-close" onclick="closeModal('inventoryModal')">Close</button>
            </div>
            <div>
                <p class="mb-4 text-gray-700">Manage your inventory by adding, editing, and removing products.</p>

                <!-- Inventory Table -->
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Description</th>
                                <th>Price ($)</th>
                                <th>Stock Quantity</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="inventoryTableBody">
                            <tr>
                                <td><img src="https://th.bing.com/th/id/OIP.sdKptWswB3CcCjLf0mS4ngHaE8?rs=1&pid=ImgDetMain" alt="Product 1"></td>
                                <td>Backpack</td>
                                <td>Durable hiking backpack</td>
                                <td>49.99</td>
                                <td>25</td>
                                <td>
                                    <button class="bg-blue-600 text-white px-4 py-2 rounded" onclick="editInventoryItem(this)">Edit</button>
                                    <button class="bg-red-600 text-white px-4 py-2 rounded" onclick="deleteInventoryItem(this)">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="https://th.bing.com/th/id/OIP.X4plVnojVy1edgO6s5aWFgHaE8?rs=1&pid=ImgDetMain" alt="Product 2"></td>
                                <td>Tent</td>
                                <td>4-person camping tent</td>
                                <td>89.99</td>
                                <td>10</td>
                                <td>
                                    <button class="bg-blue-600 text-white px-4 py-2 rounded" onclick="editInventoryItem(this)">Edit</button>
                                    <button class="bg-red-600 text-white px-4 py-2 rounded" onclick="deleteInventoryItem(this)">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Add New Product Form -->
                <h3 class="text-lg font-semibold mt-6 text-gray-800">Add New Product</h3>
                <form id="addProductForm" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="productImage" class="block text-sm font-medium text-gray-700">Product Image URL</label>
                        <input type="text" id="productImage" placeholder="Enter image URL" class="w-full border-gray-300 rounded mt-1">
                    </div>
                    <div>
                        <label for="productName" class="block text-sm font-medium text-gray-700">Product Name</label>
                        <input type="text" id="productName" placeholder="Enter product name" class="w-full border-gray-300 rounded mt-1">
                    </div>
                    <div>
                        <label for="productDescription" class="block text-sm font-medium text-gray-700">Description</label>
                        <input type="text" id="productDescription" placeholder="Enter description" class="w-full border-gray-300 rounded mt-1">
                    </div>
                    <div>
                        <label for="productPrice" class="block text-sm font-medium text-gray-700">Price ($)</label>
                        <input type="number" id="productPrice" placeholder="Enter price" class="w-full border-gray-300 rounded mt-1">
                    </div>
                    <div>
                        <label for="productStock" class="block text-sm font-medium text-gray-700">Stock Quantity</label>
                        <input type="number" id="productStock" placeholder="Enter quantity" class="w-full border-gray-300 rounded mt-1">
                    </div>
                    <div class="col-span-2 text-right">
                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Rental Modal -->
    <div id="rentalModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Manage Rentals</h2>
                <button class="modal-close" onclick="closeModal('rentalModal')">Close</button>
            </div>
            <div>
                <p class="mb-4 text-gray-700">Manage rental requests, approve or reject rentals.</p>

                <!-- Rental Table -->
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Item</th>
                                <th>Price ($)</th>
                                <th>Requested By</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="rentalTableBody">
                            <tr>
                                <td><img src="https://th.bing.com/th/id/OIP.Z9rN-R29pwjvlAYfHWJXvwHaHa?rs=1&pid=ImgDetMain" alt="Rental 1"></td>
                                <td>Hiking Boots</td>
                                <td>29.99</td>
                                <td>Shehan</td>
                                <td>Pending</td>
                                <td>
                                    <button class="bg-green-600 text-white px-4 py-2 rounded" onclick="approveRental(this)">Approve</button>
                                    <button class="bg-red-600 text-white px-4 py-2 rounded" onclick="rejectRental(this)">Reject</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Fulfillment Modal -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Order Fulfillment</h2>
                <button class="modal-close" onclick="closeModal('orderModal')">Close</button>
            </div>
            <div>
                <p class="mb-4 text-gray-700">Fulfill orders and mark them as completed.</p>

                <!-- Order Table -->
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="orderTableBody">
                            <tr>
                                <td>ORD123</td>
                                <td>Jeewantha</td>
                                <td>Backpack</td>
                                <td>Pending</td>
                                <td>
                                    <button class="bg-blue-600 text-white px-4 py-2 rounded" onclick="fulfillOrder(this)">Fulfill</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showModal(modalId) {
            document.getElementById(modalId).classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        function editInventoryItem(button) {
            const row = button.closest('tr');
            const productName = row.cells[1].innerText;
            const productDescription = row.cells[2].innerText;
            const productPrice = row.cells[3].innerText;
            const productStock = row.cells[4].innerText;

            // Populate the form with the existing data
            document.getElementById('productName').value = productName;
            document.getElementById('productDescription').value = productDescription;
            document.getElementById('productPrice').value = productPrice;
            document.getElementById('productStock').value = productStock;

            // Change the form action to edit
            document.getElementById('addProductForm').onsubmit = function(event) {
                event.preventDefault();
                alert('Product updated!');
                closeModal('inventoryModal');
            };

            showModal('inventoryModal');
        }

        function deleteInventoryItem(button) {
            const row = button.closest('tr');
            row.remove();
        }

        function approveRental(button) {
            const row = button.closest('tr');
            row.cells[4].innerText = 'Approved';
            button.disabled = true;
        }

        function rejectRental(button) {
            const row = button.closest('tr');
            row.cells[4].innerText = 'Rejected';
            button.disabled = true;
        }

        function fulfillOrder(button) {
            const row = button.closest('tr');
            row.cells[3].innerText = 'Completed';
            button.disabled = true;
        }
    </script>
</body>
</html>
