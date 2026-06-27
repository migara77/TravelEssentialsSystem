<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sri Lanka Travel Community</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #10b981; /* Green theme */
            --secondary-color: #065f46; /* Darker green */
        }
    </style>
</head>
<body class="bg-green-50 text-gray-900 font-sans">
<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "travel_community";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'create_post') {
        $message = $_POST['message'];
        $category = $_POST['category'];
        $image = $_FILES['image']['name'];

        // File upload handling
        if ($image) {
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($image);
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        }

        $sql = "INSERT INTO posts (message, category, image) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $message, $category, $image);
        $stmt->execute();
    } elseif ($_POST['action'] === 'delete_post') {
        $post_id = $_POST['post_id'];
        $sql = "DELETE FROM posts WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
    } elseif ($_POST['action'] === 'edit_post') {
        $post_id = $_POST['post_id'];
        $message = $_POST['message'];
        $category = $_POST['category'];
        $image = $_FILES['image']['name'];

        if ($image) {
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($image);
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
        }

        $sql = "UPDATE posts SET message = ?, category = ?, image = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $message, $category, $image, $post_id);
        $stmt->execute();
    } elseif ($_POST['action'] === 'like_post') {
        $post_id = $_POST['post_id'];
        $sql = "UPDATE posts SET likes = likes + 1 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
    } elseif ($_POST['action'] === 'heart_post') {
        $post_id = $_POST['post_id'];
        $sql = "UPDATE posts SET hearts = hearts + 1 WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
    }
}

// Fetch posts including likes and hearts count
$sql = "SELECT id, message, category, image, likes, hearts, created_at FROM posts ORDER BY created_at DESC";
$result = $conn->query($sql);
$posts = $result->fetch_all(MYSQLI_ASSOC);

// Fetch comments
function get_comments($post_id, $conn) {
    $sql = "SELECT * FROM comments WHERE post_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

if ($_POST['action'] === 'create_comment') {
    $post_id = $_POST['post_id'];
    $message = $_POST['comment_message'];
    $user_name = $_POST['user_name'];

    // Correct column name should be `message` not `comment`
    $sql = "INSERT INTO comments (post_id, message, user_name) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $post_id, $message, $user_name);
    $stmt->execute();
}

?>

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
<style>
  #line1, #line2, #line3 {
    transition: all 0.3s ease-in-out;
  }

  .rotate-45 {
    transform: rotate(45deg);
  }

  .-rotate-45 {
    transform: rotate(-45deg);
  }

  .opacity-0 {
    opacity: 0;
  }
</style>

<div class="container mx-auto px-4 flex flex-wrap lg:flex-nowrap gap-8">
    <!-- Main Content -->
    <main class="w-full lg:w-2/3">
        <!-- Create Post Card -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8 mt-24">
            <h3 class="text-2xl font-bold mb-4">Share Your Experience</h3>
            <form method="POST" action="" enctype="multipart/form-data" class="space-y-4">
                <div class="relative">
                    <textarea name="message" rows="4" 
                            class="w-full p-4 border border-gray-200 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            placeholder="What's your travel story?" required></textarea>
                </div>
                <div class="flex gap-4">
                <select name="category" class="flex-1 p-3 border border-gray-200 rounded-lg" required>
                    <option value="Beaches">🏖️ Beaches</option>
                    <option value="Culture">🎪 Culture</option>
                    <option value="Adventure">🏃 Adventure</option>
                    <option value="Mountains">⛰️ Mountains</option>
                    <option value="Nature">🌳 Nature</option>
                    <option value="Wildlife">🦁 Wildlife</option>
                    <option value="City Life">🌆 City Life</option>
                    <option value="Historical Sites">🏛️ Historical Sites</option>
                    <option value="Festivals">🎉 Festivals</option>
                    <option value="Cruises">🚢 Cruises</option>
                    <option value="Culinary">🍴 Culinary</option>
                    <option value="Road Trips">🚗 Road Trips</option>
                    <option value="Luxury">💎 Luxury</option>
                    <option value="Budget">💰 Budget</option>
                </select>

                    <label class="flex items-center gap-2 cursor-pointer bg-gray-50 px-4 rounded-lg">
                        <i class="fas fa-image text-gray-500"></i>
                        <input type="file" name="image" class="hidden">
                        <span class="text-sm text-gray-600">Add Photo</span>
                    </label>
                </div>
                <button type="submit" name="action" value="create_post" 
                        class="w-full bg-green-500 text-white py-3 rounded-lg hover:bg-green-600 transition">
                    Post
                </button>
            </form>
        </div>

        <!-- Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <?php foreach ($posts as $post): ?>
                <article class="bg-white shadow-lg rounded-lg">
                    <div class="relative">
                        <?php if ($post['image']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="" class="w-full h-48 object-cover">
                        <?php endif; ?>
                        <span class="absolute top-2 right-2 bg-green-500 text-white px-3 py-1 rounded-lg text-sm">
                            <?php echo htmlspecialchars($post['category']); ?>
                        </span>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4"> <?php echo htmlspecialchars($post['message']); ?> </p>
                        <time class="text-sm text-gray-500"> <?php echo htmlspecialchars($post['created_at']); ?> </time>
                        <div class="flex gap-2 mt-4">
                            <form method="POST" action="">
                                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                <button type="submit" name="action" value="delete_post" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            <!-- Display the number of likes and hearts -->
                            <form method="POST" action="" class="mt-2 flex items-center space-x-4">
    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">

    <!-- Display the number of likes -->
    <div class="flex items-center space-x-2">
        <span><?php echo $post['likes']; ?> </span>
        <button type="submit" name="action" value="like_post" class="text-blue-500 hover:text-blue-700">
            <i class="fas fa-thumbs-up"></i> 
        </button>
    </div>

    <!-- Display the number of hearts -->
    <div class="flex items-center space-x-2">
        <span><?php echo $post['hearts']; ?> </span>
        <button type="submit" name="action" value="heart_post" class="text-red-500 hover:text-red-700">
            <i class="fas fa-heart"></i> 
        </button>
    </div>
</form>





</div>

                        <!-- Comments Section -->
                        <div class="mt-4">
                            <h4 class="text-lg font-semibold mb-2">Comments</h4>
                            <form method="POST" action="" class="mb-4">
                                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                <textarea name="comment" rows="3" class="w-full p-3 border border-gray-200 rounded-lg" placeholder="Add a comment" required></textarea>
                                <button type="submit" name="action" value="add_comment" class="w-full bg-green-500 text-white py-2 rounded-lg mt-2">
                                    Submit Comment
                                </button>
                            </form>
                            <div>
                                <?php 
                                $comments = get_comments($post['id'], $conn);
                                foreach ($comments as $comment):
                                ?>
                                    <div class="bg-gray-100 p-4 mb-4 rounded-lg">
                                        <p class="text-gray-700"><?php echo htmlspecialchars($comment['comment']); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
<!-- Sidebar -->
<!-- Sidebar (right side) -->
<aside class="w-full lg:w-1/3 flex-col fixed top-25 right-0 z-10" style="height: 79vh;">
    <div class="space-y-4 flex-1" style="height: 100%;">
        <!-- Categories -->
        <div class="bg-white rounded-lg shadow-lg p-6" style="height: 100%; overflow-y: auto;">
            <h3 class="text-xl font-bold mb-4">Categories</h3>
            <div class="space-y-2">
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🏖️ Beaches</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">12</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🎪 Culture</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">8</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🏃 Adventure</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">15</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>⛰️ Mountains</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">20</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🌳 Nature</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">30</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🦁 Wildlife</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">5</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🌆 City Life</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">12</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🏛️ Historical Sites</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">18</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🎉 Festivals</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">7</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🚢 Cruises</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">14</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🍴 Culinary</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">10</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>🚗 Road Trips</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">9</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>💎 Luxury</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">5</span>
                </a>
                <a href="#" class="flex items-center justify-between p-2 hover:bg-green-50 rounded">
                    <span>💰 Budget</span>
                    <span class="bg-gray-100 px-2 py-1 rounded-full text-sm">13</span>
                </a>
            </div>
        </div>
    </div>
</aside>

           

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
<?php $conn->close(); ?>