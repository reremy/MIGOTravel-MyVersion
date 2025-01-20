<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIGOTravel - Your Journey Begins Here</title>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css'>
    <link rel='stylesheet' href='style.css'>

</head>
<body class="bg-gray-50">
    <?php include 'includes/topnav.php'; ?>

        <!-- Hero Section -->
        <div class="relative bg-gray-900 h-96">
        <img src="/api/placeholder/1920/600" alt="Travel Hero Image" class="w-full h-full object-cover opacity-50"/>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-white mb-4">Discover Your Next Adventure</h1>
                <p class="text-xl text-white mb-8">Explore the world with MIGOTravel - Your trusted travel companion</p>
                <div class="bg-white p-6 rounded-lg shadow-lg max-w-3xl mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <input type="text" placeholder="Where to?" class="p-2 border rounded"/>
                        <input type="date" class="p-2 border rounded"/>
                        <input type="number" placeholder="Travelers" class="p-2 border rounded"/>
                        <button class="bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Search</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Destinations -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Destinations</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="/api/placeholder/400/300" alt="Destination 1" class="w-full h-48 object-cover"/>
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Kota Kinabalu</h3>
                    <p class="text-gray-600 mb-4">Kota Kinabalu is a city situated strategically in the West Coast of the Malaysian state of Sabah. Locals here often refers Kota Kinabalu as ‘KK’ in short. KK is a charming modern city offering international-standard hotels and resorts.</p>
                    <button class="text-blue-600 hover:text-blue-800">Learn More →</button>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="/api/placeholder/400/300" alt="Destination 2" class="w-full h-48 object-cover"/>
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Kundasang</h3>
                    <p class="text-gray-600 mb-4">Discover the city of love with its iconic landmarks and cuisine.</p>
                    <button class="text-blue-600 hover:text-blue-800">Learn More →</button>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="/api/placeholder/400/300" alt="Destination 3" class="w-full h-48 object-cover"/>
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Semporna</h3>
                    <p class="text-gray-600 mb-4">Immerse yourself in a unique blend of tradition and innovation.</p>
                    <button class="text-blue-600 hover:text-blue-800">Learn More →</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="bg-gray-100 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Why Choose MIGOTravel</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Secure Booking</h3>
                    <p class="text-gray-600">Your safety and security are our top priorities</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Best Prices</h3>
                    <p class="text-gray-600">Competitive rates and exclusive deals</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Fast Booking</h3>
                    <p class="text-gray-600">Quick and easy booking process</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">24/7 Support</h3>
                    <p class="text-gray-600">Always here when you need us</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
    <script>
        function openModal() {
            document.getElementById('loginModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('loginModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('loginModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>