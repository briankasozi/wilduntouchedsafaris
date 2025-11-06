<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <title>Wild Untouched Adventures</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="icon" href="public/lovable-uploads/logo.png">
        <style>
            html, body {
                max-width: 100vw;
                overflow-x: hidden !important;
            }
            .container, .mx-auto {
                max-width: 100vw !important;
            }
        </style>
</head>
<body class="bg-gradient-to-b from-orange-50 via-white to-amber-100 min-h-screen text-gray-900">
    <?php include('partials/navbar.php'); ?>
    <!-- Futuristic Marquee for Upcoming Trips -->
    <div class="relative z-40 w-full bg-gradient-to-r from-orange-700 via-amber-600 to-orange-900 py-2 shadow-lg">
        <div class="overflow-hidden whitespace-nowrap">
            <div class="animate-marquee inline-block text-white text-lg font-bold tracking-wide px-8 flex items-center gap-4">
                <img src="public/lovable-uploads/uganda.png" alt="Uganda Flag" class="inline-block h-7 w-10 rounded shadow border border-white mr-2">
                Upcoming: 7 Days Gorilla Trekking | 5 Days Primate Safari | 12 Days East & North Uganda | 14 Days Primates & Wildlife | Book Now for Early Bird Discounts!
                <img src="public/lovable-uploads/uganda.png" alt="Uganda Flag" class="inline-block h-7 w-10 rounded shadow border border-white ml-2">
            </div>
        </div>
    </div>
    <style>
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .animate-marquee {
            animation: marquee 18s linear infinite;
        }
    </style>
    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Video -->
        <iframe
            class="absolute inset-0 w-full h-full object-cover pointer-events-none"
            src="https://www.youtube.com/embed/O6W3CiJjHPs?autoplay=1&mute=1&loop=1&playlist=O6W3CiJjHPs&controls=0&showinfo=0&rel=0&iv_load_policy=3&modestbranding=1&start=0"
            title="Safari Adventure Video"
            frameborder="0"
            allow="autoplay; encrypted-media"
            allowfullscreen
            style="transform: scale(1.2); transform-origin: center center;"
        ></iframe>
        <div class="absolute inset-0 bg-black/40"></div>
        <!-- Content -->
        <div class="relative z-10 text-center text-white px-4 max-w-4xl mx-auto">
            <div class="flex items-center justify-center gap-2 mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-400 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 12.414a2 2 0 00-2.828 0l-4.243 4.243M15 11V7a2 2 0 00-2-2H7a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-4a2 2 0 00-2-2z" /></svg>
                <span class="text-orange-400 font-medium tracking-wide">UGANDA, EAST AFRICA</span>
            </div>
           
            <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                WILD UNTOUCHED
                <span class="block text-orange-400">ADVENTURE</span>
            </h1>
             <!-- Animated Text Transitions -->
            <div class="relative h-16 md:h-20 flex items-center justify-center mb-2">
                <span id="hero-animated-text" class="block text-2xl md:text-4xl font-extrabold text-white drop-shadow-lg transition-all duration-700 whitespace-nowrap"></span>
            </div>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto leading-relaxed">
                Experience the raw beauty of East Africa with Uganda's premier safari operator.
                From mountain gorillas to the source of the Nile, your African adventure begins here.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="Booking.php" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 text-lg rounded-full shadow-xl font-bold flex items-center justify-center transition-all duration-300">
                    Plan Your Safari
                    <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                </a>
                <a href="DayTours.php" class="border-white text-white hover:bg-white hover:text-black px-8 py-4 text-lg rounded-full shadow-xl font-bold flex items-center justify-center transition-all duration-300 border-2">
                    View Adventures
                </a>
            </div>
        </div>
        <script>
            // Animated hero text transitions
            const heroTexts = [
                'THE PEARL OF AFRICA',
                'GORILLA TREKKING PARADISE',
                'YOUR NEXT SAFARI STARTS HERE'
            ];
            let heroTextIndex = 0;
            const heroTextEl = document.getElementById('hero-animated-text');
            function showHeroText(idx) {
                heroTextEl.style.opacity = 0;
                setTimeout(() => {
                    heroTextEl.textContent = heroTexts[idx];
                    heroTextEl.style.opacity = 1;
                }, 400);
            }
            showHeroText(heroTextIndex);
            setInterval(() => {
                heroTextIndex = (heroTextIndex + 1) % heroTexts.length;
                showHeroText(heroTextIndex);
            }, 2600);
        </script>
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce">
            <div class="w-6 h-10 border-2 border-white rounded-full flex justify-center">
                <div class="w-1 h-3 bg-white rounded-full mt-2"></div>
            </div>
        </div>
    </section>
    <!-- Divider -->
    <div class="w-full flex justify-center my-12">
        <div class="h-1 w-32 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 rounded-full"></div>
    </div>
    <!-- Top Destinations Section -->
    <section class="container mx-auto px-4 py-16">
    <h2 class="text-4xl font-extrabold mb-8 text-center tracking-tight">
            <span class="text-gray-900">Top </span><span class="text-orange-600">Destinations</span>
        </h2>
        <p class="text-center text-lg text-gray-700 mb-10">From intimate wildlife encounters to thrilling outdoor adventures, we offer tailor-made experiences that showcase the very best of East Africa.</p>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <a href="UgandaSafaris.php" class="block bg-white/60 backdrop-blur-lg rounded-[2.5rem] shadow-2xl overflow-hidden group hover:scale-105 hover:shadow-orange-400 transition-transform duration-300 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <img src="public/lovable-uploads/MFNP-603.jpg" alt="Uganda" class="w-full h-44 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300">
                <div class="p-6 relative">
                    <h3 class="font-bold text-xl mb-2">UGANDA</h3>
                    <p class="text-gray-700">Discover the Pearl of Africa with exclusive Uganda safari packages. Explore Murchison Falls, Queen Elizabeth, and Bwindi Impenetrable Forest for unforgettable wildlife encounters.</p>
                    <span class="absolute top-0 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 text-white font-semibold px-5 py-2 rounded-2xl shadow-xl text-base transition-all duration-300 tracking-wide whitespace-nowrap border border-orange-300 group-hover:inline-block hidden">Explore Safaris</span>
                </div>
            </a>
            <a href="TanzaniaSafaris.php" class="block bg-white/60 backdrop-blur-lg rounded-[2.5rem] shadow-2xl overflow-hidden group hover:scale-105 hover:shadow-orange-400 transition-transform duration-300 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <img src="public/lovable-uploads/Tanzania.jpg" alt="Tanzania" class="w-full h-44 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300">
                <div class="p-6 relative">
                    <h3 class="font-bold text-xl mb-2">TANZANIA</h3>
                    <p class="text-gray-700">Witness the Great Migration and explore the Serengeti, Ngorongoro Crater, and Tarangire National Park for Africa’s iconic wildlife.</p>
                    <span class="absolute top-0 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 text-white font-semibold px-5 py-2 rounded-2xl shadow-xl text-base transition-all duration-300 tracking-wide whitespace-nowrap border border-orange-300 group-hover:inline-block hidden">Explore Safaris</span>
                </div>
            </a>
            <a href="RwandaSafaris.php" class="block bg-white/60 backdrop-blur-lg rounded-[2.5rem] shadow-2xl overflow-hidden group hover:scale-105 hover:shadow-orange-400 transition-transform duration-300 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <img src="public/lovable-uploads/rwanda-sm.8843b8df.fill-1200x630.jpg" alt="Rwanda" class="w-full h-44 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300">
                <div class="p-6 relative">
                    <h3 class="font-bold text-xl mb-2">RWANDA</h3>
                    <p class="text-gray-700">Experience the Land of a Thousand Hills and mountain gorillas in Volcanoes National Park, plus scenic lakes and vibrant culture.</p>
                    <span class="absolute top-0 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 text-white font-semibold px-5 py-2 rounded-2xl shadow-xl text-base transition-all duration-300 tracking-wide whitespace-nowrap border border-orange-300 group-hover:inline-block hidden">Explore Safaris</span>
                </div>
            </a>
            <a href="CongoSafaris.php" class="block bg-white/60 backdrop-blur-lg rounded-[2.5rem] shadow-2xl overflow-hidden group hover:scale-105 hover:shadow-orange-400 transition-transform duration-300 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-orange-400">
                <img src="public/lovable-uploads/3-Days-Gorilla-Treking-in-Congo.jpg" alt="Congo" class="w-full h-44 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300">
                <div class="p-6 relative">
                    <h3 class="font-bold text-xl mb-2">CONGO</h3>
                    <p class="text-gray-700">Venture into Africa's last great wilderness and pristine rainforests. Track gorillas in Virunga and explore the wild beauty of Congo.</p>
                    <span class="absolute top-0 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 text-white font-semibold px-5 py-2 rounded-2xl shadow-xl text-base transition-all duration-300 tracking-wide whitespace-nowrap border border-orange-300 group-hover:inline-block hidden">Explore Safaris</span>
                </div>
            </a>
        </div>
    </section>

    <!-- Divider -->
    <div class="w-full flex justify-center my-12">
        <div class="h-1 w-32 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 rounded-full"></div>
    </div>
    <!-- Top Trending Safaris Section -->
        <section class="py-20 bg-orange-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                        TOP TRENDING <span class="text-orange-500">SAFARIS</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Discover our most popular safari experiences, carefully crafted to give you 
                        the best of Uganda's wildlife and natural wonders.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto">
                    <!-- Card 1 -->
                    <a href="BwindiForestSafari.php" class="block bg-white/60 backdrop-blur-lg rounded-[2.5rem] shadow-2xl overflow-hidden group hover:scale-105 hover:shadow-orange-400 transition-transform duration-300 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <img src="public/lovable-uploads/3 days Bwindi forest gorilla safari.JPG" alt="3 Days Bwindi Forest" class="w-full h-48 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300" />
                        <div class="p-6 relative">
                            <h3 class="font-bold text-xl mb-2">3 Days Bwindi Forest</h3>
                            <div class="flex items-center gap-4 mb-2 text-gray-600 text-sm">
                                <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17l4 4 4-4m-4-5v9" /></svg> Activities</span>
                                <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a2 2 0 00-2-2h-3a2 2 0 00-2 2v2z" /></svg> 2-4-6</span>
                            </div>
                            <div class="mb-2 text-xs flex flex-wrap gap-2">
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day1:Arrival in Kigali on a morning or day flight.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day2 :GORILLA TRACKING.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">DAY3: You will check out after breakfast and drive back to Kigali</span>
                            </div>
                            <span class="absolute top-0 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 text-white font-semibold px-5 py-2 rounded-2xl shadow-xl text-base transition-all duration-300 tracking-wide whitespace-nowrap border border-orange-300 group-hover:inline-block hidden">Explore Safaris</span>
                        </div>
                    </a>
                    <!-- Card 2 -->
                    <a href="PrimateSafariUganda.php" class="block bg-white/60 backdrop-blur-lg rounded-[2.5rem] shadow-2xl overflow-hidden group hover:scale-105 hover:shadow-orange-400 transition-transform duration-300 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <img src="public/lovable-uploads/5 Days Primate safari Uganda.JPEG" alt="5 Days Primate Safari(Uganda)" class="w-full h-48 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300" />
                        <div class="p-6 relative">
                            <h3 class="font-bold text-xl mb-2">5 Days Primate Safari(Uganda)</h3>
                            <div class="flex items-center gap-4 mb-2 text-gray-600 text-sm">
                                <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17l4 4 4-4m-4-5v9" /></svg> Activities</span>
                                <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a2 2 0 00-2-2h-3a2 2 0 00-2 2v2z" /></svg> 2-4-6</span>
                            </div>
                            <div class="mb-2 text-xs flex flex-wrap gap-2">
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day1:Arrival in Entebbe,</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day2:To kibale forest.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day3:Bigodi Swamp then Bwindi forest.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day4:Gorilla tracking and Batwa Community visit.</span>
                            </div>
                            <span class="absolute top-0 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 text-white font-semibold px-5 py-2 rounded-2xl shadow-xl text-base transition-all duration-300 tracking-wide whitespace-nowrap border border-orange-300 group-hover:inline-block hidden">Explore Safaris</span>
                        </div>
                    </a>
                    <!-- Card 3 -->
                    <a href="WhiteRhinoMurchison.php" class="block bg-white/60 backdrop-blur-lg rounded-[2.5rem] shadow-2xl overflow-hidden group hover:scale-105 hover:shadow-orange-400 transition-transform duration-300 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <img src="public/lovable-uploads/DSC_7897.jpg" alt="4DAYS WHITE RHINO AND MURCHISON FALLS" class="w-full h-48 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300" />
                        <div class="p-6 relative">
                            <h3 class="font-bold text-xl mb-2">4DAYS WHITE RHINO AND MURCHISON FALLS</h3>
                            <div class="flex items-center gap-4 mb-2 text-gray-600 text-sm">
                                <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17l4 4 4-4m-4-5v9" /></svg> Activities</span>
                                <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a2 2 0 00-2-2h-3a2 2 0 00-2 2v2z" /></svg> 2-4-6</span>
                            </div>
                            <div class="mb-2 text-xs flex flex-wrap gap-2">
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day1: To Ziwa rhino Sanctuary and Murchison falls National Park.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day2: Morning game drive and Boat trip to the bottom of the falls.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day3:Early start after breakfast to Budongo forest.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">Day4:Morning Gamedrive and to Entebbe</span>
                            </div>
                            <span class="absolute top-0 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 text-white font-semibold px-5 py-2 rounded-2xl shadow-xl text-base transition-all duration-300 tracking-wide whitespace-nowrap border border-orange-300 group-hover:inline-block hidden">Explore Safaris</span>
                        </div>
                    </a>
                    <!-- Card 4 -->
                    <a href="BestOfUgandaWildlife.php" class="block bg-white/60 backdrop-blur-lg rounded-[2.5rem] shadow-2xl overflow-hidden group hover:scale-105 hover:shadow-orange-400 transition-transform duration-300 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <img src="public/lovable-uploads/7 Days Uganda Wildlife.JPG" alt="8 Days Best of Uganda Wildlife" class="w-full h-48 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300" />
                        <div class="p-6 relative">
                            <h3 class="font-bold text-xl mb-2">8 Days Best of Uganda Wildlife</h3>
                            <div class="flex items-center gap-4 mb-2 text-gray-600 text-sm">
                                <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17l4 4 4-4m-4-5v9" /></svg> Activities</span>
                                <span class="flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a2 2 0 00-2-2h-3a2 2 0 00-2 2v2z" /></svg> 2-4-6</span>
                            </div>
                            <div class="mb-2 text-xs flex flex-wrap gap-2">
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">DAY1:Arrival in Uganda.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">DAY2:Transfer to Murchison Falls NP.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">DAY3:In Murchison Falls NP</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">DAY4:To Queen Elizabeth NP.</span>
                                <span class="bg-orange-100 text-orange-700 font-semibold px-2 py-1 rounded">DAY5:Morning Gamedrive in Kasenyi plains.</span>
                            </div>
                            <span class="absolute top-0 left-1/2 transform -translate-x-1/2 bg-gradient-to-r from-orange-500 via-amber-400 to-orange-600 text-white font-semibold px-5 py-2 rounded-2xl shadow-xl text-base transition-all duration-300 tracking-wide whitespace-nowrap border border-orange-300 group-hover:inline-block hidden">Explore Safaris</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

    <!-- Popular Safari Packages Section -->
    <section class="container mx-auto px-4 py-20">
        <h2 class="text-4xl font-extrabold mb-4 text-center tracking-tight">
            <span class="text-gray-900">Popular </span><span class="text-orange-600">Safari Packages</span>
        </h2>
        <p class="text-center text-lg text-gray-700 mb-10">Embark on carefully curated journeys through East Africa's most spectacular landscapes and wildlife encounters.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Card 1 -->
            <div class="bg-gradient-to-br from-amber-200 via-orange-100 to-green-100 rounded-[2.5rem] shadow-2xl overflow-hidden border-2 border-orange-300 relative group hover:scale-105 hover:shadow-orange-500 transition-transform duration-300">
                <img src="public/lovable-uploads/MFNP-435.jpg" alt="East and North Uganda Safari" class="w-full h-40 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300" />
                <div class="h-32 flex flex-col justify-between p-3 relative">
                    <span class="text-sm text-green-900 font-bold tracking-wide flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-2a4 4 0 014-4h10a4 4 0 014 4v2" /></svg>
                        East and North Uganda Safari
                    </span>
                    <span class="absolute right-4 bottom-2 bg-orange-300/80 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">Savannah</span>
                    <div class="absolute left-0 top-0 w-full h-full pointer-events-none" style="background-image:url('public/lovable-uploads/3-Days-Gorilla-Treking-in-Congo.jpg');opacity:0.08;"></div>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-2 text-orange-900">12 Days East and North Uganda</h3>
                    <p class="text-green-900">Experience the diverse landscapes and wildlife of Uganda's eastern and northern regions</p>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="bg-gradient-to-br from-orange-100 via-amber-200 to-green-100 rounded-[2.5rem] shadow-2xl overflow-hidden border-2 border-orange-300 relative group hover:scale-105 hover:shadow-orange-500 transition-transform duration-300">
                <img src="public/lovable-uploads/DSC_7841.jpg" alt="14 Days Primate Safari" class="w-full h-40 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300" />
                <div class="h-32 flex flex-col justify-between p-3 relative">
                    <span class="text-sm text-orange-900 font-bold tracking-wide flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                        14 Days Primate Safari
                    </span>
                    <span class="absolute right-4 bottom-2 bg-green-400/80 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">Rainforest</span>
                    <div class="absolute left-0 top-0 w-full h-full pointer-events-none" style="background-image:url('public/lovable-uploads/3-Days-Gorilla-Treking-in-Congo.jpg');opacity:0.08;"></div>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-2 text-green-900">14 Days Primate & Wildlife</h3>
                    <p class="text-orange-900">An immersive journey through Uganda's primate havens and wildlife sanctuaries</p>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="bg-gradient-to-br from-green-100 via-orange-100 to-amber-200 rounded-[2.5rem] shadow-2xl overflow-hidden border-2 border-orange-300 relative group hover:scale-105 hover:shadow-orange-500 transition-transform duration-300">
                <img src="public/lovable-uploads/DSC_0830.jpg" alt="13 Days Amazing Uganda" class="w-full h-40 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300" />
                <div class="h-32 flex flex-col justify-between p-3 relative">
                    <span class="text-sm text-amber-900 font-bold tracking-wide flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l9 21H3L12 2z" /></svg>
                        13 Days Amazing Uganda
                    </span>
                    <span class="absolute right-4 bottom-2 bg-orange-500/80 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">Wildlife</span>
                    <div class="absolute left-0 top-0 w-full h-full pointer-events-none" style="background-image:url('public/lovable-uploads/3-Days-Gorilla-Treking-in-Congo.jpg');opacity:0.08;"></div>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-2 text-amber-900">13 Days Amazing Uganda</h3>
                    <p class="text-green-900">A comprehensive tour showcasing Uganda's finest attractions and hidden gems</p>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="bg-gradient-to-br from-orange-100 via-green-100 to-amber-200 rounded-[2.5rem] shadow-2xl overflow-hidden border-2 border-orange-300 relative group hover:scale-105 hover:shadow-orange-500 transition-transform duration-300">
                <img src="public/lovable-uploads/IMG_2029.jpg" alt="19 Days Uganda Safaris" class="w-full h-40 object-cover group-hover:brightness-110 group-hover:scale-105 transition-all duration-300" />
                <div class="h-32 flex flex-col justify-between p-3 relative">
                    <span class="text-sm text-orange-900 font-bold tracking-wide flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg>
                        19 Days Uganda Safaris
                    </span>
                    <span class="absolute right-4 bottom-2 bg-green-700/80 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">Adventure</span>
                    <div class="absolute left-0 top-0 w-full h-full pointer-events-none" style="background-image:url('public/lovable-uploads/3-Days-Gorilla-Treking-in-Congo.jpg');opacity:0.18;"></div>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-2 text-orange-900">19 Days Uganda Safaris</h3>
                    <p class="text-green-900">The ultimate Ugandan adventure covering every major attraction and experience</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Adventurers Testimonials Section -->
        <section class="bg-gradient-to-b from-orange-50 via-white to-amber-100 py-20">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl font-extrabold mb-4 text-center tracking-tight">
                    What Our <span class="text-orange-500">Adventurers</span> Say
                </h2>
                <p class="text-center text-lg text-gray-700 mb-10">Discover the experiences of those who have embarked on unforgettable journeys with us</p>
                <div class="relative flex flex-col items-center">
                                                <div class="w-full max-w-6xl mx-auto relative pb-4">
                                                    <div class="flex items-center justify-between w-full">
                                                        <button id="carousel-left" aria-label="Previous" class="bg-orange-100 hover:bg-orange-300 text-orange-700 rounded-full p-2 shadow transition focus:outline-none">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                                                        </button>
                                                        <div class="overflow-hidden w-full">
                                                            <div id="testimonial-carousel" class="flex transition-transform duration-700 ease-in-out" style="will-change: transform;">
                                                                <?php
                                                                $reviews = [
                                                                    [
                                                                        'img' => '/public/lovable-uploads/davidA.jpg',
                                                                        'name' => 'David A',
                                                                        'meta' => '1 contribution',
                                                                        'title' => 'La perla salvaje de África',
                                                                        'date' => 'Aug 2024 • Friends',
                                                                        'text' => 'Sin duda uno de los safaris mas completos del mundo, donde combinas cráteres, lagos, cascadas, selva y bosque. Mucha variedad de animales y todos de muy cerca, los guías de 10 para mi fue increíble.',
                                                                    ],
                                                                    [
                                                                        'img' => '/public/lovable-uploads/lola.jpg',
                                                                        'name' => 'Lola',
                                                                        'meta' => 'Vallirana, Spain • 5 contributions',
                                                                        'title' => 'Viaje mágico',
                                                                        'date' => 'Jul 2024 • Friends',
                                                                        'text' => 'Ha sido un viaje increíble! La ruta es muy completa que te hace disfrutar de todo lo que tiene por ofrecer Uganda. Lo mejor de todo es recorrer este país de la mano de Orlando y Ronnie que son unos verdaderos profesionales que hacen que la experiencia sea inolvidable!',
                                                                    ],
                                                                    [
                                                                        'img' => '/public/lovable-uploads/laguia.jpg',
                                                                        'name' => 'Laguiviajera',
                                                                        'meta' => 'Barcelona, Spain • 51 contributions',
                                                                        'title' => 'Muy buena experiencia',
                                                                        'date' => 'Aug 2024 • Friends',
                                                                        'text' => 'Muy buena experiencia de 2 semanas con Ronnie y Orlando. Seriedad y profesionalidad, con muy buena elección de alojamientos y lugares donde comer abundante y variado. Repetiría con ellos, sin dudarlo.',
                                                                    ],
                                                                    [
                                                                        'img' => '/public/lovable-uploads/betsy.jpg',
                                                                        'name' => 'Betsy Traveler',
                                                                        'meta' => 'Puerto Vallarta, Mexico • 42 contributions',
                                                                        'title' => 'Incredible experience and well worth the journey',
                                                                        'date' => 'Sep 2024 • Couples',
                                                                        'text' => 'Ronnie from Wild Untouched Adventure was recommended to us by a friend and I’m so glad she did. We had an incredible experience learning about Uganda life, culture, food, and wild life. The majority are very poor but they are proud, friendly, welcoming people.',
                                                                    ],
                                                                    [
                                                                        'img' => '/public/lovable-uploads/nuria.jpg',
                                                                        'name' => 'nuria_jimenez81',
                                                                        'meta' => '46 contributions',
                                                                        'title' => 'Una experiencia inmejorable',
                                                                        'date' => 'Sep 2024 • Friends',
                                                                        'text' => 'Este viaje ha superado totalmente mis expectativas. 2 semanas recorriendo diferentes ciudades y parques de Uganda. Tanto las actividades como los alojamientos (comodos, limpios y con una ubicacion excepcional) y la comida (muy rica y abundante) me han encantado.',
                                                                    ],
                                                                    [
                                                                        'img' => '/public/lovable-uploads/trittmann2.jpg',
                                                                        'name' => 'Trittmann2',
                                                                        'meta' => 'Kronberg im Taunus, Germany • 15 contributions',
                                                                        'title' => 'Ugandas best ambassador!',
                                                                        'date' => 'Dec 2024 • Couples',
                                                                        'text' => 'Ronnie was the most likeable, well-informed, patient and helpful travel guide we could have wished for (and a safe driver, too). His expert planning and friendly network helped us experience the “real” Uganda: the landscape, the different people, its fauna and flora.',
                                                                    ],
                                                                    [
                                                                        'img' => '/public/lovable-uploads/bipulc.jpg',
                                                                        'name' => 'Bipul C',
                                                                        'meta' => '3 contributions',
                                                                        'title' => 'A memorable trip to the Pearl of Africa 🌍✨❤️',
                                                                        'date' => 'Aug 2025 • Couples',
                                                                        'text' => 'Me and my wife visited Uganda from London from 29th July to 10th August 2025. It was a really well organised tour by Ronnie and wonderfully guided by Luchi Williams to make our trip really worthwhile and memorable.',
                                                                    ],
                                                                    [
                                                                        'img' => '/public/lovable-uploads/allenm.jpg',
                                                                        'name' => 'Allen M',
                                                                        'meta' => '1 contribution',
                                                                        'title' => 'What an experience!',
                                                                        'date' => 'Aug 2025 • Friends',
                                                                        'text' => 'We just came back from a 4 day safari and we can’t thank wild untouched enough. Every single day was a whole New experience and we consider our selves very fortunate to have had such a pleasant experience from day one to the end.',
                                                                    ],
                                                                    [
                                                                        'img' => '/public/lovable-uploads/ianm.jpg',
                                                                        'name' => 'Ian M',
                                                                        'meta' => '1 contribution',
                                                                        'title' => 'Brilliant safari',
                                                                        'date' => 'Aug 2025 • Friends',
                                                                        'text' => 'Brilliant time, thanks Ronnie and Ivan. Rhino park, Murchison Falls, Wild Safari drives, fabulous hotels. We had it all. A lot of travel on the way, but worth every mile.',
                                                                    ],
                                                                ];
                                                                function trim_words($text, $limit = 20) {
                                                                    $words = preg_split('/\s+/', $text);
                                                                    return implode(' ', array_slice($words, 0, $limit)) . (count($words) > $limit ? '...' : '');
                                                                }
                                                                foreach ($reviews as $review) {
                                                                    echo '<div class="bg-white rounded-2xl shadow-lg p-4 w-80 flex-shrink-0 h-64 flex flex-col justify-between mx-4">';
                                                                    echo '<div class="flex items-center gap-3 mb-2">';
                                                                    echo '<img src="' . $review['img'] . '" class="w-10 h-10 rounded-full border border-green-300">';
                                                                    echo '<div><div class="font-semibold text-green-800">' . $review['name'] . '</div><div class="text-xs text-gray-500">' . $review['meta'] . '</div></div>';
                                                                    echo '</div>';
                                                                    echo '<div class="flex gap-1 mb-2"><span class="text-green-500 text-xl">&#9733;&#9733;&#9733;&#9733;&#9733;</span></div>';
                                                                    echo '<div class="font-bold text-base mb-1 text-green-900">' . $review['title'] . '</div>';
                                                                    echo '<div class="text-sm text-gray-600 mb-2">' . $review['date'] . '</div>';
                                                                    echo '<div class="text-gray-700 mb-3">' . trim_words($review['text'], 20) . '</div>';
                                                                    echo '</div>';
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                        <button id="carousel-right" aria-label="Next" class="bg-orange-100 hover:bg-orange-300 text-orange-700 rounded-full p-2 shadow transition focus:outline-none">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                <script>
                                                // Reworked carousel: right-to-left, smooth, arrows, auto-scroll
                                                const carousel = document.getElementById('testimonial-carousel');
                                                const leftBtn = document.getElementById('carousel-left');
                                                const rightBtn = document.getElementById('carousel-right');
                                                let currentIndex = 0;
                                                const visibleCards = 3;
                                                function getCardWidth() {
                                                    if (!carousel) return 320;
                                                    const card = carousel.querySelector('div');
                                                    return card ? card.offsetWidth + 32 : 320; // 32px margin
                                                }
                                                function updateCarousel() {
                                                    let cardWidth = getCardWidth();
                                                    carousel.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
                                                }
                                                function nextSlide() {
                                                    let totalCards = carousel.children.length;
                                                    currentIndex++;
                                                    if (currentIndex > totalCards - visibleCards) currentIndex = 0;
                                                    updateCarousel();
                                                }
                                                function prevSlide() {
                                                    let totalCards = carousel.children.length;
                                                    currentIndex--;
                                                    if (currentIndex < 0) currentIndex = totalCards - visibleCards;
                                                    updateCarousel();
                                                }
                                                rightBtn.onclick = nextSlide;
                                                leftBtn.onclick = prevSlide;
                                                let autoScrollInterval = setInterval(nextSlide, 4000);
                                                window.addEventListener('resize', updateCarousel);
                                                updateCarousel();
                                                </script>
                </div>
            </div>
        </section>
    <?php include'partials/footer.php'; ?>
</body>
</html>