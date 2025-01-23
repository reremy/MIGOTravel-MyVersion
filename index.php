<?php
session_start();
include("config/config.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIGOTravel - Your Journey Begins Here</title>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css'>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel='stylesheet' href='style.css'>
</head>

<body class="bg-gray-50">
    <?php
    include 'includes/topnav.php';
    ?>


    <!-- Hero Section -->
    <div class="relative bg-gray-900 h-96">
        <!-- Swiper Container -->
        <div class="swiper-container h-full relative">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide relative">
                    <img src="uploads/kundasang2.jpg" alt="Travel Hero Image 1"
                        class="w-full h-full object-cover opacity-40" />
                </div>
                <!-- Slide 2 -->
                <div class="swiper-slide relative">
                    <img src="uploads/semporna.jpg" alt="Travel Hero Image 2"
                        class="w-full h-full object-cover opacity-40" />
                </div>
                <!-- Slide 3 -->
                <div class="swiper-slide relative">
                    <img src="uploads/sipadan.png" alt="Travel Hero Image 3"
                        class="w-full h-full object-cover opacity-40" />
                </div>
                <div class="swiper-slide relative">
                    <img src="uploads/kotakinabalu.jpg" alt="Travel Hero Image 4"
                        class="w-full h-full object-cover opacity-40" />
                </div>
                <div class="swiper-slide relative">
                    <img src="uploads/tgaru.jpg" alt="Travel Hero Image 5"
                        class="w-full h-full object-cover opacity-40" />
                </div>
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
            <!-- Navigation -->
            <div class="swiper-button-prev z-20"></div>
            <div class="swiper-button-next z-20"></div>
        </div>

        <!-- Content Section -->
        <div class="absolute inset-0 flex items-center justify-center z-30 pointer-events-none">
            <div class="text-center pointer-events-auto">
                <h1 class="text-4xl font-bold text-white mb-4">Discover Your Next Adventure</h1>
                <p class="text-xl text-white mb-8">Explore the world with MIGOTravel - Your trusted travel companion</p>
                <div class="bg-white p-6 rounded-lg shadow-lg max-w-3xl mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <select class="p-2 border rounded">
                            <option value="" disabled selected>Where to?</option>
                            <option value="KK">Kota Kinabalu</option>
                            <option value="semporna">Semporna</option>
                            <option value="kundasang">Kundasang</option>
                        </select>
                        <input type="date" class="p-2 border rounded" />
                        <input type="number" placeholder="Travelers" class="p-2 border rounded" />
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
                <img src="uploads/kotakinabalu.jpg" alt="Destination 1" class="w-full h-48 object-cover" />
                <div class="p-6">

                    <h3 class="text-xl font-semibold mb-2">Kota Kinabalu</h3>
                    <p class="text-gray-600 mb-4">A charming modern city offering international-standard hotels and
                        resorts.</p>

                    <div class="flex justify-left mt-4" style="margin-bottom: 1rem;">
                        <a href="packageInfo.php?location=KotaKinabalu"
                            class="bg-blue-600 text-white hover:bg-blue-700 py-2 px-4 rounded inline-block">Check
                            Package</a>
                    </div>

                    <div id="weather-container" style="text-align:center;">
                        <div id="weatherapi-weather-widget-5"></div>
                        <!-- Kota Kinabalu Weather Widget -->
                        <div id="weather-container-kk" style="text-align:center;">
                            <div id="weatherapi-weather-widget-kk"></div>
                            <script type="text/javascript"
                                src="https://www.weatherapi.com/weather/widget.ashx?loc=1677396&wid=3&tu=1&div=weatherapi-weather-widget-kk"
                                async>
                            </script>
                            <noscript>
                                <a href="https://www.weatherapi.com/weather/q/kota-kinabalu-1677396"
                                    alt="Kota Kinabalu weather">Kota Kinabalu Weather</a>
                            </noscript>
                        </div>

                        <script src="weatherscript.js"></script> <!-- Link to the external JS -->
                        <br>
                    </div>

                </div>
            </div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="uploads/kundasang.jpg" alt="Destination 2" class="w-full h-48 object-cover" />
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Kundasang</h3>
                    <p class="text-gray-600 mb-4">Discover the city of love with its iconic landmarks and cuisine.</p>

                    <!-- Wrap the button in a div for centering -->
                    <div class="flex justify-left mt-4" style="margin-bottom: 1rem;">
                        <a href="packageInfo.php?location=Kundasang"
                            class="bg-blue-600 text-white hover:bg-blue-700 py-2 px-4 rounded inline-block">Check
                            Package</a>
                    </div>

                    <div id="weather-container-kundasang" style="text-align:center;">
                        <div id="weatherapi-weather-widget-kundasang"></div>
                        <script type="text/javascript"
                            src="https://www.weatherapi.com/weather/widget.ashx?loc=1679123&wid=3&tu=1&div=weatherapi-weather-widget-kundasang"
                            async>
                        </script>
                        <noscript>
                            <a href="https://www.weatherapi.com/weather/q/kundasang-1679123"
                                alt="Kundasang weather">Kundasang Weather</a>
                        </noscript>
                        <br>
                    </div>

                    <!-- <a href="packageInfo.php?location=Kundasang"
                        class="bg-blue-600 text-white hover:bg-blue-700 py-2 px-4 rounded inline-block">Check
                        Package</a> -->
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="uploads/semporna.jpg" alt="Destination 3" class="w-full h-48 object-cover" />
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">Semporna</h3>
                    <p class="text-gray-600 mb-4">Immerse yourself in a unique blend of tradition and innovation.</p>

                    <!-- Wrap the button in a div for centering -->
                    <div class="flex justify-left mt-4" style="margin-bottom: 1rem;">
                        <a href="packageInfo.php?location=Semporna"
                            class="bg-blue-600 text-white hover:bg-blue-700 py-2 px-4 rounded inline-block">Check
                            Package</a>
                    </div>

                    <div id="weather-container-semporna" style="text-align:center;">
                        <div id="weatherapi-weather-widget-semporna"></div>
                        <script type='text/javascript'
                            src='https://www.weatherapi.com/weather/widget.ashx?loc=1680479&wid=3&tu=1&div=weatherapi-weather-widget-semporna'
                            async></script><noscript><a href="https://www.weatherapi.com/weather/q/semporna-1680479"
                                alt="Hour by hour Semporna weather">10 day hour by hour Semporna weather</a></noscript>
                    </div>
                    <br>

                    <!-- <a href="packageInfo.php?location=Semporna"
                        class="bg-blue-600 text-white hover:bg-blue-700 py-2 px-4 rounded inline-block">Check
                        Package</a> -->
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Secure Booking</h3>
                    <p class="text-gray-600">Your safety and security are our top priorities</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Best Prices</h3>
                    <p class="text-gray-600">Competitive rates and exclusive deals</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Fast Booking</h3>
                    <p class="text-gray-600">Quick and easy booking process</p>
                </div>
                <div class="text-center">
                    <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">24/7 Support</h3>
                    <p class="text-gray-600">Always here when you need us</p>
                </div>
            </div>
        </div>
    </div>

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

    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper
        const swiper = new Swiper('.swiper-container', {
            loop: true, // Infinite loop
            autoplay: {
                delay: 5000, // Auto slide every 5 seconds
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            slidesPerView: 1, // Ensure only one slide is visible at a time
            centeredSlides: true, // Center the active slide
        });
    </script>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
</body>

</html>