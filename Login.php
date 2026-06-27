<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<body class="min-h-screen flex flex-col bg-cover bg-center relative">
    <!-- Blurred background -->
    <div class="absolute inset-0 bg-cover bg-center z-[-10]" style="background-image: url('https://img.freepik.com/premium-photo/green-watercolor-background-with-green-background_900101-23923.jpg');"></div>
    <div class="absolute inset-0 backdrop-blur-md bg-black/30 z-[-10]"></div>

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

    <!-- Login Form -->
    <div class="flex-grow flex justify-center items-center">
        <div class="bg-gradient-to-b from-gray-100/80 to-gray-300/90  p-8 rounded-lg shadow-lg max-w-md w-full">
            <h2 class="text-2xl font-bold text-center mb-6">Login</h2>
            <form id="loginForm">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 font-medium">Username</label>
                    <input type="text" id="username" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Enter your username">
                    <p id="usernameError" class="text-red-500 text-sm mt-1"></p>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-gray-700 font-medium">Password</label>
                    <input type="password" id="password" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Enter your password">
                    <p id="passwordError" class="text-red-500 text-sm mt-1"></p>
                </div>
                <button type="button" class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-offset-2" onclick="handleLogin()">Login</button>
                <div class="mt-4 text-center">
                    <span class="text-green-500 hover:underline cursor-pointer text-sm" onclick="redirectToForgotPassword()">Forgot Password?</span>
                </div>
            </form>
            <p id="errorMessage" class="text-red-500 text-center mt-4"></p>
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
    <script>
        const users = [
            { username: 'admin1', password: 'Admin@123', role: 'admin' },
            { username: 'supplier1', password: 'Supplier@123', role: 'supplier' },
            { username: 'traveler1', password: 'Traveler@123', role: 'traveler' },
            { username: 'guider1', password: 'Guider@123', role: 'guider' }
        ];

        function validateFields(username, password) {
            const usernameError = document.getElementById('usernameError');
            const passwordError = document.getElementById('passwordError');
            let isValid = true;

            if (!username) {
                usernameError.textContent = 'Username is required!';
                isValid = false;
            } else if (username.length < 5 || !/^[a-zA-Z0-9]+$/.test(username)) {
                usernameError.textContent = 'Username must be at least 5 characters and alphanumeric.';
                isValid = false;
            } else {
                usernameError.textContent = '';
            }

            if (!password) {
                passwordError.textContent = 'Password is required!';
                isValid = false;
            } else if (
                password.length < 8 ||
                !/[A-Z]/.test(password) ||
                !/[a-z]/.test(password) ||
                !/[0-9]/.test(password) ||
                !/[!@#$%^&*(),.?":{}|<>]/.test(password)
            ) {
                passwordError.textContent = 
                    'Password must be at least 8 characters long, with uppercase, lowercase, number, and special character.';
                isValid = false;
            } else {
                passwordError.textContent = '';
            }

            return isValid;
        }

        function handleLogin() {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!validateFields(username, password)) return;

            const user = users.find(u => u.username === username && u.password === password);

              if (user) {
                  if (user.role === 'traveler') {
                      alert('Redirecting to Traveler Dashboard...');
                      window.location.href = `/TravelEssentialsSystem/index.php`;
                  } else {
                      alert(`Redirecting to ${user.role.charAt(0).toUpperCase() + user.role.slice(1)} Dashboard...`);
                      window.location.href = `/TravelEssentialsSystem/${user.role}.php`;
                  }
              } else {
                  document.getElementById('errorMessage').textContent = 'Invalid username or password!';
              }

        }

        function redirectToForgotPassword() {
            window.location.href = '/TravelEssentialsSystem//forgot_password.php';
        }
    </script>
</body>

</html>
