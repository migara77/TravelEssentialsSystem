<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#065F46',
                        secondary: '#047857',
                        accent: '#10B981',
                        neutral: '#F3F4F6'
                    },
                }
            }
        }
    </script>

    <style>
        .content-section {
            display: none;
        }
        .content-section.active {
            display: block;
        }
        
    </style>
</head>
<body class="bg-neutral min-h-screen font-sans">
    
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
        <a href="Contact_Us.php" class="hover:text-green-500 transition duration-300 font-semibold tracking-wider">Contact Us</a>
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
      <a href="Contact_Us.php" class="block p-3 hover:text-green-500 transition duration-300 tracking-wider">Contact Us</a>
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
    <div class="flex">
       <!-- Sidebar -->
<!-- Sidebar -->
<aside class=" bg-white text-green-800 font-semibold w-1/5 h-screen p-6 fixed z-10 border-4 border-green-500">
    <h1 class="text-2xl font-bold mb-8">Admin Dashboard</h1>
    <ul class="space-y-4">
        <div class="border-b-2 border-green-500 py-2">
            <li><a href="#" data-section="general-management" class="nav-link hover:text-accent block">General Management</a></li>
        </div>
        <div class="border-b-2 border-green-500 py-2">
            <li><a href="#" data-section="content-management" class="nav-link hover:text-accent block">Content Management</a></li>
        </div>
        <div class="border-b-2 border-green-500 py-2">
            <li><a href="#" data-section="stock-management" class="nav-link hover:text-accent block">Stock Management</a></li>
        </div>
        <div class="border-b-2 border-green-500 py-2">
            <li><a href="#" data-section="reports" class="nav-link hover:text-accent block">Reports and Analytics</a></li>
        </div>
        <div class="border-b-2 border-green-500 py-2">
            <li><a href="#" data-section="supplier-guider" class="nav-link hover:text-accent block">Supplier & Guider Oversight</a></li>
        </div>
    </ul>
</aside>



        <!-- Main Content -->
        <main class="flex-1 ml-[20%] w-full p-10">

            <!-- General Management Section -->
<section id="general-management" class="content-section active">
    <h2 class="text-xl font-semibold text-secondary mb-4">General Management</h2>
    <div class="grid grid-cols-1 gap-6 justify-center">
        <div class="bg-white p-6 shadow-lg rounded-lg w-full max-w-md mx-auto">
            <h3 class="font-bold text-lg mb-2">User Accounts</h3>
            <p>Create, update, deactivate user accounts with ease.</p>
            <button onclick="showUserManagement()" class="bg-accent text-white px-4 py-2 mt-4 rounded">Manage Users</button>
        </div>
    </div>
</section>

<!-- User Management Component -->
<user-management-section class="content-section"></user-management-section>

<!-- Stock Management Section -->
<div id="stock-management" class="content-section active">
    <h2 class="text-xl font-semibold text-secondary mb-4">Stock Management</h2>
    <div class="grid grid-cols-1 gap-6 justify-center">
        <div class="bg-white p-6 shadow-lg rounded-lg w-full max-w-md mx-auto">
            <h3 class="font-bold text-lg mb-2">Monitor Stock</h3>
            <p>Set restock thresholds and approve supplier products.</p>
            <button onclick="showStockManagement()" class="bg-accent text-white px-4 py-2 mt-4 rounded">Manage Stock</button>
        </div>
    </div>
</div>

<!-- Stock Management Component -->
<stock-management-section class="content-section"></stock-management-section>

<!-- Travel Packages Section -->
<section id="content-management" class="content-section active">
    <h2 class="text-xl font-semibold text-secondary mb-4">Content Management</h2>
    <div class="grid grid-cols-1 gap-6 justify-center">
        <div class="bg-white p-6 shadow-lg rounded-lg w-full max-w-md mx-auto">
            <h3 class="font-bold text-lg mb-2">Travel Packages</h3>
            <p>Highlight seasonal and eco-friendly travel bundles.</p>
            <button id="openModalButton" class="bg-accent text-white px-4 py-2 mt-4 rounded">Manage Packages</button>
        </div>
    </div>

<!-- Travel Package Modal Component -->
<travel-package-modal></travel-package-modal>

<!-- Travel Log Section -->
    <h2 class="text-xl font-semibold text-secondary mb-4">Content Management</h2>
    <div class="grid grid-cols-1 gap-6 justify-center">
        <div class="bg-white p-6 shadow-lg rounded-lg w-full max-w-md mx-auto">
            <h3 class="font-bold text-lg mb-2">User Accounts</h3>
            <p>Create, update, deactivate user accounts with ease.</p>
            <button onclick="showTravelLogModal()" class="bg-accent text-white px-4 py-2 mt-4 rounded">Travel Log</button>
        </div>
    </div>
</section>

<!-- Travel Log Modal Component -->
<travel-log-modal></travel-log-modal>


<!-- Reports Section -->
<section id="reports" class="content-section active">
    <h2 class="text-xl font-semibold text-secondary mb-4">Reports and Analytics</h2>
    <div class="grid grid-cols-1 gap-6 justify-center">
        <div class="bg-white p-6 shadow-lg rounded-lg w-full max-w-md mx-auto">
            <h3 class="font-bold text-lg mb-2">Inventory Reports</h3>
            <p>Generate inventory reports showing trends and sales.</p>
            <button id="openReportModal" class="bg-accent text-white px-4 py-2 mt-4 rounded">Generate Reports</button>
        </div>
    </div>
</section>

 <!-- Inventory custom modal component -->
 <report-modal></report-modal>

<!-- Supplier & Guider Oversight Section -->
<section id="supplier-guider" class="content-section active">
    <h2 class="text-xl font-semibold text-secondary mb-4">Supplier & Guider Oversight</h2>
    
    <!-- Monitor Supplier Performance -->
    <div class="grid grid-cols-1 gap-6 mb-8 justify-center">
        <div class="bg-white p-6 shadow-lg rounded-lg w-full max-w-md mx-auto">
            <h3 class="font-bold text-lg mb-2">Monitor Supplier Performance</h3>
            <p>Track the performance of suppliers based on timely deliveries, quality ratings, and customer feedback.</p>
            <button onclick="document.querySelector('supplier-performance-modal').open()" class="bg-accent text-white px-4 py-2 mt-4 rounded">View Supplier Performance</button>
        </div>
    </div>
    
    <!-- Monitor Guider Feedback -->
    <div class="grid grid-cols-1 gap-6 justify-center">
        <div class="bg-white p-6 shadow-lg rounded-lg w-full max-w-md mx-auto">
            <h3 class="font-bold text-lg mb-2">Evaluate Guider Feedback</h3>
            <p>Review and analyze feedback from guides to enhance customer engagement and guide effectiveness.</p>
            <button onclick="document.querySelector('guider-feedback-modal').open()" class="bg-accent text-white px-4 py-2 mt-4 rounded">View Guider Feedback</button>
        </div>
    </div>
    </section>

    <!-- supplier-performance-modal component -->        
    <supplier-performance-modal></supplier-performance-modal>
    <!-- guider-feedback-modal -->  
    <guider-feedback-modal></guider-feedback-modal>         
</main>

    <!-- Custom Web Component for User Management -->
    <script>
        class UserManagementSection extends HTMLElement {
            constructor() {
                super();
                this.innerHTML = `
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-semibold text-secondary">User Management</h2>
                            <button onclick="goBack()" class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>
                        </div>
                        
                        <!-- Add User Form -->
                        <div class="bg-white p-6 rounded-lg shadow-lg mb-6">
                            <h3 class="font-bold text-lg mb-4">Add New User</h3>
                            <form id="addUserForm" class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Username</label>
                                        <input type="text" class="w-full p-2 border rounded" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Email</label>
                                        <input type="email" class="w-full p-2 border rounded" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Role</label>
                                        <select class="w-full p-2 border rounded">
                                            <option>Admin</option>
                                            <option>User</option>
                                            <option>Guide</option>
                                            <option>Supplier</option>

                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium mb-1">Status</label>
                                        <select class="w-full p-2 border rounded">
                                            <option>Active</option>
                                            <option>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="bg-accent text-white px-4 py-2 rounded">Add User</button>
                            </form>
                        </div>

                        <!-- User List -->
                        <div class="bg-white p-6 rounded-lg shadow-lg">
                            <h3 class="font-bold text-lg mb-4">User List</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="bg-gray-100">
                                            <th class="px-6 py-3 text-left">Username</th>
                                            <th class="px-6 py-3 text-left">Email</th>
                                            <th class="px-6 py-3 text-left">Role</th>
                                            <th class="px-6 py-3 text-left">Status</th>
                                            <th class="px-6 py-3 text-left">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="userTableBody">
                                        <!-- Sample user row -->
                                        <tr>
                                            <td class="px-6 py-4">migara</td>
                                            <td class="px-6 py-4">migara@.com</td>
                                            <td class="px-6 py-4">Admin</td>
                                            <td class="px-6 py-4">
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded">Active</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <button class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                                                <button class="text-red-600 hover:text-red-800">Delete</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                `;

                // Add form submission handler
                this.querySelector('#addUserForm').addEventListener('submit', (e) => {
                    e.preventDefault();
                    // Handle form submission here
                    alert('User added successfully!');
                });
            }
        }

        // Register the custom element
        customElements.define('user-management-section', UserManagementSection);

        // Navigation Functions
        function showUserManagement() {
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            document.querySelector('user-management-section').classList.add('active');
        }

        function goBack() {
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById('general-management').classList.add('active');
        }

        // Sidebar Navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const sectionId = e.target.dataset.section;
                document.querySelectorAll('.content-section').forEach(section => {
                    section.classList.remove('active');
                });
                document.getElementById(sectionId).classList.add('active');
            });
        });
    </script>
<!-- Stock Management Web Component Script -->
<script>
    class StockManagementSection extends HTMLElement {
        constructor() {
            super();
            this.innerHTML = `
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-secondary">Stock Management</h2>
                        <button onclick="goBack()" class="bg-gray-500 text-white px-4 py-2 rounded">Back</button>
                    </div>
                    
                    <!-- Stock Management Table -->
                        <table class="min-w-full table-auto mt-4 border-collapse">
                            <thead>
                                <tr class="bg-green-700 text-white">
                                    <th class="px-4 py-2 text-left">Product Image</th>
                                    <th class="px-4 py-2 text-left">Product ID</th>
                                    <th class="px-4 py-2 text-left">Product Name</th>
                                    <th class="px-4 py-2 text-left">Description</th>
                                    <th class="px-4 py-2 text-left">Stock Level</th>
                                    <th class="px-4 py-2 text-left">Restock Threshold</th>
                                    <th class="px-4 py-2 text-left">Restock Date</th>
                                    <th class="px-4 py-2 text-left">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr data-product-id="STK001" class="border-b">
                                    <td class="px-4 py-2"><img src="https://th.bing.com/th/id/OIP.MOo5VCYcmdc5g8LDCtYM6wHaHa?rs=1&pid=ImgDetMain" alt="Product 1" class="product-image"></td>
                                    <td class="px-4 py-2">STK001</td>
                                    <td class="px-4 py-2">Eco-Friendly Travel Bag</td>
                                    <td class="px-4 py-2">Durable, eco-friendly bag for travel with multiple compartments.</td>
                                    <td class="px-4 py-2">15</td>
                                    <td class="px-4 py-2">
                                        <input type="number" value="10" min="1" class="px-3 py-1 border rounded restock-threshold">
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="date" class="px-3 py-1 border rounded restock-date">
                                    </td>
                                    <td class="px-4 py-2">
                                        <button onclick="approveStock(this)" class="bg-green-500 text-white px-3 py-1 rounded">Approve</button>
                                        <button onclick="setRestock(this)" class="bg-blue-500 text-white px-3 py-1 rounded">Set Restock</button>
                                    </td>
                                </tr>
                                <tr data-product-id="STK002" class="border-b">
                                    <td class="px-4 py-2"><img src="https://th.bing.com/th/id/OIP.ujEbLZMBcBOVfxeNn6w9DwHaGZ?rs=1&pid=ImgDetMain" alt="Product 2" class="product-image"></td>
                                    <td class="px-4 py-2">STK002</td>
                                    <td class="px-4 py-2">Seasonal Travel Pillow</td>
                                    <td class="px-4 py-2">Comfortable travel pillow for long trips, made from soft materials.</td>
                                    <td class="px-4 py-2">5</td>
                                    <td class="px-4 py-2">
                                        <input type="number" value="3" min="1" class="px-3 py-1 border rounded restock-threshold">
                                    </td>
                                    <td class="px-4 py-2">
                                        <input type="date" class="px-3 py-1 border rounded restock-date">
                                    </td>
                                    <td class="px-4 py-2">
                                        <button onclick="approveStock(this)" class="bg-green-500 text-white px-3 py-1 rounded">Approve</button>
                                        <button onclick="setRestock(this)" class="bg-blue-500 text-white px-3 py-1 rounded">Set Restock</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>


                    <!-- Stock Alert Message -->
                    <div id="stockAlert" class="alert hidden">
                        <strong>Warning:</strong> The stock level is below the restock threshold.
                    </div>

                    <div class="mt-4">
                        <button type="button" onclick="closeStockManagement()" class="bg-gray-500 text-white px-4 py-2 rounded">Close</button>
                    </div>
                </div>
            `;
        }
    }

    // Register the custom element
    customElements.define('stock-management-section', StockManagementSection);

    // Navigation Functions
    function showStockManagement() {
        document.querySelectorAll('.content-section').forEach(section => {
            section.classList.remove('active');
        });
        document.querySelector('stock-management-section').classList.add('active');
    }

    function closeStockManagement() {
        document.querySelectorAll('.content-section').forEach(section => {
            section.classList.remove('active');
        });
        document.getElementById('stock-management').classList.add('active');
    }

    // Approve Stock Function
    function approveStock(button) {
        const productRow = button.closest('tr');
        const productId = productRow.getAttribute('data-product-id');
        alert(`Product ${productId} has been approved.`);
        // Add logic to approve stock here (e.g., update stock status in the database)
    }

    // Set Restock Function
    function setRestock(button) {
        const productRow = button.closest('tr');
        const productId = productRow.getAttribute('data-product-id');
        const restockThreshold = productRow.querySelector('.restock-threshold').value;
        const restockDate = productRow.querySelector('.restock-date').value;
        const stockLevel = parseInt(productRow.querySelector('td:nth-child(5)').textContent.trim());

        // Check if stock is below the threshold
        if (stockLevel < restockThreshold) {
            document.getElementById('stockAlert').classList.remove('hidden');
        } else {
            document.getElementById('stockAlert').classList.add('hidden');
        }

        alert(`Restock threshold for product ${productId} set to ${restockThreshold} on ${restockDate}.`);
        // Add logic to set restock threshold here (e.g., update the database)
    }
</script>
<script>
    // Define the Travel Package Modal Custom Element
    class TravelPackageModal extends HTMLElement {
        constructor() {
            super();
            this.attachShadow({ mode: 'open' });
            this.render();
        }

        connectedCallback() {
            this.addEventListeners();
        }

        render() {
            this.shadowRoot.innerHTML = `
                <style>
                    .modal {
                        display: none;
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background-color: rgba(0, 0, 0, 0.5);
                        justify-content: center;
                        align-items: center;
                    }
                    .modal.active {
                        display: flex;
                    }
                    .modal-content {
                        background: white;
                        padding: 20px;
                        border-radius: 8px;
                        max-width: 800px;
                        width: 100%;
                    }
                    .table {
                        width: 100%;
                        border-collapse: collapse;
                    }
                    .table th, .table td {
                        padding: 10px;
                        text-align: left;
                        border: 1px solid #ddd;
                    }
                    .package-image {
                        width: 50px;
                        height: 50px;
                    }
                    .bg-accent { background-color: #4CAF50; }
                    .bg-red-500 { background-color: #f44336; }
                    .bg-blue-500 { background-color: #2196F3; }
                    .bg-gray-500 { background-color: #9e9e9e; }
                    .text-white { color: white; }
                    .rounded { border-radius: 4px; }
                </style>
                <div id="travelPackageModal" class="modal">
                    <div class="modal-content">
                        <h3 class="font-bold text-lg mb-4">Travel Packages</h3>
                        <p>Manage seasonal and eco-friendly travel bundles. You can add, update, or deactivate packages.</p>

                        <table class="table mt-4">
                            <thead>
                                <tr>
                                    <th>Package ID</th>
                                    <th>Package Name</th>
                                    <th>Type</th>
                                    <th>Price</th>
                                    <th>Image</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>TP001</td>
                                    <td>Summer Escape</td>
                                    <td>Seasonal</td>
                                    <td>$499</td>
                                    <td><img src="https://hips.hearstapps.com/hmg-prod/images/beautiful-tropical-sunset-scenery-two-sun-beds-royalty-free-image-1595368231.jpg" alt="Summer Escape" class="package-image"></td>
                                    <td><span class="text-green-500">Active</span></td>
                                    <td>
                                        <button onclick="editPackage('TP001')" class="bg-accent text-white px-3 py-1 rounded">Edit</button>
                                        <button onclick="deactivatePackage('TP001')" class="bg-red-500 text-white px-3 py-1 rounded">Deactivate</button>
                                        <button onclick="viewPackageDetails('TP001')" class="bg-blue-500 text-white px-3 py-1 rounded">View Details</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>TP002</td>
                                    <td>Eco-Friendly Tour</td>
                                    <td>Eco-Friendly</td>
                                    <td>$799</td>
                                    <td><img src="https://th.bing.com/th/id/OIP.t5GMhMQ1DXDI12Uod1_s-AHaE8?rs=1&pid=ImgDetMain" alt="Eco-Friendly Tour" class="package-image"></td>
                                    <td><span class="text-green-500">Active</span></td>
                                    <td>
                                        <button onclick="editPackage('TP002')" class="bg-accent text-white px-3 py-1 rounded">Edit</button>
                                        <button onclick="deactivatePackage('TP002')" class="bg-red-500 text-white px-3 py-1 rounded">Deactivate</button>
                                        <button onclick="viewPackageDetails('TP002')" class="bg-blue-500 text-white px-3 py-1 rounded">View Details</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                        
                        <div class="mt-4">
                            <button type="button" onclick="closeTravelPackageModal()" class="bg-gray-500 text-white px-4 py-2 rounded">Close</button>
                        </div>
                    </div>
                </div>
            `;
        }

        addEventListeners() {
            const modal = this.shadowRoot.getElementById('travelPackageModal');
            const closeBtn = this.shadowRoot.querySelector('button.bg-gray-500');
            closeBtn.addEventListener('click', () => this.closeModal(modal));
        }

        showModal() {
            const modal = this.shadowRoot.getElementById('travelPackageModal');
            modal.classList.add('active');
        }

        closeModal(modal) {
            modal.classList.remove('active');
        }
    }

    customElements.define('travel-package-modal', TravelPackageModal);

    // Open Modal on Button Click
    document.getElementById('openModalButton').addEventListener('click', () => {
        const modal = document.querySelector('travel-package-modal');
        modal.showModal();
    });

    // Simulate package editing, deactivation, and details view
    function editPackage(packageId) {
        console.log(`Editing package: ${packageId}`);
    }

    function deactivatePackage(packageId) {
        console.log(`Deactivating package: ${packageId}`);
    }

    function viewPackageDetails(packageId) {
        console.log(`Viewing details of package: ${packageId}`);
    }
</script>
<!-- Travel Log web component -->
<script>
    class TravelLogModal extends HTMLElement {
        constructor() {
            super();
            this.attachShadow({ mode: 'open' });
            this.shadowRoot.innerHTML = `
                <style>
                    /* Modal styles */
                    .modal {
                        display: none;
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background-color: rgba(0, 0, 0, 0.5);
                        justify-content: center;
                        align-items: center;
                    }
                    .modal-content {
                        background-color: white;
                        padding: 20px;
                        border-radius: 10px;
                        width: 80%;
                        max-width: 600px;
                    }
                    .modal.active {
                        display: flex;
                    }
                    .table {
                        width: 100%;
                        border-collapse: collapse;
                    }
                    .table th, .table td {
                        padding: 10px;
                        border: 1px solid #ddd;
                    }
                    .table th {
                        background-color: #f4f4f4;
                    }
                    .text-yellow-500 {
                        color: yellow;
                    }
                    .bg-accent {
                        background-color: #4caf50;
                    }
                    .bg-red-500 {
                        background-color: #f44336;
                    }
                    .bg-gray-500 {
                        background-color: #9e9e9e;
                    }
                        
                </style>
                <div class="modal" id="travelLogModal">
                    <div class="modal-content">
                        <h3 class="font-bold text-lg mb-4">Travel Logs</h3>
                        <p>Approve or reject travel logs and manage community posts.</p>
                        <table class="table mt-4">
                            <thead>
                                <tr>
                                    <th>Log ID</th>
                                    <th>User</th>
                                    <th>Destination</th>
                                    <th>Travel Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="logTableBody">
                                <tr data-log-id="TL001">
                                    <td>TL001</td>
                                    <td>Sugath</td>
                                    <td>Sigiriya/td>
                                    <td>2025-01-15</td>
                                    <td><span class="text-primary-500">Pending</span></td>
                                    <td>
                                        <button class="bg-accent text-white px-3 py-1 rounded approve-btn">Approve</button>
                                        <button class="bg-red-500 text-white px-3 py-1 rounded reject-btn">Reject</button>
                                    </td>
                                </tr>
                                <tr data-log-id="TL002">
                                    <td>TL002</td>
                                    <td>Premathilaka</td>
                                    <td>Kandy</td>
                                    <td>2025-02-20</td>
                                    <td><span class="text-primary-500">Pending</span></td>
                                    <td>
                                        <button class="bg-accent text-white px-3 py-1 rounded approve-btn">Approve</button>
                                        <button class="bg-red-500 text-white px-3 py-1 rounded reject-btn">Reject</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="mt-4">
                            <button type="button" onclick="closeTravelLogModal()" class="bg-gray-500 text-white px-4 py-2 rounded">Close</button>
                        </div>
                    </div>
                </div>
            `;
        }

        connectedCallback() {
            this.modal = this.shadowRoot.querySelector('.modal');
            this.approveButtons = this.shadowRoot.querySelectorAll('.approve-btn');
            this.rejectButtons = this.shadowRoot.querySelectorAll('.reject-btn');

            // Attach event listeners for approve/reject buttons
            this.approveButtons.forEach(button => {
                button.addEventListener('click', this.handleApprove.bind(this));
            });

            this.rejectButtons.forEach(button => {
                button.addEventListener('click', this.handleReject.bind(this));
            });
        }

        show() {
            this.modal.classList.add('active');
        }

        hide() {
            this.modal.classList.remove('active');
        }

        // Handle Approve button click
        handleApprove(event) {
            const logRow = event.target.closest('tr');
            const logId = logRow.getAttribute('data-log-id');
            const statusCell = logRow.querySelector('td:nth-child(5) span');
            
            statusCell.textContent = 'Approved';
            statusCell.classList.remove('text-yellow-500');
            statusCell.classList.add('text-green-500');
            alert(`Travel log ${logId} has been approved.`);
            
            // Handle approval logic here (e.g., update status in database)
        }

        // Handle Reject button click
        handleReject(event) {
            const logRow = event.target.closest('tr');
            const logId = logRow.getAttribute('data-log-id');
            const statusCell = logRow.querySelector('td:nth-child(5) span');
            
            statusCell.textContent = 'Rejected';
            statusCell.classList.remove('text-yellow-500');
            statusCell.classList.add('text-red-500');
            alert(`Travel log ${logId} has been rejected.`);
            
            // Handle rejection logic here (e.g., update status in database)
        }
    }

    customElements.define('travel-log-modal', TravelLogModal);

    // Modal Handling Functions
    function showTravelLogModal() {
        document.querySelector('travel-log-modal').show();
    }

    function closeTravelLogModal() {
        document.querySelector('travel-log-modal').hide();
    }
</script>
<script>
    class ReportModal extends HTMLElement {
        constructor() {
            super();
            this.attachShadow({ mode: 'open' });
            this.shadowRoot.innerHTML = `
                <style>
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 1000px;
            overflow-y: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .table th {
            background-color: #047857;
            color: white;
        }

        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .alert {
            background-color: #FFCCCC;
            color: #D8000C;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #D8000C;
            border-radius: 5px;
            font-weight: bold;
        }

        .product-info {
            margin-bottom: 10px;
        }
        </style>        
        <div id="modal" class="modal">
                    <div class="modal-content">
                        <h3 class="font-bold text-lg mb-4">Generate Inventory Reports</h3>
                        <p>Select report type and generate detailed trends and sales data.</p>

                        <!-- Report Type Selection -->
                        <div class="mb-4">
                            <label for="reportType" class="block text-sm font-medium">Report Type</label>
                            <select id="reportType" class="w-full px-4 py-2 border rounded">
                                <option value="sales-trends">Sales Trends</option>
                                <option value="product-performance">Product Performance</option>
                            </select>
                        </div>

                        <!-- Generate Report Button -->
                        <button id="generateReport" class="bg-accent text-white px-4 py-2 rounded">Generate Report</button>

                        <!-- Report Data Table -->
                        <div id="reportTableContainer" class="mt-6 hidden">
                            <h4 class="font-semibold text-lg mb-2">Report Data</h4>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Sales</th>
                                        <th>Trend</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody id="reportTableBody"></tbody>
                            </table>
                        </div>

                        <!-- Close Modal -->
                        <div class="mt-4">
                            <button id="closeModal" class="bg-gray-500 text-white px-4 py-2 rounded">Close</button>
                        </div>
                    </div>
                </div>
            `;
        }

        connectedCallback() {
            this.shadowRoot.getElementById('closeModal').addEventListener('click', () => this.closeModal());
            this.shadowRoot.getElementById('generateReport').addEventListener('click', () => this.generateReport());
        }

        openModal() {
            this.shadowRoot.getElementById('modal').classList.add('active');
        }

        closeModal() {
            this.shadowRoot.getElementById('modal').classList.remove('active');
        }

        generateReport() {
            const reportType = this.shadowRoot.getElementById('reportType').value;
            const reportTableBody = this.shadowRoot.getElementById('reportTableBody');
            const reportTableContainer = this.shadowRoot.getElementById('reportTableContainer');
            const reportData = this.generateSampleReportData(reportType);

            reportTableBody.innerHTML = '';

            reportData.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.productName}</td>
                    <td>${item.sales}</td>
                    <td>${item.trend}</td>
                    <td>${item.revenue}</td>
                `;
                reportTableBody.appendChild(row);
            });

            reportTableContainer.classList.remove('hidden');
        }

        generateSampleReportData(reportType) {
            return [
                {
                    productName: 'Eco-Friendly Travel Bag',
                    sales: 120,
                    trend: reportType === 'sales-trends' ? 'Increasing' : 'Stable',
                    revenue: '$3000'
                },
                {
                    productName: 'Seasonal Travel Pillow',
                    sales: 80,
                    trend: reportType === 'sales-trends' ? 'Decreasing' : 'Stable',
                    revenue: '$1600'
                },
                {
                    productName: 'Portable Power Bank',
                    sales: 200,
                    trend: reportType === 'sales-trends' ? 'Stable' : 'Increasing',
                    revenue: '$4000'
                }
            ];
        }
    }

    customElements.define('report-modal', ReportModal);

    document.getElementById('openReportModal').addEventListener('click', () => {
        document.querySelector('report-modal').openModal();
    });
</script>
<!-- Define the Supplier Performance Modal Custom Component -->
<script>
    class SupplierPerformanceModal extends HTMLElement {
      constructor() {
        super();
        this.attachShadow({ mode: 'open' });
        this.shadowRoot.innerHTML = `
          <style>
            .modal {
              display: none;
              position: fixed;
              top: 0;
              left: 0;
              width: 100%;
              height: 100%;
              background-color: rgba(0, 0, 0, 0.5);
              justify-content: center;
              align-items: center;
            }
            .modal.active {
              display: flex;
            }
            .modal-content {
              background-color: white;
              padding: 20px;
              border-radius: 8px;
              box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
              width: 80%;
              max-width: 600px;
            }
            .close-btn {
              background-color: red;
              color: white;
              padding: 10px 20px;
              border-radius: 5px;
              cursor: pointer;
            }
          </style>
  
          <div class="modal">
            <div class="modal-content">
              <h3>Supplier Performance Report</h3>
              <p>Track the performance metrics of suppliers based on the following:</p>
              <ul>
                <li>On-time deliveries</li>
                <li>Quality ratings</li>
                <li>Customer feedback</li>
              </ul>
              <table>
                <thead>
                  <tr>
                    <th>Supplier</th>
                    <th>On-Time Deliveries</th>
                    <th>Quality Rating</th>
                    <th>Customer Feedback</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Supplier A</td>
                    <td>95%</td>
                    <td>4.5/5</td>
                    <td>Excellent</td>
                  </tr>
                  <tr>
                    <td>Supplier B</td>
                    <td>80%</td>
                    <td>3.8/5</td>
                    <td>Good</td>
                  </tr>
                  <tr>
                    <td>Supplier C</td>
                    <td>90%</td>
                    <td>4.2/5</td>
                    <td>Very Good</td>
                  </tr>
                </tbody>
              </table>
              <button class="close-btn">Close</button>
            </div>
          </div>
        `;
        this.modal = this.shadowRoot.querySelector('.modal');
        this.closeButton = this.shadowRoot.querySelector('.close-btn');
        this.closeButton.addEventListener('click', this.closeModal.bind(this));
      }
  
      connectedCallback() {
        if (this.hasAttribute('active')) {
          this.modal.classList.add('active');
        }
      }
  
      open() {
        this.modal.classList.add('active');
      }
  
      closeModal() {
        this.modal.classList.remove('active');
      }
    }
  
    customElements.define('supplier-performance-modal', SupplierPerformanceModal);
  </script>
  
  <!-- Define the Guider Feedback Modal Custom Component -->
  <script>
    class GuiderFeedbackModal extends HTMLElement {
      constructor() {
        super();
        this.attachShadow({ mode: 'open' });
        this.shadowRoot.innerHTML = `
          <style>
            .modal {
              display: none;
              position: fixed;
              top: 0;
              left: 0;
              width: 100%;
              height: 100%;
              background-color: rgba(0, 0, 0, 0.5);
              justify-content: center;
              align-items: center;
            }
            .modal.active {
              display: flex;
            }
            .modal-content {
              background-color: white;
              padding: 20px;
              border-radius: 8px;
              box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
              width: 80%;
              max-width: 600px;
            }
            .close-btn {
              background-color: red;
              color: white;
              padding: 10px 20px;
              border-radius: 5px;
              cursor: pointer;
            }
          </style>
  
          <div class="modal">
            <div class="modal-content">
              <h3>Guider Feedback</h3>
              <p>Evaluate feedback from guides to improve their effectiveness:</p>
              <table>
                <thead>
                  <tr>
                    <th>Guider</th>
                    <th>Feedback Rating</th>
                    <th>Comments</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Guider A</td>
                    <td>4.7/5</td>
                    <td>Very informative and helpful</td>
                  </tr>
                  <tr>
                    <td>Guider B</td>
                    <td>4.2/5</td>
                    <td>Clear explanations, needs better communication</td>
                  </tr>
                  <tr>
                    <td>Guider C</td>
                    <td>4.5/5</td>
                    <td>Good interaction with clients</td>
                  </tr>
                </tbody>
              </table>
              <button class="close-btn">Close</button>
            </div>
          </div>
        `;
        this.modal = this.shadowRoot.querySelector('.modal');
        this.closeButton = this.shadowRoot.querySelector('.close-btn');
        this.closeButton.addEventListener('click', this.closeModal.bind(this));
      }
  
      connectedCallback() {
        if (this.hasAttribute('active')) {
          this.modal.classList.add('active');
        }
      }
  
      open() {
        this.modal.classList.add('active');
      }
  
      closeModal() {
        this.modal.classList.remove('active');
      }
    }
  
    customElements.define('guider-feedback-modal', GuiderFeedbackModal);
  </script>
  </div>
   <!-- Footer Section -->
 <footer class=" bg-gradient-to-r from-green-300 via-green-550 to-green-800 text-white text-center py-6">
      <div class="container mx-auto">
          <p class="text-lg">© 2024 Explore Lanka. All Rights Reserved.</p>
          <div class="mt-4">
          <a href="mailto:PackPath@gmail.com" class="text-sm text-white-400 hover:text-yellow-300 mx-2">
              <i class="fas fa-envelope"></i> PackPath@gmail.com
          </a>
          <a href="Help.php" class="text-sm text-white-400 hover:text-yellow-300 mx-2">
              <i class="fas fa-question-circle"></i> Help
          </a>
          <a href="Contact_Us.php" class="text-sm text-white-400 hover:text-yellow-300 mx-2">
              <i class="fas fa-phone-alt"></i> Contact Us
          </a>
          </div>
      </div>
  </footer>
</body>
</html>
