<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .profile-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            background-color: #38a169;
            color: white;
            border-radius: 8px 8px 0 0;
            padding: 20px;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
        }

        .input-field {
            border-radius: 8px;
            padding: 12px;
            margin-top: 10px;
            border: 2px solid #38a169;
        }

        .input-label {
            font-size: 1rem;
            font-weight: 600;
            color: #38a169;
        }

        .btn-save {
            background-color: #38a169;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .error {
            color: red;
            font-size: 0.875rem;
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
    <div class="container mx-auto p-6">

        <!-- Profile Card -->
        <div class="profile-card max-w-2xl mx-auto">
            <div class="profile-header text-center">
                <img src="Images/my-image.png" alt="Profile Picture" class="profile-pic mx-auto">
                <h2 class="text-2xl mt-4">Migara Miniruwan</h2>
                <p class="text-lg">Traveler & Adventurer</p>
            </div>

            <!-- Profile Information Form -->
            <div class="mt-6">
                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="input-label">Full Name</label>
                    <input type="text" id="name" class="input-field w-full" placeholder="Migara Miniruwan" value="Migara Miniruwan">
                    <div id="name-error" class="error hidden">Full name is required.</div>
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="input-label">Email Address</label>
                    <input type="email" id="email" class="input-field w-full" placeholder="migara@gmail.com" value="migara@gmail.com">
                    <div id="email-error" class="error hidden">Valid email is required.</div>
                </div>

                <!-- Phone Number -->
                <div class="mb-4">
                    <label for="phone" class="input-label">Phone Number</label>
                    <input type="text" id="phone" class="input-field w-full" placeholder="077-3117549" value="077-3117549">
                    <div id="phone-error" class="error hidden">Phone number is required and should match the pattern (e.g., 077-XXXXXXX).</div>
                </div>

                <!-- Address -->
                <div class="mb-4">
                    <label for="address" class="input-label">Address</label>
                    <input type="text" id="address" class="input-field w-full" placeholder="123 Main St, Colombo" value="123 Main St, Colombo">
                    <div id="address-error" class="error hidden">Address is required.</div>
                </div>

                <!-- About Me -->
                <div class="mb-6">
                    <label for="about" class="input-label">About Me</label>
                    <textarea id="about" class="input-field w-full" rows="4" placeholder="Write something about yourself...">I love to travel and explore new destinations. Sri Lanka is one of my favorite places!</textarea>
                    <div id="about-error" class="error hidden">Please write something about yourself.</div>
                </div>

                <!-- Save Button -->
                <div class="text-center">
                    <button class="btn-save" onclick="validateForm(event)">Save Changes</button>
                </div>
            </div>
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
        function validateForm(event) {
            event.preventDefault(); // Prevent form submission

            // Clear previous error messages
            const errors = document.querySelectorAll('.error');
            errors.forEach(error => error.classList.add('hidden'));

            let valid = true;

            // Name Validation
            const name = document.getElementById('name').value;
            if (name === '') {
                document.getElementById('name-error').classList.remove('hidden');
                valid = false;
            }

            // Email Validation
            const email = document.getElementById('email').value;
            const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (!emailPattern.test(email)) {
                document.getElementById('email-error').classList.remove('hidden');
                valid = false;
            }

            // Phone Number Validation
            const phone = document.getElementById('phone').value;
            const phonePattern = /^(\d{3})-(\d{7})$/;
            if (!phonePattern.test(phone)) {
                document.getElementById('phone-error').classList.remove('hidden');
                valid = false;
            }

            // Address Validation
            const address = document.getElementById('address').value;
            if (address === '') {
                document.getElementById('address-error').classList.remove('hidden');
                valid = false;
            }

            // About Me Validation
            const about = document.getElementById('about').value;
            if (about === '') {
                document.getElementById('about-error').classList.remove('hidden');
                valid = false;
            }

            if (valid) {
                // Proceed with form submission or further processing
                alert("Profile information is valid!");
                // You can submit the form here if needed or save changes.
            }
        }
    </script>

</body>
</html>
