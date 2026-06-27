<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore Sri Lanka</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        .help-section {
            background-color: #f9fafb;
            padding: 2rem;
            border-radius: 8px;
            border: 2px solid #38a169;
            margin-bottom: 2rem;
        }

        .help-section:hover {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .section-header {
            font-size: 1.5rem;
            font-weight: 700;
            color: #38a169; /* Green header color */
        }

        .question {
            font-weight: 600;
            color: #2f855a; /* Green color for questions */
        }

        .answer {
            font-size: 1rem;
            color: #4a5568; /* Dark text for answers */
            margin-left: 1rem;
        }

        .chatbox-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: white;
            border-radius: 12px;
            width: 300px;
            border: 2px solid #38a169;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .chatbox-header {
            background-color: #38a169;
            color: white;
            padding: 12px;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            font-weight: bold;
        }

        .chatbox-body {
            padding: 10px;
            max-height: 200px;
            overflow-y: auto;
            font-size: 14px;
            color: #333;
        }

        .chatbox-input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 12px;
            width: calc(100% - 24px);
            margin: 8px;
        }

        .chatbox-footer {
            display: flex;
            justify-content: center;
            padding: 10px;
        }

        .chatbox-send {
            background-color: #38a169;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .chatbox-send:hover {
            background-color: #2f855a;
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
    <!-- Main Container -->
    <div class="container w-full max-w-4xl bg-white rounded-lg shadow-xl p-8 top-26">

        <!-- Title -->
        <h1 class="text-3xl font-bold text-center text-green-600 mb-8">Help Center</h1>

        <!-- FAQ Section -->
        <div class="help-section">
            <h2 class="section-header">Frequently Asked Questions (FAQ)</h2>
            <div class="mt-4 space-y-4">
                <!-- Question 1 -->
                <div>
                    <p class="question">Q: How do I plan my trip to Sri Lanka?</p>
                    <p class="answer">A: Use our trip planner to customize your travel experience based on your interests. You can select destinations, activities, and guides from a variety of options.</p>
                </div>

                <!-- Question 2 -->
                <div>
                    <p class="question">Q: Can I request a local guide?</p>
                    <p class="answer">A: Yes! While filling out the trip planner form, you can select if you'd like a local guide to assist you during your travels.</p>
                </div>

                <!-- Question 3 -->
                <div>
                    <p class="question">Q: What should I do if I encounter booking issues?</p>
                    <p class="answer">A: Check your internet connection and verify the information in the booking form. If the issue persists, please contact support.</p>
                </div>

                <!-- Question 4 -->
                <div>
                    <p class="question">Q: Can I cancel or change my booking?</p>
                    <p class="answer">A: Yes, you can cancel or change your booking up to 48 hours before your scheduled trip. For cancellations after this period, a cancellation fee may apply.</p>
                </div>

                <!-- Question 5 -->
                <div>
                    <p class="question">Q: How can I find the best deals for my trip?</p>
                    <p class="answer">A: You can find the best deals by signing up for our newsletter, which will send you updates on exclusive discounts, offers, and seasonal promotions.</p>
                </div>

                <!-- Question 6 -->
                <div>
                    <p class="question">Q: Is it safe to travel to Sri Lanka?</p>
                    <p class="answer">A: Yes, Sri Lanka is a popular travel destination known for its beautiful landscapes and friendly locals. However, we recommend checking local safety guidelines and travel advisories before your trip.</p>
                </div>

                <!-- Question 7 -->
                <div>
                    <p class="question">Q: Do I need a visa to travel to Sri Lanka?</p>
                    <p class="answer">A: Most travelers will need an eTA (electronic Travel Authorization) to enter Sri Lanka. You can apply online through the official Sri Lankan immigration website.</p>
                </div>

                <!-- Question 8 -->
                <div>
                    <p class="question">Q: How do I get from the airport to my hotel?</p>
                    <p class="answer">A: We offer airport pickup services, or you can take a taxi, bus, or rent a car. Our trip planner can help arrange the most convenient transport options for you.</p>
                </div>

                <!-- Question 9 -->
                <div>
                    <p class="question">Q: What should I pack for my trip to Sri Lanka?</p>
                    <p class="answer">A: Pack lightweight clothes for warm weather, but also bring a jacket for cooler evenings. Don't forget sunscreen, insect repellent, and any medications you may need. A detailed packing guide is available in our travel tips section.</p>
                </div>

                <!-- Question 10 -->
                <div>
                    <p class="question">Q: How can I contact customer support?</p>
                    <p class="answer">A: You can reach our customer support team via the contact form on this page or by calling our support hotline. We are available 24/7 to assist you.</p>
                </div>
            </div>
        </div>

        <!-- Links to Guides or Articles -->
        <div class="help-section">
            <h2 class="section-header">Quick Links to Guides</h2>
            <ul class="mt-4 space-y-3">
                <li><a href="/trip-planner-guide" class="text-green-600 hover:underline">Trip Planner Guide</a></li>
                <li><a href="/payment-issues-guide" class="text-green-600 hover:underline">Payment Issues - How to Fix</a></li>
                <li><a href="/itinerary-creation" class="text-green-600 hover:underline">How to Create Your Itinerary</a></li>
                <li><a href="/travelling-tips" class="text-green-600 hover:underline">Top Tips for Travelling in Sri Lanka</a></li>
            </ul>
        </div>

        <!-- Submit a Help Request -->
        <div class="help-section">
            <h2 class="section-header">Still Need Help?</h2>
            <p class="mt-4">If you need personalized help, feel free to submit your request below. Our support team will get back to you shortly.</p>
            
            <form action="/submit-help-request" method="POST" class="mt-6 space-y-6">
                <div>
                    <label for="name" class="block text-lg font-semibold text-gray-700">Your Name</label>
                    <input type="text" id="name" name="name" required class="w-full px-4 py-2 border-2 border-green-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label for="email" class="block text-lg font-semibold text-gray-700">Your Email</label>
                    <input type="email" id="email" name="email" required class="w-full px-4 py-2 border-2 border-green-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label for="message" class="block text-lg font-semibold text-gray-700">Your Message</label>
                    <textarea id="message" name="message" rows="4" required class="w-full px-4 py-2 border-2 border-green-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                </div>
                <div>
                    <button type="submit" class="w-full py-2 px-4 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">Send Message</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Chatbox -->
    <div class="chatbox-container">
        <div class="chatbox-header">How can we assist you?</div>
        <div class="chatbox-body" id="chat-box-body">
            <p><strong>Support Bot:</strong> Hello! How can I help you today?</p>
        </div>
        <div class="chatbox-footer">
            <input type="text" class="chatbox-input" id="user-message" placeholder="Type your message...">
            <button class="chatbox-send" onclick="sendMessage()">Send</button>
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
        function sendMessage() {
            const userMessage = document.getElementById('user-message').value;
            if (userMessage.trim() !== "") {
                const chatBoxBody = document.getElementById('chat-box-body');
                chatBoxBody.innerHTML += `<p><strong>You:</strong> ${userMessage}</p>`;
                chatBoxBody.innerHTML += `<p><strong>Support Bot:</strong> Let me assist you with that!</p>`;
                document.getElementById('user-message').value = '';
                chatBoxBody.scrollTop = chatBoxBody.scrollHeight;
            }
        }
    </script>

</body>
</html>
