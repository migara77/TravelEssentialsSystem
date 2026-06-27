<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced Admin Panel</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Header -->
    <header class="bg-blue-600 text-white p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">Enhanced Admin Panel</h1>
        <div class="flex items-center">
            <button class="bg-white text-blue-600 px-4 py-2 rounded mr-2" id="notificationsToggle">Notifications</button>
            <button class="bg-white text-blue-600 px-4 py-2 rounded">Profile</button>
            <button class="bg-white text-blue-600 px-4 py-2 rounded" id="themeToggle">Light/Dark Mode</button>
        </div>
    </header>

    <!-- Notifications Panel -->
    <div id="notificationsPanel" class="hidden fixed top-16 right-4 bg-white shadow-lg w-80 h-96 p-4 rounded overflow-y-auto">
        <h3 class="text-xl font-bold">Notifications</h3>
        <ul class="space-y-2 mt-2">
            <li class="p-2 bg-gray-100 rounded">New user registration: John Doe</li>
            <li class="p-2 bg-gray-100 rounded">Package approved: "Luxury Bali Trip"</li>
            <li class="p-2 bg-gray-100 rounded">New feedback received</li>
            <!-- Add dynamic notifications here -->
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex flex-col lg:flex-row mt-6">
        <!-- Left Panel -->
        <div class="w-full lg:w-1/3 bg-white shadow-lg p-4 mx-4 rounded">
            <h2 class="text-xl font-bold mb-4">Quick Overview</h2>
            <div class="space-y-4">
                <div class="bg-blue-100 p-4 rounded shadow">
                    <h3 class="text-lg">Total Users</h3>
                    <p class="text-3xl font-bold">500</p>
                </div>
                <div class="bg-green-100 p-4 rounded shadow">
                    <h3 class="text-lg">Total Bookings</h3>
                    <p class="text-3xl font-bold">1200</p>
                </div>
                <!-- More widgets -->
            </div>
        </div>

        <!-- Right Panel -->
        <div class="w-full lg:w-2/3 mx-4">
            <div class="bg-white shadow-lg p-4 rounded">
                <h2 class="text-xl font-bold mb-4">Management Sections</h2>
                <nav class="flex space-x-4 border-b pb-2">
                    <button class="tab-button px-4 py-2 bg-blue-100 rounded" data-target="#userManagement">Users</button>
                    <button class="tab-button px-4 py-2 bg-gray-100 rounded" data-target="#supplierManagement">Suppliers</button>
                    <button class="tab-button px-4 py-2 bg-gray-100 rounded" data-target="#reports">Reports</button>
                    <button class="tab-button px-4 py-2 bg-gray-100 rounded" data-target="#logs">Audit Logs</button>
                </nav>
                <!-- User Management -->
                <div id="userManagement" class="tab-content mt-4">
                    <h3 class="text-lg font-semibold mb-2">User Management</h3>
                    <input type="text" placeholder="Search Users" class="mb-4 p-2 border rounded w-full">
                    <table class="min-w-full bg-gray-100 rounded">
                        <thead>
                            <tr class="bg-gray-300 text-left">
                                <th class="py-2 px-4">ID</th>
                                <th class="py-2 px-4">Name</th>
                                <th class="py-2 px-4">Email</th>
                                <th class="py-2 px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t">
                                <td class="py-2 px-4">1</td>
                                <td class="py-2 px-4">John Doe</td>
                                <td class="py-2 px-4">john@example.com</td>
                                <td class="py-2 px-4">
                                    <button class="bg-blue-500 text-white px-3 py-1 rounded">Edit</button>
                                    <button class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Audit Logs -->
                <div id="logs" class="tab-content mt-4 hidden">
                    <h3 class="text-lg font-semibold mb-2">Audit Logs</h3>
                    <p class="text-gray-600">Recent admin actions are displayed here.</p>
                    <ul class="list-disc list-inside">
                        <li>Admin "Admin123" deleted user "Jane Doe"</li>
                        <li>Package "Budget Europe" approved</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Tab navigation
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('bg-blue-100'));
                button.classList.add('bg-blue-100');
                document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
                document.querySelector(button.getAttribute('data-target')).classList.remove('hidden');
            });
        });

        // Theme Toggle
        const themeToggle = document.getElementById('themeToggle');
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('bg-gray-800');
            document.body.classList.toggle('text-white');
        });

        // Notifications Toggle
        const notificationsToggle = document.getElementById('notificationsToggle');
        const notificationsPanel = document.getElementById('notificationsPanel');
        notificationsToggle.addEventListener('click', () => {
            notificationsPanel.classList.toggle('hidden');
        });
    </script>
</body>
</html>
