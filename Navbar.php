<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DH Sparrow International | Global Academic Excellence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .serif-text { font-family: 'Playfair Display', serif; }
        [x-cloak] { display: none !important; }
        
        /* Smooth transition for the navbar width */
        .nav-container { transition: max-width 0.6s cubic-bezier(0.4, 0, 0.2, 1), padding 0.4s ease; }
    </style>
</head>

<body class="bg-[#FDFDFD] text-gray-900 overflow-x-hidden">

    <section x-data="{ atTop: true, mobileOpen: false, mobileServices: false }" 
             @scroll.window="atTop = (window.pageYOffset > 50 ? false : true)">
        
        <div class="fixed z-50 w-full nav-container inset-x-0 mx-auto mt-2 px-4" 
             :class="{ 'max-w-7xl': !atTop, 'max-w-6xl': atTop }">
            
            <nav class="relative px-4 py-2 transition-all duration-500 rounded-3xl border shadow-2xl"
                 :class="{ 'bg-slate-900/95 backdrop-blur-xl border-slate-700': !atTop, 'bg-white/90 backdrop-blur-md border-white/40': atTop }">
                
                <div class="flex items-center justify-between">
                    <a href="index.php" class="flex items-center group">
                        <div class="relative overflow-hidden rounded-full w-10 h-10 md:w-12 md:h-12 mr-3 border-2 border-blue-500/20">
                            <img src="assets/image/DH-Sparrow-rounde-logo.png" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500" alt="Logo">
                        </div>
                        <span class="text-lg md:text-xl font-extrabold tracking-tighter transition-colors duration-500"
                              :class="{ 'text-white': !atTop, 'text-slate-900': atTop }">
                            DH Sparrow <span class="hidden sm:inline font-light opacity-60">International</span>
                        </span>
                    </a>

                    <div class="hidden lg:flex items-center space-x-8">
                        <a href="index.php" class="relative group text-xs font-bold uppercase tracking-widest transition-colors duration-300"
                           :class="{ 'text-gray-400 hover:text-white': !atTop, 'text-gray-700 hover:text-blue-600': atTop }">
                            Home
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-500 transition-all duration-300 group-hover:w-full"></span>
                        </a>
                        <a href="About.php" class="relative group text-xs font-bold uppercase tracking-widest transition-colors duration-300"
                           :class="{ 'text-gray-400 hover:text-white': !atTop, 'text-gray-700 hover:text-blue-600': atTop }">
                            About Us
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-500 transition-all duration-300 group-hover:w-full"></span>
                        </a>
                        
                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <button class="relative text-xs font-bold uppercase tracking-widest transition-colors duration-300 flex items-center gap-1"
                               :class="{ 'text-gray-400 hover:text-white': !atTop, 'text-gray-700 hover:text-blue-600': atTop }">
                                Services
                                <svg class="w-3 h-3 transition-transform duration-300" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="absolute left-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden z-50">
                                <a href="Book-Publishing-Page.php" class="block px-6 py-4 hover:bg-blue-50 transition text-[11px] font-bold uppercase text-slate-700 hover:text-blue-600 border-b border-slate-50">Book Publishing</a>
                                <a href="#" class="block px-6 py-4 hover:bg-blue-50 transition text-[11px] font-bold uppercase text-slate-700 hover:text-blue-600 border-b border-slate-50">Academic Research</a>
                                <a href="#" class="block px-6 py-4 hover:bg-blue-50 transition text-[11px] font-bold uppercase text-slate-700 hover:text-blue-600">Global Consultation</a>
                            </div>
                        </div>

                        <a href="Book-Store.php" class="relative group text-xs font-bold uppercase tracking-widest transition-colors duration-300"
                           :class="{ 'text-gray-400 hover:text-white': !atTop, 'text-gray-700 hover:text-blue-600': atTop }">
                            Books Store
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-500 transition-all duration-300 group-hover:w-full"></span>
                        </a>
                        
                        <a href="Contact.php" class="px-6 py-2.5 rounded-full bg-blue-600 text-white text-xs font-bold uppercase tracking-widest hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300">
                            Contact
                        </a>
                    </div>

                    <div class="lg:hidden flex items-center">
                        <button @click="mobileOpen = !mobileOpen" class="outline-none p-2 rounded-xl transition-colors" :class="atTop ? 'bg-blue-50' : 'bg-slate-800'">
                            <svg class="w-6 h-6" :class="{ 'text-white': !atTop, 'text-blue-600': atTop }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div x-show="mobileOpen" 
                     x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-4"
                     class="lg:hidden mt-4 overflow-hidden rounded-2xl">
                    
                    <div class="flex flex-col space-y-1 pb-4">
                        <a href="index.php" class="block px-4 py-3 rounded-xl font-bold transition" :class="{ 'text-white hover:bg-slate-800': !atTop, 'text-slate-900 hover:bg-blue-50': atTop }">Home</a>
                        <a href="About.php" class="block px-4 py-3 rounded-xl font-bold transition" :class="{ 'text-white hover:bg-slate-800': !atTop, 'text-slate-900 hover:bg-blue-50': atTop }">About Us</a>
                        
                        <div>
                            <button @click="mobileServices = !mobileServices" class="w-full flex justify-between items-center px-4 py-3 rounded-xl font-bold transition" :class="{ 'text-white hover:bg-slate-800': !atTop, 'text-slate-900 hover:bg-blue-50': atTop }">
                                <span>Services</span>
                                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': mobileServices}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="mobileServices" x-cloak class="pl-6 space-y-1 bg-black/5 rounded-xl mt-1">
                                <a href="Book-Publishing-Page.php" class="block px-4 py-3 text-sm font-semibold" :class="!atTop ? 'text-gray-300' : 'text-gray-600'">Book Publishing</a>
                                <a href="#" class="block px-4 py-3 text-sm font-semibold" :class="!atTop ? 'text-gray-300' : 'text-gray-600'">Menu-1</a>
                                <a href="#" class="block px-4 py-3 text-sm font-semibold" :class="!atTop ? 'text-gray-300' : 'text-gray-600'">Menu-2</a>
                            </div>
                        </div>

                        <a href="Book-Store.php" class="block px-4 py-3 rounded-xl font-bold transition" :class="{ 'text-white hover:bg-slate-800': !atTop, 'text-slate-900 hover:bg-blue-50': atTop }">Books Store</a>
                        <div class="pt-2 px-4">
                            <a href="Contact.php" class="block w-full py-3 rounded-xl font-bold bg-blue-600 text-white text-center shadow-lg shadow-blue-500/20">Contact Us</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </section>


    <script>
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-quad'
        });
    </script>
</body>
</html>