<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-Up - Travel Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
    </style>
    <script>
        // Function to toggle password visibility
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>
</head>
<body class=" bg-cover bg-center max-h-screen " style="background-image: url('https://img.freepik.com/premium-photo/green-watercolor-background-with-green-background_900101-23923.jpg');">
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
      
    <!-- Background Blur Overlay -->
    <div class="fixed inset-0 w-screen h-screen bg-black bg-opacity-40 backdrop-blur-md z-[-1]"></div>
    <div class="relative w-screen min-h-screen bg-cover bg-center flex flex-col justify-start items-center">
    <div class="relative bg-gradient-to-b from-gray-100/80 to-gray-300/90 rounded-lg shadow-lg max-w-md w-full p-8 mt-12">
       
      
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Sign Up</h2>
        <form method="post" action="/submit-signup" class="space-y-6 ">

         <!-- Role -->
         <div>
                <label for="role" class="block text-gray-700 font-medium">Role:</label>
                <select id="role" name="role" 
                    class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring focus:ring-green-300 focus:outline-none" 
                    required>
                    <option value="Traveler">Traveler</option>
                    <option value="Service Provider">Guider</option>
                    <option value="Organizer">Supplier</option>
                </select>
            </div>
            
            <!-- Full Name -->
            <div>
                <label for="fullName" class="block text-gray-700 font-medium">Full Name:</label>
                <input type="text" id="fullName" name="fullName" 
                    class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring focus:ring-green-300 focus:outline-none" 
                    required>
            </div>
            
            <!-- Email Address -->
            <div>
                <label for="email" class="block text-gray-700 font-medium">Email Address:</label>
                <input type="email" id="email" name="email" 
                    class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring focus:ring-green-300 focus:outline-none" 
                    required>
            </div>
            
            <!-- Password -->
            <div>
                <label for="password" class="block text-gray-700 font-medium">Password:</label>
                <div class="relative">
                    <input type="password" id="password" name="password" 
                        class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring focus:ring-green-300 focus:outline-none" 
                        required>
                    <button type="button" onclick="togglePassword('password')" 
                        class="absolute inset-y-0 right-2 flex items-center text-gray-500">
                        Show
                    </button>
                </div>
            </div>
            
            <!-- Confirm Password -->
            <div>
                <label for="confirmPassword" class="block text-gray-700 font-medium">Confirm Password:</label>
                <div class="relative">
                    <input type="password" id="confirmPassword" name="confirmPassword" 
                        class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring focus:green-300 focus:outline-none" 
                        required>
                    <button type="button" onclick="togglePassword('confirmPassword')" 
                        class="absolute inset-y-0 right-2 flex items-center text-gray-500">
                        Show
                    </button>
                </div>
            </div>
            
            <!-- Phone Number -->
            <div>
                <label for="phone" class="block text-gray-700 font-medium">Phone Number (optional):</label>
                <input type="tel" id="phone" name="phone" 
                    class="w-full px-4 py-2 mt-1 border border-gray-300 rounded-md focus:ring focus:ring-green-300 focus:outline-none">
            </div>
            
            <!-- Terms and Conditions -->
            <div class="flex items-center">
                <input type="checkbox" id="terms" name="terms" 
                    class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring focus:ring-green-300" required>
                <label for="terms" class="ml-2 text-gray-900">I agree to the <a href="#" class="text-green-500 hover:underline">Terms of Service</a> and <a href="#" class="text-green-500 hover:underline">Privacy Policy</a>.</label>
            </div>
            
            <!-- Sign-Up Button -->
            <div>
            <button type="submit" 
                class="w-full bg-gradient-to-r from-green-400 to-green-600 text-white font-medium py-2 rounded-md hover:bg-gradient-to-r hover:from-green-500 hover:to-green-700 transition">
                Sign Up
            </button>

            </div>
        </form>
    </div>
    </div>
</section>
<script>
    function validateForm(event) {
        event.preventDefault(); // Prevent form submission

        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value.trim();
        const confirmPassword = document.getElementById("confirmPassword").value.trim();
        const phone = document.getElementById("phone")?.value?.trim(); // Optional field
        let isValid = true;
        let errorMessage = "";

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            errorMessage += "Please enter a valid email address.\n";
            isValid = false;
        }

        // Password validation
        if (password.length < 8) {
            errorMessage += "Password must be at least 8 characters long.\n";
            isValid = false;
        }

        // Confirm password validation
        if (password !== confirmPassword) {
            errorMessage += "Passwords do not match.\n";
            isValid = false;
        }

        // Phone number validation (optional)
        const phoneRegex = /^\d{10}$/; // Assuming a 10-digit format
        if (phone && !phoneRegex.test(phone)) {
            errorMessage += "Please enter a valid 10-digit phone number.\n";
            isValid = false;
        }

        if (!isValid) {
            alert(errorMessage);
        } else {
            // If all validations pass, submit the form
            document.querySelector("form").submit();
        }
    }
</script>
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
  </html>.