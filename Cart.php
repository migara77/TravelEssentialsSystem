<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Cart</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

  </head>
<body class="bg-green-50">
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

  <!-- Cart Page Container -->
  <div class="container mx-auto p-6">

    <!-- Cart Section -->
    <div id="cart-section" class="text-center mb-6 border-2 border-green-600 p-4">


      <h1 class="text-3xl font-bold text-green-600">Welcome to Your PackPath Shopping Cart!</h1>
      <p class="text-green-500">Review and manage the items in your cart.</p>

      <div class="bg-white p-4 rounded-lg shadow-md mt-6">

        <!-- Cart Item 1 -->
        <div id="cart-item-1" class="cart-item flex justify-between items-center p-4 mb-4 border-b border-gray-300" data-price="15.00">
          <div class="flex items-center space-x-4">
            <img src="https://th.bing.com/th/id/OIP.CpuTMtrsi_lOkW2kF_WlzAHaHa?rs=1&pid=ImgDetMain" alt="Product Image" class="w-16 h-16 object-cover rounded-md">
            <div>
              <h3 class="text-lg font-semibold text-green-600">Travel Rug</h3>
            </div>
          </div>
          <div class="flex items-center space-x-2">
            <button onclick="updateCart('cart-item-1', 'decrease')" class="bg-green-500 text-white p-2 rounded-full">-</button>
            <span class="quantity text-lg font-semibold">1</span>
            <button onclick="updateCart('cart-item-1', 'increase')" class="bg-green-500 text-white p-2 rounded-full">+</button>
          </div>
          <div>
            <span class="text-lg font-semibold text-green-600 total-price">15.00</span>
          </div>
          <button onclick="removeItem('cart-item-1')" class="bg-red-500 text-white p-2 rounded-full">Remove</button>
        </div>

        <!-- Cart Item 2 -->
        <div id="cart-item-2" class="cart-item flex justify-between items-center p-4 mb-4 border-b border-gray-300" data-price="25.00">
          <div class="flex items-center space-x-4">
            <img src="https://th.bing.com/th/id/OIP.ZRooWm6oLBNS0A6OalN5BgHaHa?rs=1&pid=ImgDetMain" alt="Product Image" class="w-16 h-16 object-cover rounded-md">
            <div>
              <h3 class="text-lg font-semibold text-green-600">Backpack</h3>
            </div>
          </div>
          <div class="flex items-center space-x-2">
            <button onclick="updateCart('cart-item-2', 'decrease')" class="bg-green-500 text-white p-2 rounded-full">-</button>
            <span class="quantity text-lg font-semibold">1</span>
            <button onclick="updateCart('cart-item-2', 'increase')" class="bg-green-500 text-white p-2 rounded-full">+</button>
          </div>
          <div>
            <span class="text-lg font-semibold text-green-600 total-price">25.00</span>
          </div>
          <button onclick="removeItem('cart-item-2')" class="bg-red-500 text-white p-2 rounded-full">Remove</button>
        </div>

        <!-- Cart Item 3 -->
        <div id="cart-item-3" class="cart-item flex justify-between items-center p-4 mb-4 border-b border-gray-300" data-price="50.00">
          <div class="flex items-center space-x-4">
            <img src="https://www.bellevilleboot.com/images/products/large_142_793H.png" alt="Travel Boot" class="w-16 h-16 object-cover rounded-md">
            <div>
              <h3 class="text-lg font-semibold text-green-600">Travel Boot</h3>
            </div>
          </div>
          <div class="flex items-center space-x-2">
            <button onclick="updateCart('cart-item-3', 'decrease')" class="bg-green-500 text-white p-2 rounded-full">-</button>
            <span class="quantity text-lg font-semibold">1</span>
            <button onclick="updateCart('cart-item-3', 'increase')" class="bg-green-500 text-white p-2 rounded-full">+</button>
          </div>
          <div>
            <span class="text-lg font-semibold text-green-600 total-price">50.00</span>
          </div>
          <button onclick="removeItem('cart-item-3')" class="bg-red-500 text-white p-2 rounded-full">Remove</button>
        </div>

      </div>

      <!-- Total Price -->
      <div class="text-right mt-6">
        <h2 class="text-2xl font-bold text-green-600">Total: $<span id="total-price">40.00</span></h2>
      </div>

      <!-- Checkout Button -->
      <div class="text-center mt-6">
        <button onclick="showCheckout()" class="bg-green-600 text-white py-2 px-6 rounded-full text-lg">Proceed to Checkout</button>
      </div>
    </div>

    <!-- Checkout Section -->
    <div id="checkout-section" class="hidden bg-white p-6 rounded-lg shadow-md mt-6 border-2 border-green-600">

<!-- Back Button -->
<button onclick="backToCart()" class="bg-gray-500 text-white py-2 px-6 rounded-full mb-4">Back to Cart</button>

<h2 class="text-2xl font-bold text-green-600 mb-4">Buy Your Product!</h2>

<!-- Checkout Fields -->
<label for="name" class="block text-lg font-medium text-gray-700">Full Name</label>
<input type="text" id="name" class="mt-2 p-2 w-full border rounded-md" placeholder="Enter your full name" required />

<label for="email" class="block text-lg font-medium text-gray-700 mt-4">Email Address</label>
<input type="email" id="email" class="mt-2 p-2 w-full border rounded-md" placeholder="Enter your email address" required />

<label for="phone" class="block text-lg font-medium text-gray-700 mt-4">Phone Number</label>
<input type="tel" id="phone" class="mt-2 p-2 w-full border rounded-md" placeholder="Enter your phone number" required />

<label for="address" class="block text-lg font-medium text-gray-700 mt-4">Shipping Address</label>
<textarea id="address" class="mt-2 p-2 w-full border rounded-md" placeholder="Enter your shipping address" required></textarea>

<!-- Card Details Section (shown when Credit Card is selected) -->
<div id="card-details" class="hidden mt-4">
  <label for="card-number" class="block text-lg font-medium text-gray-700">Card Number</label>
  <input type="text" id="card-number" class="mt-2 p-2 w-full border rounded-md" placeholder="Enter your card number" required />

  <label for="expiry" class="block text-lg font-medium text-gray-700 mt-4">Expiry Date (MM/YY)</label>
  <input type="text" id="expiry" class="mt-2 p-2 w-full border rounded-md" placeholder="MM/YY" required />

  <label for="cvv" class="block text-lg font-medium text-gray-700 mt-4">CVV</label>
  <input type="text" id="cvv" class="mt-2 p-2 w-full border rounded-md" placeholder="Enter CVV" required />
</div>

<fieldset class="mt-6">
  <legend class="text-lg font-medium text-gray-700">Payment Method</legend>
  <div class="flex items-center">
    <input type="radio" id="credit" name="payment-method" value="Credit Card" class="mr-2" onclick="toggleCardDetails()" />
    <label for="credit" class="text-gray-700">Credit Card</label>
  </div>
  <div class="flex items-center mt-2">
    <input type="radio" id="paypal" name="payment-method" value="PayPal" class="mr-2" />
    <label for="paypal" class="text-gray-700">PayPal</label>
  </div>
  <div class="flex items-center mt-2">
    <input type="radio" id="cash" name="payment-method" value="Cash on Delivery" class="mr-2" />
    <label for="cash" class="text-gray-700">Cash on Delivery</label>
  </div>
</fieldset>

<div class="flex justify-between items-center mt-6">
  <h3 class="text-xl font-semibold text-green-600">Total: $<span id="checkout-total-price">40.00</span></h3>
  <button onclick="confirmOrder()" class="bg-green-600 text-white py-2 px-6 rounded-full text-lg">Confirm Order</button>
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
<body>
  <script>
    function updateCart(id, action) {
      const item = document.getElementById(id);
      let quantity = parseInt(item.querySelector('.quantity').innerText);
      const price = parseFloat(item.dataset.price);

      if (action === 'increase') {
        quantity++;
      } else if (action === 'decrease' && quantity > 1) {
        quantity--;
      }

      item.querySelector('.quantity').innerText = quantity;
      item.querySelector('.total-price').innerText = (price * quantity).toFixed(2);

      updateTotalPrice();
    }

    function updateTotalPrice() {
      const items = document.querySelectorAll('.cart-item');
      let total = 0;

      items.forEach(item => {
        const quantity = parseInt(item.querySelector('.quantity').innerText);
        const price = parseFloat(item.querySelector('.total-price').innerText);
        total += price;
      });

      document.getElementById('total-price').innerText = total.toFixed(2);
    }

    function removeItem(id) {
      const item = document.getElementById(id);
      item.remove();
      updateTotalPrice();
    }

    function showCheckout() {
      const totalAmount = parseFloat(document.getElementById('total-price').innerText);


      
      if (totalAmount <= 0) {
        alert("Your cart is empty. Please add items to proceed.");
        return;
      }

      document.getElementById('checkout-section').classList.remove('hidden');
      document.getElementById('cart-section').classList.add('hidden');
    }

    function backToCart() {
      document.getElementById('checkout-section').classList.add('hidden');
      document.getElementById('cart-section').classList.remove('hidden');
    }

    function confirmOrder() {
      const totalAmount = parseFloat(document.getElementById('total-price').innerText);
      const name = document.getElementById('name').value;
      const email = document.getElementById('email').value;
      const phone = document.getElementById('phone').value;
      const address = document.getElementById('address').value;
      const paymentMethod = document.querySelector('input[name="payment-method"]:checked')?.value;

      if (!name || !email || !phone || !address || !paymentMethod) {
        alert("Please fill all fields.");
        return;
      }

      alert(`Order confirmed!\nTotal Amount: $${totalAmount.toFixed(2)}\nShipping to: ${name}, ${address}\nEmail: ${email}\nPhone: ${phone}\nPayment Method: ${paymentMethod}`);
      // You can replace this alert with an actual order submission or redirection logic.
    }

// Toggle card details section visibility based on payment method
function toggleCardDetails() {
  const creditRadio = document.getElementById("credit");
  const cardDetails = document.getElementById("card-details");

  if (creditRadio.checked) {
    cardDetails.classList.remove("hidden");
  } else {
    cardDetails.classList.add("hidden");
  }
}

// Validate form fields
function validateForm() {
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const address = document.getElementById("address").value.trim();
  const paymentMethod = document.querySelector('input[name="payment-method"]:checked');

  // Basic validation
  if (!name || !email || !phone || !address || !paymentMethod) {
    alert("Please fill in all required fields.");
    return false;
  }

  // Card details validation
  if (paymentMethod.value === "Credit Card") {
    const cardNumber = document.getElementById("card-number").value.trim();
    const expiry = document.getElementById("expiry").value.trim();
    const cvv = document.getElementById("cvv").value.trim();

    if (!cardNumber || !expiry || !cvv) {
      alert("Please fill in all card details.");
      return false;
    }

    // Validate card number (basic check)
    const cardNumberRegex = /^\d{16}$/;
    if (!cardNumberRegex.test(cardNumber)) {
      alert("Please enter a valid 16-digit card number.");
      return false;
    }

    // Validate expiry date (MM/YY format)
    const expiryRegex = /^(0[1-9]|1[0-2])\/\d{2}$/;
    if (!expiryRegex.test(expiry)) {
      alert("Please enter a valid expiry date (MM/YY).");
      return false;
    }

    // Validate CVV (3 digits)
    const cvvRegex = /^\d{3}$/;
    if (!cvvRegex.test(cvv)) {
      alert("Please enter a valid 3-digit CVV.");
      return false;
    }
  }

  return true;
}

// Confirm Order function
function confirmOrder() {
  if (validateForm()) {
    alert("Order confirmed!");
    // Add further order processing logic here
  }
}
</script>
</body>
</html>
