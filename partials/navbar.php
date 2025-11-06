
<nav class="bg-gradient-to-r from-orange-900 via-amber-900 to-orange-900 text-white py-4 shadow-lg sticky top-0 z-50">
    <div class="container mx-auto flex justify-between items-center">
        <div class="flex items-center gap-4">
            <img src="public/lovable-uploads/logo.png" alt="Wild Untouched Adventure" class="h-16 w-16 rounded shadow-md border-2 border-amber-300 bg-white">
            <a href="index.php" class="font-bold text-2xl text-amber-200 tracking-wide"></a>
        </div>
                <ul class="hidden md:flex space-x-10 font-semibold items-center text-base">
                    <li><a href="index.php" class="font-bold text-yellow-200 tracking-wide">HOME</a></li>
                    <li class="relative group">
                        <button class="hover:text-yellow-200 transition-colors focus:outline-none flex items-center gap-1 px-4 py-2 group-hover:bg-amber-900 group-focus:bg-amber-900">ABOUT US
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <ul class="absolute left-0 mt-2 w-56 bg-orange-900 text-white rounded-xl shadow-2xl border border-orange-400 opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 transition-opacity duration-200 z-50 backdrop-blur-md">
                            <li><a href="about.php" class="block px-4 py-2 hover:bg-amber-700">Our Story</a></li>
                        </ul>
                    </li>
                    <li><a href="DayTours.php" class="hover:text-yellow-200 transition-colors">DAY TOURS</a></li>
                    <li class="relative group">
                        <button class="hover:text-yellow-200 transition-colors focus:outline-none flex items-center gap-1 px-4 py-2 group-hover:bg-amber-900 group-focus:bg-amber-900">SAFARIS
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <ul class="absolute left-0 mt-2 w-64 bg-orange-900 text-white rounded-xl shadow-2xl border border-orange-400 opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 transition-opacity duration-200 z-50 backdrop-blur-md">
                            <li class="relative group">
                                <button class="w-full text-left block px-4 py-2 hover:bg-amber-700 focus:outline-none flex items-center gap-1 group-hover:bg-amber-900 group-focus:bg-amber-900">Uganda Safaris
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <ul class="absolute left-full top-0 mt-0 w-72 bg-orange-900 text-white rounded-xl shadow-2xl border border-orange-400 opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 transition-opacity duration-200 z-50 backdrop-blur-md">
                                    <li><a href="EastNorthUgandaSafari.php" class="block px-4 py-3 hover:bg-amber-700">12 Days East and North Uganda Safari</a></li>
                                    <li><a href="FourteenDaysPrimatesWildlifeSafari.php" class="block px-4 py-3 hover:bg-amber-700">14 Days Primates & Wildlife Safari</a></li>
                                </ul>
                            </li>
                            <li><a href="RwandaSafaris.php" class="block px-4 py-2 hover:bg-amber-700">Rwanda Safaris</a></li>
                            <li><a href="TanzaniaSafaris.php" class="block px-4 py-2 hover:bg-amber-700">Tanzania Safaris</a></li>
                            <li><a href="CongoSafaris.php" class="block px-4 py-2 hover:bg-amber-700">Congo Safaris</a></li>
                        </ul>
                    </li>
                    <li><a href="GameParks.php" class="hover:text-yellow-200 transition-colors">GAME PARKS</a></li>
                    <li><a href="contact.php" class="hover:text-yellow-200 transition-colors px-6">CONTACT</a></li>
                </ul>
        <!-- Mobile Nav -->
        <div class="md:hidden flex items-center">
            <button id="mobile-menu-toggle" class="text-white focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
    <div id="mobile-menu-overlay" class="fixed top-0 left-0 w-full h-full bg-black/40 z-40 hidden" style="display:none;"></div>
    <div id="mobile-menu" class="fixed top-0 right-0 w-full h-full bg-gradient-to-r from-orange-900 via-amber-900 to-orange-900 z-50 hidden flex-col p-8 transition-transform duration-300" style="display:none; transform: translateX(100%);">
        <button id="mobile-menu-close" class="absolute top-6 right-6 text-white">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <ul class="flex flex-col gap-6 mt-16 text-lg font-bold">
            <li><a href="index.php">HOME</a></li>
            <li><a href="about.php">Our Story</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="DayTours.php">DAY TOURS</a></li>
            <li>
                <button type="button" id="uganda-mobile-toggle" class="w-full text-left font-bold cursor-pointer py-3 px-4 bg-orange-900 text-white rounded flex items-center justify-between">
                    Uganda Safaris
                    <span style="font-size:1.2em;">&#9660;</span>
                </button>
                <ul id="mobile-uganda-dropdown" style="display:none" class="mt-0">
                    <li><a href="EastNorthUgandaSafari.php" class="block py-3 px-6 bg-orange-900 text-white">12 Days East and North Uganda Safari</a></li>
                    <li><a href="FourteenDaysPrimatesWildlifeSafari.php" class="block py-3 px-6 bg-orange-900 text-white">14 Days Primates & Wildlife Safari</a></li>
                </ul>
            </li>
            <li><a href="RwandaSafaris.php">Rwanda Safaris</a></li>
            <li><a href="TanzaniaSafaris.php">Tanzania Safaris</a></li>
            <li><a href="CongoSafaris.php">Congo Safaris</a></li>
            <li><a href="GameParks.php">GAME PARKS</a></li>
        </ul>
    </div>
</nav>
<script>
    // Show mobile menu and overlay
    document.getElementById('mobile-menu-toggle').onclick = function() {
        document.getElementById('mobile-menu').style.display = 'flex';
        document.getElementById('mobile-menu').style.transform = 'translateX(0)';
        document.getElementById('mobile-menu-overlay').style.display = 'block';
        document.getElementById('mobile-menu-overlay').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };
    // Hide mobile menu and overlay
    function closeMobileMenu() {
        document.getElementById('mobile-menu').style.transform = 'translateX(100%)';
        setTimeout(function() {
            document.getElementById('mobile-menu').style.display = 'none';
        }, 300);
        document.getElementById('mobile-menu-overlay').style.display = 'none';
        document.getElementById('mobile-menu-overlay').classList.add('hidden');
        document.body.style.overflow = '';
        // Close Uganda dropdown if open
        var sub = document.getElementById('mobile-uganda-dropdown');
        if (sub) sub.style.display = 'none';
    }
    document.getElementById('mobile-menu-close').onclick = closeMobileMenu;
    document.getElementById('mobile-menu-overlay').onclick = closeMobileMenu;
    // Uganda Safaris dropdown toggle
    document.getElementById('uganda-mobile-toggle').onclick = function(e) {
        e.stopPropagation();
        var sub = document.getElementById('mobile-uganda-dropdown');
        sub.style.display = sub.style.display === 'block' ? 'none' : 'block';
    };
</script>