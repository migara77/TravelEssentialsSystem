<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guide Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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

  <main class="p-6 grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
    
    <!-- Left Content Area -->
    <div class="lg:col-span-2 xl:col-span-1">
      <!-- Tour Management Section -->
      <section class="bg-white rounded-lg shadow-lg p-6 mb-6 hover:shadow-2xl transition-shadow duration-300">
        <h2 class="text-2xl font-semibold mb-4">Tour Management</h2>
        <guide-tour-management></guide-tour-management>
      </section>

      <!-- Earnings Overview Section -->
      <section class="bg-white rounded-lg shadow-lg p-6 mb-6 hover:shadow-2xl transition-shadow duration-300">
        <h2 class="text-2xl font-semibold mb-4">Earnings Overview</h2>
        <guide-earnings></guide-earnings>
      </section>
    </div>

    <!-- Right Content Area -->
    <div class="xl:col-span-2">
      <!-- Feedback Section -->
      <section class="bg-white rounded-lg shadow-lg p-6 hover:shadow-2xl transition-shadow duration-300">
        <h2 class="text-2xl font-semibold mb-4">Recent Feedback</h2>
        <div class="space-y-6">
          <!-- Feedback Cards -->
          <div class="bg-green-100 p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
            <h3 class="font-bold text-lg mb-2">“Amazing Experience!”</h3>
            <p><strong>Hasangi </strong> - "The tour guide was knowledgeable and made the experience memorable! Highly recommend this tour."</p>
          </div>
          <div class="bg-yellow-100 p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
            <h3 class="font-bold text-lg mb-2">“Wonderful Trip!”</h3>
            <p><strong>Vishmi</strong> - "The trip was smooth and well-organized. The destinations were beautiful and the guide was friendly!"</p>
          </div>
          <div class="bg-blue-100 p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
            <h3 class="font-bold text-lg mb-2">“Highly Informative!”</h3>
            <p><strong>Minasha</strong> - "I loved learning about the culture and history during the tour. Will definitely book again."</p>
          </div>
        </div>
      </section>

      <!-- Visit Community Section (Slideshow) -->
      <section class="bg-white rounded-lg shadow-lg p-6 mt-6 hover:shadow-2xl transition-shadow duration-300">
        <h2 class="text-2xl font-semibold mb-4">Visit Our Community</h2>
        <div class="swiper-container">
              <img src="https://th.bing.com/th/id/OIP.20ftavELzMN8oSRy-l_9SwHaFg?rs=1&pid=ImgDetMain" alt="Community Image 1" class="w-full h-64 object-cover rounded-lg shadow-md">
              <div class="mt-4 text-center">
                <h3 class="text-xl font-bold">Join the Adventure</h3>
                <p class="text-gray-600">Share your experience and connect with fellow travelers!</p>
              </div>
              <div class="mt-12 grid place-items-center">
                <a href="Community.php" class="inline-block">
                  <button class="bg-gradient-to-r from-green-500 to-teal-600 text-white py-3 px-6 rounded-full z-10 relative transform hover:bg-gradient-to-l hover:scale-105 transition-all duration-300">
                    Join Our Community
                  </button>
                  </a>
                </div>
    </div>
  </main>
</section>
  <section class="bg-white rounded-lg shadow-lg p-6 hover:shadow-2xl transition-shadow duration-300">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Featured Destination Section -->
      <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-semibold mb-4">Featured Destination</h2>
        <div class="flex gap-6">
          <img src="https://th.bing.com/th/id/R.be63a91023fe700f29e615617c68a7c5?rik=Z2Awoc2z4C2O2g&pid=ImgRaw&r=0" alt="Featured Destination" class="w-48 h-48 object-cover rounded-lg shadow-md transition-transform transform hover:scale-105 duration-300">
          <div>
            <h3 class="text-xl font-bold mb-2">Explore the Beauty of Unawatuna</h3>
            <p>Bali is known for its scenic beaches, vibrant culture, and relaxing vibes. Here’s a guide to help you make the most of your trip!</p>
            <button class="mt-4 text-blue-600 hover:underline">Read More</button>
          </div>
        </div>
      </div>

      <!-- Travel Tips Section -->
      <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-semibold mb-4">Travel Tips</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="bg-blue-100 p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
            <h3 class="text-lg font-bold mb-2">Tip #1: Packing Efficiently</h3>
            <p>Pack light and use compression bags to maximize space. The less you carry, the easier your travels will be!</p>
          </div>
          <div class="bg-blue-100 p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
            <h3 class="text-lg font-bold mb-2">Tip #2: Stay Hydrated</h3>
            <p>Traveling can be exhausting, especially in warmer climates. Carry a water bottle and stay hydrated during your journeys.</p>
          </div>
          <div class="bg-blue-100 p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
            <h3 class="text-lg font-bold mb-2">Tip #3: Explore Local Experiences</h3>
            <p>Go beyond the touristy spots. Engage with locals and experience the true culture of your destination.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    // Guide Tour Management Component
    class GuideTourManagement extends HTMLElement {
      connectedCallback() {
        this.innerHTML = `
          <div>
            <h3 class="text-lg font-bold mb-4">Current Available Packages</h3>
            <div class="mb-4 flex gap-4">
              <input type="text" id="tourFilter" placeholder="Search Tour..." class="px-4 py-2 border rounded">
              <select id="priceFilter" class="px-4 py-2 border rounded">
                <option value="">Price Range</option>
                <option value="50">Under Rs.50000</option>
                <option value="100">Under Rs17000</option>
                <option value="200">Under Rs250000</option>
              </select>
            </div>
            <table id="tourTable" class="table-auto w-full border-collapse">
              <thead>
                <tr>
                  <th class="px-4 py-2 border">Tour</th>
                  <th class="px-4 py-2 border">Image</th>
                  <th class="px-4 py-2 border">Price</th>
                  <th class="px-4 py-2 border">Action</th>
                </tr>
              </thead>
              <tbody>
                <!-- Tour List Will Be Populated Here -->
              </tbody>
            </table>
          </div>
        `;
        
        const tourTable = this.querySelector("#tourTable tbody");
        const tourFilter = this.querySelector("#tourFilter");
        const priceFilter = this.querySelector("#priceFilter");
        
        const tours = [
          { name: "Waterfall Adventure", image: "https://th.bing.com/th/id/OIP.rb2eRgo6aWgey0up68ZovgHaJ4?rs=1&pid=ImgDetMain", price: 15000 },
          { name: "Ella City Tour", image: "https://th.bing.com/th/id/OIP.LGeGts1LNG2ELaDIjt6wggHaE7?rs=1&pid=ImgDetMain", price: 12000 },
          { name: "Culture Experience", image: "https://th.bing.com/th/id/OIP.7Z3oSKipPGvJg7jAYvMKZQHaE8?rs=1&pid=ImgDetMain", price: 90000 },
        ];
        
        function updateTable() {
          tourTable.innerHTML = '';
          const filteredTours = tours.filter(tour => {
            return (!tourFilter.value || tour.name.toLowerCase().includes(tourFilter.value.toLowerCase())) && 
                   (!priceFilter.value || tour.price <= parseInt(priceFilter.value));
          });
          
          filteredTours.forEach(tour => {
            const row = document.createElement("tr");
            row.innerHTML = `
              <td class="px-4 py-2 border">${tour.name}</td>
              <td class="px-4 py-2 border"><img src="${tour.image}" class="w-20 h-20 object-cover rounded-lg shadow-sm" /></td>
              <td class="px-4 py-2 border">Rs.${tour.price}</td>
              <td class="px-4 py-2 border">
               <button class="px-4 py-2 bg-green-500 text-white rounded" onclick="getOpportunity()">Get Opportunity</button>
              </td>
            `;
            tourTable.appendChild(row);
          });
        }
        
        tourFilter.addEventListener('input', updateTable);
        priceFilter.addEventListener('change', updateTable);
        
        updateTable();
      }
    }

    function getOpportunity() {
      alert("Opportunity has been retrieved!");
      console.log("Opportunity function triggered");
    }
    
    customElements.define('guide-tour-management', GuideTourManagement);

    // Guide Earnings Component
    class GuideEarnings extends HTMLElement {
      connectedCallback() {
        this.innerHTML = `
          <div>
            <h3 class="text-lg font-bold mb-4">Earnings Overview</h3>
            <p class="mb-4">Total Earnings: Rs.100000</p>
            <canvas id="earningsChart"></canvas>
          </div>
        `;
        const ctx = this.querySelector("#earningsChart").getContext("2d");
        const chart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: ["January", "February", "March", "April", "May"],
            datasets: [{
              label: 'Monthly Earnings',
              data: [50, 60, 70, 90, 80],
              backgroundColor: 'rgba(75, 192, 192, 0.2)',
              borderColor: 'rgba(75, 192, 192, 1)',
              borderWidth: 1
            }]
          },
          options: {
            scales: {
              y: {
                beginAtZero: true
              }
            }
          }
        });
      }
    }

    customElements.define('guide-earnings', GuideEarnings);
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
</html>
