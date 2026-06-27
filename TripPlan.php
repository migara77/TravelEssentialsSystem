<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sri Lanka Trip Planner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
    <style>
        .form-section {
            border: 2px solid #10b981;
            padding: 20px;
            border-radius: 8px;
        }
        .input-field {
            transition: border 0.3s ease;
        }
        .input-field:focus {
            border-color: #10b981;
            outline: none;
        }
        .select-field:focus {
            border-color: #10b981;
            outline: none;
        }
        .form-container {
            max-width: 800px;
            margin: auto;
        }
        .form-container h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: 600;
            color: #2d3748;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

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
<!-- Main Content -->
<div class="flex-grow ">
  <div class="form-container w-full bg-green-200 rounded-lg shadow-2xl p-8">
    <h1>Sri Lanka Trip Planner</h1>
    
    <form id="tripPlannerForm" class="space-y-8">
        
        <!-- Personal Information Section -->
        <div class="form-section bg-blue-50 top-20">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">1. Personal Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 mb-2">Full Name *</label>
                    <input type="text" name="fullName" required class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email" required class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Phone Number *</label>
                    <input type="tel" name="phone" required class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Country of Residence *</label>
                    <input type="text" name="country" required class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
            </div>
        </div>

        <!-- Trip Details Section -->
        <div class="form-section bg-green-50">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">2. Trip Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 mb-2">Arrival Date *</label>
                    <input type="date" name="arrivalDate" required class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Departure Date *</label>
                    <input type="date" name="departureDate" required class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Number of Travelers *</label>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Adults</label>
                            <input type="number" name="adults" min="1" required class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Children</label>
                            <input type="number" name="children" min="0" class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Travel Style *</label>
                    <select name="travelStyle" required class="select-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <option value="">Select Travel Style</option>
                        <option value="luxury">Luxury</option>
                        <option value="comfort">Comfort</option>
                        <option value="budget">Budget</option>
                        <option value="backpacking">Backpacking</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Travel Preferences Section -->
        <div class="form-section bg-yellow-50">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">3. Travel Preferences</h2>
            <div class="space-y-6">
                <div>
                    <label class="block text-gray-700 mb-2">Preferred Destinations *</label>
                    <input type="text" name="destinations" required class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Enter preferred destinations (e.g., Colombo, Galle, Sigiriya)">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Preferred Activities *</label>
                    <input type="text" name="activities" required class="input-field w-full px-4 py-3 border-2 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Enter preferred activities (e.g., sightseeing, hiking)">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center">
            <button type="submit" class="px-8 py-3 bg-green-500 text-white rounded-lg shadow-lg hover:bg-green-600">Submit</button>
        </div>
    </form>
  </div>
</div>
 <!-- Footer Section -->
 <footer class="bg-gradient-to-r from-green-300 via-green-550 to-green-800 text-white text-center py-6">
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
