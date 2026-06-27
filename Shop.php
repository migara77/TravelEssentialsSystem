<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveler's Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.12.0/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .star:hover,
        .star:hover ~ .star {
            color: gold;
        }
    </style>
</head>
<body class="bg-gray-100">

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
<!-- Shop Section -->
<main class="py-12">
    <div class="container mx-auto">
        <h2 class="text-4xl font-bold text-center mb-10">Shop Essentials</h2>

        <div class="flex">
<!-- Sidebar -->
<div class="fixed top-32 w-64 bg-white text-green-800 p-5 h-[calc(100vh-4rem)] border-r border-green-200 shadow-lg ">
    <!-- Search Bar -->
    <div class="mt-8">
        <h3 class="text-lg font-medium mb-3 text-green-600">Search</h3>
        <input type="text" id="searchBar" placeholder="Search for items..." 
            class="w-full p-3 border border-green-300 rounded-lg bg-white text-green-800 shadow-sm focus:ring focus:ring-green-500 focus:outline-none">
    </div>

    <!-- Category Filters -->
    <div class="space-y-4">
        <h3 class="text-lg font-medium text-green-600">Categories</h3>
        <button class="w-full bg-green-100 hover:bg-green-500 hover:text-white px-4 py-2 rounded text-left transition" onclick="filterCategory('all')">All</button>
        <button class="w-full bg-green-100 hover:bg-green-500 hover:text-white px-4 py-2 rounded text-left transition" onclick="filterCategory('Backpacks')">Backpacks</button>
        <button class="w-full bg-green-100 hover:bg-green-500 hover:text-white px-4 py-2 rounded text-left transition" onclick="filterCategory('Travel Gadgets')">Travel Gadgets</button>
        <button class="w-full bg-green-100 hover:bg-green-500 hover:text-white px-4 py-2 rounded text-left transition" onclick="filterCategory('Camping Gear')">Camping Gear</button>
    </div>

    
</div>






<!-- Product List -->
<div class="ml-64  grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 p-8" id="productList"></div>

<!-- Quick View Modal -->
<div id="quickViewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white p-6 rounded-lg max-w-lg w-full">
        <h3 id="modalProductName" class="text-xl font-semibold">Product Name</h3>
        <div class="flex mt-4">
            <img id="modalProductImage" src="" alt="Product Image" class="w-1/2 h-48 object-cover rounded-lg">
            <div id="modalProductDetails" class="w-1/2 pl-4">
                <p id="modalProductPrice" class="text-gray-500">$0.00</p>
                <p id="modalProductDescription" class="text-gray-700 mt-2">Description here</p>
                
                <!-- Color Options with Images -->
                <div class="mt-4">
                    <label for="color" class="text-gray-600">Color</label>
                    <div class="flex mt-2" id="colorOptions"></div>
                </div>
                
                <!-- Size Options -->
                <div class="mt-4">
                    <label for="size" class="text-gray-600">Size</label>
                    <select id="size" class="mt-2 w-full p-2 border rounded-lg"></select>
                </div>

                <!-- Travel Types -->
                <div class="mt-4">
                    <label for="travel" class="text-gray-600">Travel Type</label>
                    <div id="travelTypes" class="flex mt-2"></div>
                </div>

                <div class="mt-4">
                    <span class="font-semibold">Ratings: </span>
                    <span class="text-yellow-500">★★★★☆</span>
                </div>

                <div class="flex mt-6">
                    <button id="addToCartBtn" class="bg-blue-500 text-white p-2 rounded mr-2 w-full">Add to Cart</button>
                    <button id="buyNowBtn" class="bg-green-500 text-white p-2 rounded w-full">Buy Now</button>
                </div>
                <div class="flex mt-4">
                    <button id="wishlistBtn" class="bg-yellow-500 text-white p-2 rounded w-full">Add to Wishlist</button>
                </div>
            </div>
        </div>
        <button id="closeModalBtn" class="bg-gray-500 text-white p-2 rounded mt-4 w-full">Close</button>
    </div>
</div>
<!-- Add this in the body to display the notification -->
<div id="notification" class="fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-green-500 text-white p-8 rounded-md shadow-lg hidden z-50 text-3xl">
    <span id="notificationMessage"></span>
</div>

<script>
    // Example Product Data
    const products = [
        {
    "id": 1,
    "name": "Travel Backpack",
    "price": 59.99,
    "category": "Backpacks",
    "image": "https://th.bing.com/th/id/OIP.avJviUMzQVr5yYWwFBvUXQHaJp?rs=1&pid=ImgDetMain",
    "colors": [
      { "name": "Black", "image": "https://img.drz.lazcdn.com/g/kf/S7480951893754f04a7c5d22c8464c789e.jpg_720x720q80.jpg_.webp" },
      { "name": "Blue", "image": "https://img.drz.lazcdn.com/g/kf/S0755ac05562c499bb41e95ed2d9b0ce0b.jpg_720x720q80.jpg_.webp" }
    ],
    "sizes": ["Medium", "Large"],
    "travelTypes": ["Hiking", "Adventures"]
  },
  {
    "id": 2,
    "name": "Hiking Backpack",
    "price": 89.99,
    "category": "Backpacks",
    "image": "https://th.bing.com/th/id/OIP.ydlf3LiE6DuPpHWQMuh7FAAAAA?rs=1&pid=ImgDetMain",
    "colors": [
      { "name": "Green", "image": "	https://img.drz.lazcdn.com/g/kf/Sd1b4ff33c1d34ef3a6e1eef112d9c3a5k.jpg_720x720q80.jpg_.webp" },
      { "name": "ACU", "image": "https://img.drz.lazcdn.com/g/kf/Sd1b4ff33c1d34ef3a6e1eef112d9c3a5k.jpg_720x720q80.jpg_.webp" }
    ],
    "sizes": ["Large", "Extra Large"],
    "travelTypes": ["Hiking", "Camping"]
  },
  {
    "id": 3,
    "name": "Lightweight Backpack",
    "price": 39.99,
    "category": "Backpacks",
    "image": "https://th.bing.com/th/id/OIP.EwzX-0_Uu1w-Duh2rI1pXQHaHa?w=500&h=500&rs=1&pid=ImgDetMain",
    "colors": [
      { "name": "Blue", "image": "https://img.drz.lazcdn.com/static/lk/p/1c22f3d3f729de1b9ad7fa8477583f73.jpg_720x720q80.jpg_.webp" },
      { "name": "Orange", "image": "https://th.bing.com/th/id/OIP.EwzX-0_Uu1w-Duh2rI1pXQHaHa?w=500&h=500&rs=1&pid=ImgDetMain" }
    ],
    "sizes": ["Medium", "Large"],
    "travelTypes": ["Hiking", "Camping"]
  },
  {
    "id": 4,
    "name": "Smart Travel Adapter",
    "price": 29.99,
    "category": "Travel Gadgets",
    "image": "https://th.bing.com/th/id/OIP.8IQmajCZI1EJnHcUfurRfwHaHa?rs=1&pid=ImgDetMain",
    "colors": [
      { "name": "Black", "image": "https://th.bing.com/th/id/OIP.8IQmajCZI1EJnHcUfurRfwHaHa?rs=1&pid=ImgDetMain" }
    ],
    "sizes": ["Universal"],
    "travelTypes": ["All-in-one"]
  },
  {
    "id": 5,
    "name": "Portable Power Bank",
    "price": 45.99,
    "category": "Travel Gadgets",
    "image": "https://th.bing.com/th/id/OIP.ha20oM4LQAnghFN_ACXdcgAAAA?rs=1&pid=ImgDetMain",
    "colors": [
      { "name": "Black", "image": "https://th.bing.com/th/id/OIP.ha20oM4LQAnghFN_ACXdcgAAAA?rs=1&pid=ImgDetMain" },
      { "name": "White", "image": "https://th.bing.com/th/id/OIP.MPH69BCrY_ir-9HJiPYAfAHaHa?rs=1&pid=ImgDetMain" }
    ],
    "sizes": ["5000mAh", "10000mAh"],
    "travelTypes": ["Phone Charging", "Tablet Charging"]
  },
  {
    "id": 6,
    "name": "Wireless Earbuds",
    "price": 59.99,
    "category": "Travel Gadgets",
    "image": "https://th.bing.com/th/id/R.ec0e153275a6c929efb10627a77ce024?rik=MtjoT9YnwlhsEA&pid=ImgRaw&r=0",
    "colors": [
      { "name": "Black", "image": "https://th.bing.com/th/id/OIP.Tgc7i704RjxEki5L7ZqiAgHaHA?rs=1&pid=ImgDetMain" },
      { "name": "White", "image": "https://th.bing.com/th/id/OIP.q2fxvadMn-wj19Q2oL7ItgHaE7?rs=1&pid=ImgDetMain" }
    ],
    "sizes": ["One Size"],
    "travelTypes": ["Music", "Phone Calls"]
  },
  {
    "id": 7,
    "name": "Camping Tent",
    "price": 119.99,
    "category": "Camping Gear",
    "image": "https://th.bing.com/th/id/R.094558ecb73235c0b697f22d39352e00?rik=dZODIMQENohDQw&pid=ImgRaw&r=0",
    "colors": [
      { "name": "Green", "image": "https://th.bing.com/th/id/OIP.0jXQ0KqxlKiJUBsqNCfV6wHaFj?w=800&h=600&rs=1&pid=ImgDetMain" },
      { "name": "Blue", "image": "https://th.bing.com/th/id/OIP.-BbYZLa2gKtB5wF0BahfUwHaHa?rs=1&pid=ImgDetMain" }
    ],
    "sizes": ["Medium", "Large"],
    "travelTypes": ["Camping", "Outdoor"]
  },
  {
    "id": 8,
    "name": "Sleeping Bag",
    "price": 49.99,
    "category": "Camping Gear",
    "image": "https://th.bing.com/th/id/R.5d5ac76dcb03b3a023ecd9794544fe55?rik=Kw273k4D87Hcgw&pid=ImgRaw&r=0",
    "colors": [
      { "name": "Red", "image": "https://th.bing.com/th/id/R.075f6c8c8b79e1c74b112aa3afcd6ec2?rik=nkgj7XO4q2hjMw&pid=ImgRaw&r=0" },
      { "name": "Blue", "image": "https://th.bing.com/th/id/OIP.R--SCsVkDFYsFo6jTWl-VAHaFj?rs=1&pid=ImgDetMain://via.placeholder.com/50/0000ff" }
    ],
    "sizes": ["Standard", "Extra Long"],
    "travelTypes": ["Camping", "Cold Weather"]
  },
  {
    "id": 9,
    "name": "Camping Stove",
    "price": 79.99,
    "category": "Camping Gear",
    "image": "https://th.bing.com/th/id/R.6d8fda06a03f2f0d8f5d8c45930e6903?rik=BotbY0%2fnwQeNNg&pid=ImgRaw&r=0",
    "colors": [
      { "name": "Silver", "image": "https://th.bing.com/th/id/R.efcc66547beb9de1f089b2eb57ed3186?rik=JoDlboGgTZqsdg&pid=ImgRaw&r=0" }
    ],
    "sizes": ["One Size"],
    "travelTypes": ["Camping", "Outdoor Cooking"]
  },
  {
    "id": 10,
    "name": "Waterproof Hiking Boots",
    "price": 99.99,
    "category": "Camping Gear",
    "image": "https://th.bing.com/th/id/OIP.K9ob7-noZTahdLSm76yaGQHaE8?rs=1&pid=ImgDetMain",
    "colors": [
      { "name": "Brown", "image": "https://th.bing.com/th/id/OIP.6LG444EEvSgL1LGNUOhjlwHaHF?rs=1&pid=ImgDetMain" },
      { "name": "Black", "image": "https://th.bing.com/th/id/OIP.2f5Cg9KQwYXVfbqyywXaFgHaG-?rs=1&pid=ImgDetMain" }
    ],
    "sizes": ["Medium", "Large"],
    "travelTypes": ["Hiking", "Mountain Climbing"]
  },
  {
  "id": 11,
  "name": "Waterproof Hiking Boots",
  "price": 99.99,
  "category": "Camping Gear",
  "image": "https://th.bing.com/th/id/OIP.2f5Cg9KQwYXVfbqyywXaFgHaG-?rs=1&pid=ImgDetMain",
  "colors": [
    { "name": "Brown", "image": "https://th.bing.com/th/id/OIP.2f5Cg9KQwYXVfbqyywXaFgHaG-?rs=1&pid=ImgDetMain" },
    { "name": "Black", "image": "https://th.bing.com/th/id/OIP.2f5Cg9KQwYXVfbqyywXaFgHaG-?rs=1&pid=ImgDetMain" }
  ],
  "sizes": ["Medium", "Large"],
  "travelTypes": ["Hiking", "Mountain Climbing"]
},
{
  "id": 12,
  "name": "Travel Pillow",
  "price": 19.99,
  "category": "Travel Gadgets",
  "image": "https://th.bing.com/th/id/R.f8fab1ce6c53421a041c95639edd6674?rik=lEUAWPCR4Qbhfg&pid=ImgRaw&r=0",
  "colors": [
    { "name": "Gray", "image": "https://www.travelinglifestyle.net/wp-content/uploads/2019/06/BCOZZY-Chin-Supporting-Patented-Travel-Pillow.jpg" },
    { "name": "Blue", "image": "https://th.bing.com/th/id/R.c55bc70bef5e96866ed56e32d905d939?rik=KBmg%2bb031frdAA&pid=ImgRaw&r=0" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Long Flights", "Car Travel"]
},
{
  "id": 13,
  "name": "Travel Water Bottle",
  "price": 24.99,
  "category": "Travel Gadgets",
  "image": "https://i.pinimg.com/736x/af/c6/42/afc6424b8f7a1f70029beca6d838afa0.jpg",
  "colors": [
    { "name": "Red", "image": "https://www.cloveandtwine.com/cdn/shop/products/custom-ocean-bottle-drinkware-15811345350744_750x.jpg?v=1682354094" },
    { "name": "Blue", "image": "https://i.pinimg.com/736x/af/c6/42/afc6424b8f7a1f70029beca6d838afa0.jpg" }
  ],
  "sizes": ["500ml", "1L"],
  "travelTypes": ["Hiking", "Camping"]
},
{
  "id": 14,
  "name": "Mini Luggage Scale",
  "price": 15.99,
  "category": "Travel Gadgets",
  "image": "https://th.bing.com/th/id/OIP.xfnQ1ni0ZjxJv9XcZztYWgHaHa?rs=1&pid=ImgDetMain",
  "colors": [
    { "name": "Black", "image": "https://m.media-amazon.com/images/I/51eSRQL+QiL._SL1200_.jpg" },
    { "name": "Gray", "image": "https://th.bing.com/th/id/R.d8fe37db7770b8b31416e8c40105072c?rik=7lM1n8kDGhn24Q&pid=ImgRaw&r=0" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Air Travel", "Cruise"]
},
{
  "id": 15,
  "name": "Universal Travel Plug Adapter",
  "price": 19.99,
  "category": "Travel Gadgets",
  "image": "https://th.bing.com/th/id/OIP.tM7Ayq9RxnUeVRhVUzgR8AHaHa?rs=1&pid=ImgDetMain",
  "colors": [
    { "name": "Black", "image": "https://th.bing.com/th/id/OIP.tM7Ayq9RxnUeVRhVUzgR8AHaHa?rs=1&pid=ImgDetMain" },
    { "name": "White", "image": "https://th.bing.com/th/id/OIP.psjTGNrdiBXRifrO-AzAlQHaHB?rs=1&pid=ImgDetMain" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["International Travel"]
},
{
  "id": 16,
  "name": "Portable Bluetooth Speaker",
  "price": 59.99,
  "category": "Travel Gadgets",
  "image": "https://th.bing.com/th/id/OIP.x3zFvWwkmvt28h5AlnCZLwHaHa?rs=1&pid=ImgDetMain",
  "colors": [
    { "name": "Black", "image": "https://i.pinimg.com/originals/de/47/1f/de471f1c45f17042c7ca68b91d561928.jpg" },
    { "name": "Blue", "image": "https://th.bing.com/th/id/OIP.g-IXaRH2deMRDkasq9BDFQHaHa?rs=1&pid=ImgDetMain" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Outdoor Adventures", "Beach Trips"]
},
{
  "id": 17,
  "name": "Portable Fan",
  "price": 15.99,
  "category": "Travel Gadgets",
  "image": "https://m.media-amazon.com/images/I/61ozvQDZKQL.jpg",
  "colors": [
    { "name": "White", "image": "https://c15.hongcdn.com/uploads/2305/12172627145.jpg" },
    { "name": "Black", "image": "https://th.bing.com/th/id/OIP.v3015dE5UL2JwjcgY_exuwHaHa?rs=1&pid=ImgDetMain" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Outdoor Adventures", "Beach Trips"]
},
{
  "id": 18,
  "name": "Travel Mug",
  "price": 14.99,
  "category": "Travel Gadgets",
  "image": "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQQUT7ztBtCS-n5Qb6yal4X9_M5ydB0i9IgLQ&s",
  "colors": [
    { "name": "white", "image": "https://th.bing.com/th/id/OIP.aNxGc-Fgd8KGg57LSBxNygHaGW?rs=1&pid=ImgDetMain" },
    { "name": "Blue", "image": "https://i.pinimg.com/736x/48/e1/e5/48e1e57d1ddc198b7fed6a8a22953233.jpg" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Coffee Lovers", "Morning Commute"]
},
{
  "id": 19,
  "name": "Anti-theft Backpack",
  "price": 69.99,
  "category": "Backpacks",
  "image": "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJDrJIJd4k-HdF-UCA5oHxQNdjc7uk_TYmDQ&s",
  "colors": [
    { "name": "Gray", "image": "https://th.bing.com/th/id/OIP.z_SmjIlk2SQucb8_6DksmgHaE7?w=728&h=485&rs=1&pid=ImgDetMain" },
    { "name": "Black", "image": "https://th.bing.com/th/id/OIP.1uMfHbpeR4G3XslHUaPP8gHaE8?rs=1&pid=ImgDetMain" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Travel Security", "City Tours"]
},
{
  "id": 20,
  "name": "Mini Folding Bike",
  "price": 199.99,
  "category": "Travel Gadgets",
  "image": "https://mediapool.bmwgroup.com/cache/P9/201303/P90115751/P90115751-mini-lifestyle-collection-mini-folding-bike-lime-03-2013-600px.jpg",
  "colors": [
    { "name": "Lime Green", "image": "https://mediapool.bmwgroup.com/cache/P9/201303/P90115751/P90115751-mini-lifestyle-collection-mini-folding-bike-lime-03-2013-600px.jpg" },
    { "name": "Black", "image": "https://th.bing.com/th/id/R.a876a6c8a071651ad629e733a421bdef?rik=HPM8hYVs1nUNAg&pid=ImgRaw&r=0" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Urban Commute", "Adventure"]
},
{
  "id": 21,
  "name": "Luggage Tags",
  "price": 6.99,
  "category": "Travel Gadgets",
  "image": "https://m.media-amazon.com/images/I/71rvlslWnML._AC_UF894,1000_QL80_.jpg",
  "colors": [
    { "name": "Red", "image": "https://m.media-amazon.com/images/I/71rvlslWnML._AC_UF894,1000_QL80_.jpg" },
    { "name": "Blue", "image": "https://th.bing.com/th/id/OIP.MaOlpwndf_vcMecvGZ0rqgHaEo?rs=1&pid=ImgDetMain" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Travel Organization"]
},
{
  "id": 22,
  "name": "Travel Toiletry Bag",
  "price": 19.99,
  "category": "Travel Gadgets",
  "image": "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTeU02vo6WN4ppfJ2CwtWzYXsakNalPqzME3A&s",
  "colors": [
    { "name": "Black", "image": "https://th.bing.com/th/id/R.63167a3c5fa97fc08fad28b44c31e1fc?rik=oSwVAF94ZlevdQ&pid=ImgRaw&r=0" },
    { "name": "Gray", "image": "https://th.bing.com/th/id/OIP.fsc85ZJi3BQFIIcNA5xVoAHaHa?rs=1&pid=ImgDetMain" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Travel Organization", "Weekend Getaways"]
},
{
  "id": 23,
  "name": "Smart Water Bottle",
  "price": 25.99,
  "category": "Travel Gadgets",
  "image": "https://www.waterbottle.tech/wp-content/uploads/2021/08/hidrate-spark-smart-water-bottle.jpg",
  "colors": [
    { "name": "White", "image": "https://www.waterbottle.tech/wp-content/uploads/2021/08/hidrate-spark-smart-water-bottle.jpg" },
    { "name": "Black", "image": "https://th.bing.com/th/id/OIP.e4f8hJtkbFOKb16-nf96VAAAAA?rs=1&pid=ImgDetMain" }
  ],
  "sizes": ["One Size"],
  "travelTypes": ["Fitness", "Outdoor Adventures"]
},
{
  "id": 24,
  "name": "Compression Socks",
  "price": 12.99,
  "category": "Travel Gadgets",
  "image": "https://b2976109.smushcdn.com/2976109/wp-content/uploads/2019/04/compression_stockings_750.jpeg?lossy=2&strip=1&webp=1",
  "colors": [
    { "name": "Black", "image": "https://b2976109.smushcdn.com/2976109/wp-content/uploads/2019/04/compression_stockings_750.jpeg?lossy=2&strip=1&webp=1" },
    { "name": "Beige", "image": "https://b2976109.smushcdn.com/2976109/wp-content/uploads/2019/04/compression_stockings_750.jpeg?lossy=2&strip=1&webp=1" }
  ],
  "sizes": ["S", "M", "L", "XL"],
  "travelTypes": ["Long Flights", "Comfort"]
}
    ];


// Initialize cart array
const cart = [];

// Function to generate the product list dynamically
function generateProductList() {
    const productList = document.getElementById("productList");
    productList.innerHTML = '';  // Clear existing products first

    products.forEach((product, index) => {
        const productDiv = document.createElement("div");
        productDiv.classList.add(
            "bg-white", 
            "p-6", 
            "rounded-lg", 
            "shadow-lg", 
            "relative", 
            "hover:shadow-2xl", 
            "transition-all", 
            "duration-300"
        );

        productDiv.innerHTML = `
            <img src="${product.image}" 
                alt="${product.name}" 
                class="w-full h-48 object-cover rounded-lg cursor-pointer product-image" 
                data-index="${index}">
            <h3 class="text-xl font-semibold mt-4">${product.name}</h3>
            <p class="text-gray-500 mt-2">$${product.price.toFixed(2)}</p>
            <div class="mt-2">
                <span class="text-sm text-gray-600">${product.category}</span>
            </div>
            <div class="mt-2 flex flex-wrap gap-1">
                ${product.travelTypes.map(type => 
                    `<span class="text-xs bg-gray-100 px-2 py-1 rounded">${type}</span>`
                ).join('')}
            </div>
        `;
        productList.appendChild(productDiv);
    });
}

const productList = document.getElementById("productList");
const searchBar = document.getElementById("searchBar");

// Render product list
function renderProducts(productsToRender) {
    productList.innerHTML = ""; // Clear current product list
    productsToRender.forEach(product => {
        const productCard = `
            <div class="bg-green p-4 rounded-lg shadow-md">
                <img src="${product.image}" alt="${product.name}" class="w-full h-48 object-cover rounded-md mb-4">
                <h3 class="text-lg font-semibold">${product.name}</h3>
                <p class="text-gray-600">Category: ${product.category}</p>
                <p class="text-gray-800 font-bold">$${product.price.toFixed(2)}</p>
                <div class="flex space-x-2 mt-4">
                    ${product.colors.map(color => `<div class="w-6 h-6 rounded-full" style="background-image: url('${color.image}');"></div>`).join("")}
                </div>
            </div>
        `;
        productList.innerHTML += productCard;
    });
}

// Filter products by category
function filterCategory(category) {
    const filteredProducts = category === "all" ? products : products.filter(product => product.category === category);
    renderProducts(filteredProducts);
}

// Search products by name
function searchProducts() {
    const query = searchBar.value.toLowerCase();
    const filteredProducts = products.filter(product => product.name.toLowerCase().includes(query));
    renderProducts(filteredProducts);
}

// Attach event listener to search bar
searchBar.addEventListener("input", searchProducts);

// Initial render
renderProducts(products);

// Event listener for DOMContentLoaded
document.addEventListener('DOMContentLoaded', function () {
    // Generate product list
    generateProductList();

    // Close modal when clicking outside
    document.getElementById("quickViewModal").addEventListener("click", function (e) {
        if (e.target === this) {
            this.classList.add("hidden");
        }
    });

    // Open modal with product details
    document.getElementById("productList").addEventListener("click", function (e) {
        if (e.target.classList.contains("product-image")) {
            const productIndex = e.target.getAttribute("data-index");
            const product = products[productIndex];

            // Populate modal with product details
            document.getElementById("modalProductName").innerText = product.name;
            document.getElementById("modalProductPrice").innerText = `$${product.price}`;
            document.getElementById("modalProductDescription").innerText = product.description;
            document.getElementById("modalProductImage").src = product.image;

            // Populate color options
            const colorOptions = document.getElementById("colorOptions");
            colorOptions.innerHTML = "";
            product.colors.forEach(color => {
                const colorImage = document.createElement("img");
                colorImage.src = color.image;
                colorImage.alt = color.name;
                colorImage.classList.add("w-12", "h-12", "cursor-pointer", "color-option");
                colorImage.setAttribute("data-color", color.name);
                colorOptions.appendChild(colorImage);
            });

            // Populate size options
            const sizeSelect = document.getElementById("size");
            sizeSelect.innerHTML = "";
            product.sizes.forEach(size => {
                const option = document.createElement("option");
                option.value = size;
                option.textContent = size;
                sizeSelect.appendChild(option);
            });

            // Populate travel types
            const travelTypesDiv = document.getElementById("travelTypes");
            travelTypesDiv.innerHTML = "";
            product.travelTypes.forEach(travel => {
                const travelType = document.createElement("span");
                travelType.textContent = travel;
                travelType.classList.add("px-2", "py-1", "bg-gray-200", "rounded", "mr-2");
                travelTypesDiv.appendChild(travelType);
            });

            // Show modal
            document.getElementById("quickViewModal").classList.remove("hidden");
        }
    });

    // Close modal
    document.getElementById("closeModalBtn").addEventListener("click", () => {
        document.getElementById("quickViewModal").classList.add("hidden");
    });

    // Color selection change
    document.getElementById("colorOptions").addEventListener("click", (e) => {
        if (e.target.classList.contains("color-option")) {
            const selectedColor = e.target.getAttribute("data-color");
            const colorImageUrl = e.target.src;

            // Update main product image with selected color
            document.getElementById("modalProductImage").src = colorImageUrl;
        }
    });

    // Add event listeners for buttons
    const addToCartBtn = document.getElementById("addToCartBtn");
    const buyNowBtn = document.getElementById("buyNowBtn");
    const wishlistBtn = document.getElementById("wishlistBtn");

    // Function to show notification
    function showNotification(message) {
        const notification = document.getElementById("notification");
        const notificationMessage = document.getElementById("notificationMessage");

        notificationMessage.textContent = message; // Set the message
        notification.classList.remove("hidden"); // Show the notification

        // Hide the notification after 3 seconds
        setTimeout(function () {
            notification.classList.add("hidden");
        }, 3000);
    }

    // Event listener for "Add to Cart" button
    addToCartBtn.addEventListener('click', function () {
        const selectedProduct = getSelectedProduct();
        cart.push(selectedProduct);  // Add the product to the cart
        showNotification(`${selectedProduct.name} has been added to your cart!`);
    });

    // Event listener for "Buy Now" button
    buyNowBtn.addEventListener('click', function () {
        const selectedProduct = getSelectedProduct();
        window.location.href = "Cart.php";  // Redirect to checkout page
    });

    // Event listener for "Add to Wishlist" button
    wishlistBtn.addEventListener('click', function () {
        const selectedProduct = getSelectedProduct();
        showNotification(`${selectedProduct.name} has been added to your wishlist!`);
    });
});

// Function to get the selected product
function getSelectedProduct() {
    const productIndex = document.querySelector(".product-image").getAttribute("data-index");
    return products[productIndex];  // Retrieve the product object based on index
}
</script> <!-- Footer Section -->
</div>
 <footer class=" z-[10] bg-gradient-to-r from-green-300 via-green-550 to-green-800 text-white text-center py-6">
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