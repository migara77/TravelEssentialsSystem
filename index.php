<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Explore Sri Lanka</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

  <style>
    /* Parallax scrolling effect */
    .parallax {
      background-attachment: fixed;
      background-position: center;
      background-repeat: no-repeat;
      background-size: cover;
    }

    /* Card Hover Effects */
    .card {
      transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }
    .card:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    /* Animated Text for Hero Section */
    @keyframes textAnimation {
      0% { opacity: 0; transform: translateY(20px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    .animate-text {
      animation: textAnimation 1.5s ease-out forwards;
    }

    /* Video background styling */
    .video-background {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
      opacity:40;
    }

    /* Section emphasis */
    .section-emphasis {
      background: rgba(0, 0, 0, 0.6); /* Semi-transparent overlay */
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
    }
  </style>
</head>
<body class="bg-gray-100">
  <!-- Background Video -->
  <video class="video-background" autoplay loop muted playsinline >
    <source src="\TravelEssentialsSystem\Images\Seamless Sri Lanka.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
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


  <!-- Hero Section with Parallax Effect -->
  <section id="home" class="relative h-[700px] parallax">
    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    <div class="absolute inset-0 flex items-center text-white px-4">
      <!-- Hero Text on Left Side -->
      <div class="w-full md:w-1/2 space-y-6 px-6">
        <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-4 animate-bounce text-shadow-lg">
          Discover the Beauty of Sri Lanka
        </h1>
        <p class="text-lg md:text-xl mb-6 animate-pulse text-shadow-lg">
          Immerse yourself in the culture, nature, and heritage of the Pearl of the Indian Ocean.
        </p>
      </div>
      
      <!-- Highlighted Cards Section -->
<div class="container mx-auto py-12">
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mt-12 px-4">
    <!-- Card 1 -->
    <div class="card bg-white rounded-lg shadow-lg">
      <img src="\TravelEssentialsSystem\Images\Ninear.jpeg" alt="Destination 1" class="w-full h-[280px] object-cover rounded-t-lg">
      <div class="p-4">
        <h3 class="text-2xl font-semibold text-gray-800">Ella</h3>
        <p class="text-gray-500 mt-2">Experience breathtaking views, lush greenery, and scenic hikes in Ella.</p>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="card bg-white rounded-lg shadow-lg">
      <img src="\TravelEssentialsSystem\Images\sigiriya.jpg" alt="Destination 2" class="w-full h-[280px] object-cover rounded-t-lg">
      <div class="p-4">
        <h3 class="text-2xl font-semibold text-gray-800">Sigiriya</h3>
        <p class="text-gray-500 mt-2">Climb the iconic Lion Rock and marvel at ancient frescoes and stunning landscapes.</p>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="card bg-white rounded-lg shadow-lg">
      <img src="\TravelEssentialsSystem\Images\Galle.jpeg" alt="Destination 3" class="w-full h-[280px] object-cover rounded-t-lg">
      <div class="p-4">
        <h3 class="text-2xl font-semibold text-gray-800">Galle</h3>
        <p class="text-gray-500 mt-2">Explore the historical charm of the Galle Fort and its scenic coastal surroundings.</p>
      </div>
    </div>

    <!-- Card 4 -->
    <div class="card bg-white rounded-lg shadow-lg">
      <img src="\TravelEssentialsSystem\Images\Kandy.jpeg" alt="Destination 4" class="w-full h-[280px] object-cover rounded-t-lg">
      <div class="p-4">
        <h3 class="text-2xl font-semibold text-gray-800">Kandy</h3>
        <p class="text-gray-500 mt-2">Visit the Temple of the Tooth and explore the cultural capital of Sri Lanka.</p>
      </div>
    </div>
  </div>
</div>

<!-- Explore Button -->
<div class="absolute bottom-7 right-16">
  <button
    class="bg-gradient-to-r from-blue-300 via-green-500 to-green-800 text-white hover:bg-blue-700 font-bold py-5 px-10 rounded-full shadow-lg z-10"
    onclick="window.location.href='packages.php';"
  >
    Explore
  </button>
</div>
</section>
  <section class="py-20 relative overflow-hidden">
  <div class="container mx-auto px-4 relative">
    <!-- Travel Gear Offers Section -->
    <div class="text-center mb-20 relative z-5 section-emphasis">
      <h2 class="text-5xl font-extrabold text-white mb-10 transform scale-110 hover:scale-120 transition duration-500">
        Exclusive Offers on Travel Gear
      </h2>
      <p class="text-lg text-gray-200 mb-12 max-w-xl mx-auto">
        Browse unbeatable discounts on top-rated travel gear to make your trip unforgettable.
      </p>

      <div id="offer-carousel" class="slick-carousel grid grid-cols-1 md:grid-cols-3 gap-10">
  <!-- Offer 1 -->
  <div class="relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-500">
    <img src="https://m.media-amazon.com/images/I/71ZcPy+D4tL._AC_SX679_.jpg" 
         alt="Backpacks" 
         class="w-full h-64 object-cover transition-transform duration-500 hover:scale-110">
    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-90"></div>
    <div class="absolute bottom-0 p-6 text-black">
      <h3 class="text-2xl font-semibold mb-2 bg-white bg-opacity-80 px-2 rounded">50% Off on Backpacks</h3>
      <p class="text-sm mb-4 bg-white bg-opacity-80 px-2 rounded">Get the best deals on durable and spacious backpacks for your adventure.</p>
      <a href="Shop.php" class="inline-block">
        <button class="bg-blue-600 py-2 px-4 rounded-full text-white hover:bg-blue-800 transition-all duration-300">
          Shop Now
        </button>
      </a>
    </div>
  </div>

  <!-- Offer 2 -->
  <div class="relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-500">
    <img src="https://s21271.pcdn.co/wp-content/uploads/2015/05/3019847-p-4x.jpg" 
         alt="Travel Shoes" 
         class="w-full h-64 object-cover transition-transform duration-500 hover:scale-110">
    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-90"></div>
    <div class="absolute bottom-0 p-6 text-black">
      <h3 class="text-2xl font-semibold mb-2 bg-white bg-opacity-80 px-2 rounded">30% Off on Travel Shoes</h3>
      <p class="text-sm mb-4 bg-white bg-opacity-80 px-2 rounded">Explore high-performance travel shoes with great discounts.</p>
      <<a href="Shop.php" class="inline-block">
        <button class="bg-red-600 py-2 px-4 rounded-full text-white hover:bg-red-800 transition-all duration-300">
          Grab the Deal
        </button>
      </a>
    </div>
  </div>

  <!-- Offer 3 -->
  <div class="relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-500">
    <img src="https://th.bing.com/th/id/OIP.XioPKUL4-ushHAmxylOz_AHaHa?rs=1&pid=ImgDetMain" 
         alt="Luggage Sets" 
         class="w-full h-64 object-cover transition-transform duration-500 hover:scale-110">
    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-90"></div>
    <div class="absolute bottom-0 p-6 text-black">
      <h3 class="text-2xl font-semibold mb-2 bg-white bg-opacity-80 px-2 rounded">Up to 40% Off on Luggage Sets</h3>
      <p class="text-sm mb-4 bg-white bg-opacity-80 px-2 rounded">Travel in style with premium luggage sets, now on sale.</p>
      <a href="Shop.php" class="inline-block">
        <button class="bg-blue-600 py-2 px-4 rounded-full text-white hover:bg-blue-800 transition-all duration-300">
          Shop Now
        </button>
      </a>
    </div>
  </div>
</div>
  </section>

<!-- Section: Travel Planning & Sharing Experience with Circle Shapes -->
<section class="py-20 relative overflow-hidden">
  <div class="container mx-auto px-4 relative">
   <!-- Trip Planning Section -->
<div class="text-center mb-20 relative z-10 section-emphasis">
  <h2 class="text-5xl font-extrabold text-white mb-10 transform scale-110 hover:scale-120 transition duration-500">Start Planning Your Dream Trip</h2>
  <p class="text-lg text-gray-200 mb-12 max-w-xl mx-auto">Get personalized recommendations, top destinations, and helpful itineraries for a perfect adventure.</p>

  <!-- Carousel Container -->
  <div class="relative overflow-hidden">
    <div class="carousel-wrapper flex transition-transform duration-500 ease-in-out">
      <!-- Step 1 -->
      <div class="w-full flex-shrink-0">
        <div class="bg-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 hover:rotate-3 transition-all duration-500 hover:shadow-xl relative overflow-hidden">
          <div class="absolute inset-0 bg-cover bg-center opacity-30 transform scale-110 transition duration-500 ease-in-out bg-[url('https://st.depositphotos.com/1003723/2105/i/450/depositphotos_21056243-stock-photo-milestone.jpg')]"></div>
          <h3 class="text-2xl font-semibold text-green-800 mb-4 z-10 relative">Choose Your Destination</h3>
          <p class="text-gray-600 mb-6 z-10 relative">Explore the world's most stunning destinations for your next getaway.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="w-full flex-shrink-0">
        <div class="bg-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 hover:rotate-3 transition-all duration-500 hover:shadow-xl relative overflow-hidden">
          <div class="absolute inset-0 bg-cover bg-center opacity-30 transform scale-110 transition duration-500 ease-in-out bg-[url('https://th.bing.com/th/id/R.cf3582547c70eb850575fccc7d5a720e?rik=8NWLe8K3Xvq6rw&pid=ImgRaw&r=0')]"></div>
          <h3 class="text-2xl font-semibold text-green-800 mb-4 z-10 relative">Plan Activities</h3>
          <p class="text-gray-600 mb-6 z-10 relative">Exciting activities and experiences tailored to your interests await you.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="w-full flex-shrink-0">
        <div class="bg-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 hover:rotate-3 transition-all duration-500 hover:shadow-xl relative overflow-hidden">
          <div class="absolute inset-0 bg-cover bg-center opacity-30 transform scale-110 transition duration-500 ease-in-out bg-[url('https://th.bing.com/th/id/OIP.4guxugOxAZCoVh8qAaf9xwHaDt?rs=1&pid=ImgDetMain')]"></div>
          <h3 class="text-2xl font-semibold text-green-800 mb-4 z-10 relative">Book Accommodation</h3>
          <p class="text-gray-600 mb-6 z-10 relative">From luxury stays to cozy getaways, find the best accommodation options.</p>
        </div>
      </div>
    </div>

    <!-- "Plan Your Trip Now" Button -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2">
    <a href="TripPlan.php" class="inline-block">
      <button class="bg-gradient-to-r from-green-500 to-teal-600 text-white py-3 px-6 rounded-full transform hover:bg-gradient-to-l hover:scale-105 transition-all duration-300">
        Plan Your Trip Now
      </button>
    </a>
    </div>
  </div>

  <!-- Customer Comments -->
  <div class="mt-20">
    <h3 class="text-3xl font-semibold text-white mb-6">What Our Customers Are Saying</h3>
    <div class="flex justify-center space-x-6">
      <div class="bg-gray-800 text-white p-6 rounded-xl shadow-lg w-1/3">
        <p>"Amazing experience! The entire trip was well-planned, and we had the best time of our lives!"</p>
        <p class="mt-4 text-sm text-gray-400">- Anjali.</p>
      </div>
      <div class="bg-gray-800 text-white p-6 rounded-xl shadow-lg w-1/3">
        <p>"Everything was perfect, from the destination selection to the activities! Highly recommend."</p>
        <p class="mt-4 text-sm text-gray-400">-  Nishmi.</p>
      </div>
      <div class="bg-gray-800 text-white p-6 rounded-xl shadow-lg w-1/3">
        <p>"We felt like VIPs! The accommodations were amazing, and the activities were so fun."</p>
        <p class="mt-4 text-sm text-gray-400">- Senali P.</p>
      </div>
    </div>
  </div>

</div>

<!-- Add some simple JavaScript to transition between slides -->
<script>
  let currentSlide = 0;
  const slides = document.querySelectorAll('.carousel-wrapper > div');
  const totalSlides = slides.length;

  setInterval(() => {
    currentSlide = (currentSlide + 1) % totalSlides;
    document.querySelector('.carousel-wrapper').style.transform = `translateX(-${100 * currentSlide}%)`;
  }, 5000); // Change slide every 5 seconds
</script>

</div>


<!-- Share Experience Section -->
<div class="text-center mb-20 relative z-10 section-emphasis">
  <h2 class="text-5xl font-extrabold text-white mb-10 transform scale-110 hover:scale-120 transition duration-500">Share Your Travel Experience</h2>
  <p class="text-lg text-gray-200 mb-12 max-w-xl mx-auto">Inspire fellow travelers with your stories, tips, and memories from your adventures!</p>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
    <!-- Share 1 -->
    <div class="bg-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 hover:rotate-3 transition-all duration-500 hover:shadow-xl relative overflow-hidden">
      <div class="absolute inset-0 bg-cover bg-center opacity-40 transform scale-110 transition duration-500 ease-in-out bg-[url('https://th.bing.com/th/id/OIP.wa7DIO48Ncxc1L058Zhg3QHaEK?rs=1&pid=ImgDetMain')]"></div>
      <h3 class="text-2xl font-semibold mb-4 z-10 relative">Share a Story</h3>
      <p class="text-gray-600 mb-4 z-10 relative">Write about your journey and share your unforgettable experiences with others.</p>
      </div>

    <!-- Share 2 -->
    <div class="bg-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 hover:rotate-3 transition-all duration-500 hover:shadow-xl relative overflow-hidden">
      <div class="absolute inset-0 bg-cover bg-center opacity-40 transform scale-110 transition duration-500 ease-in-out bg-[url('https://www.filemail.com/images/marketing/upload-your-files.svg')]"></div>
      <h3 class="text-2xl font-semibold mb-4 z-10 relative">Upload Photos</h3>
      <p class="text-gray-600 mb-4 z-10 relative">Share your stunning travel photos and give others a glimpse into your adventures.</p>
      </div>

    <!-- Share 3 -->
    <div class="bg-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 hover:rotate-3 transition-all duration-500 hover:shadow-xl relative overflow-hidden">
      <div class="absolute inset-0 bg-cover bg-center opacity-40 transform scale-110 transition duration-500 ease-in-out bg-[url('https://th.bing.com/th/id/OIP.I3sHma4HJaAujXi61S2kRwHaFY?w=1000&h=726&rs=1&pid=ImgDetMain')]"></div>
      <h3 class="text-2xl font-semibold mb-4 z-10 relative">Provide Tips</h3>
      <p class="text-gray-600 mb-4 z-10 relative">Share your top tips and secrets for a smooth, enjoyable trip.</p>
    </div>
  </div>

  <!-- Join Our Community Button -->
  <div class="mt-12">
  <a href="Community.php" class="inline-block">
    <button class="bg-gradient-to-r from-green-500 to-teal-600 text-white py-3 px-6 rounded-full z-10 relative transform hover:bg-gradient-to-l hover:scale-105 transition-all duration-300">
      Join Our Community
    </button>
    </a>
  </div>
  <div class="text-center mb-12">
      <h3 class="text-4xl font-bold text-gray-800">What Our Community Says</h3>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Testimonial 1 -->
      <div class="bg-gray-100 p-8 rounded-2xl shadow-lg hover:scale-105 transition-all duration-300">
        <p class="text-lg text-gray-600 mb-4">"The trip of a lifetime! I can't wait to share my story with others."</p>
        <p class="text-sm text-gray-500 italic">- Pooja, 2024</p>
      </div>

      <!-- Testimonial 2 -->
      <div class="bg-gray-100 p-8 rounded-2xl shadow-lg hover:scale-105 transition-all duration-300">
        <p class="text-lg text-gray-600 mb-4">"These photos captured the essence of my travels! Can't wait to inspire others."</p>
        <p class="text-sm text-gray-500 italic">- Sudeshi, 2023</p>
      </div>

      <!-- Testimonial 3 -->
      <div class="bg-gray-100 p-8 rounded-2xl shadow-lg hover:scale-105 transition-all duration-300">
        <p class="text-lg text-gray-600 mb-4">"This tip saved me so much time! Grateful to the community for sharing this knowledge."</p>
        <p class="text-sm text-gray-500 italic">-Deesh, 2024</p>
      </div>
    </div>
  </div>
</div>
   
</section>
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
