<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title> Book Store DH Sparrow International | Academic Publishing</title>

    <link rel="shortcut icon" href="assets/image/DH-Sparrow-rounde-logo.png" type="image/x-icon">


    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prata&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-cream: #F3F2EC;
            --text-dark: #222222;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-cream);
            color: var(--text-dark);
            scroll-behavior: smooth;
        }

        h1,
        h2,
        h3,
        .serif {
            font-family: 'Prata', serif;
            font-weight: 400;
        }

        /* Subtle Custom Elements */
        .book-shadow {
            box-shadow: 20px 20px 60px rgba(0, 0, 0, 0.08);
        }

        .btn-outline {
            border: 1px solid #222;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .btn-outline:hover {
            background: #222;
            color: #fff;
            transform: translateY(-2px);
        }

        .section-divider {
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* Like Button Active State */
        .like-btn.liked {
            background-color: #ef4444 !important;
            color: white !important;
        }

        .like-btn i {
            transition: transform 0.3s ease-in-out;
        }

        .like-btn.liked i {
            transform: scale(1.2);
        }

        /* Share Menu Animation */
        .share-menu {
            animation: slideUp 0.2s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Make book cards equal height so action buttons align in the same row */
        .book-card {
            display: flex;
            flex-direction: column;
        }

        .book-card > a {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .book-card > a > div:last-child {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex: 1;
        }
    </style>
</head>

<body>

    <?php require_once "Navbar.php"; ?>
    <section class="max-w-7xl mx-auto px-3 sm:px-6 md:px-8 lg:px-12 xl:px-16 py-[80px] sm:py-10 md:py-20 lg:py-28 xl:py-32 flex flex-col lg:flex-row items-center gap-6 sm:gap-8 md:gap-10 lg:gap-12">
        <div class="relative w-full lg:w-1/2 space-y-4 sm:space-y-6 md:space-y-8">
            <h1 class="hidden md:hidden lg:block absolute top-0 left-35 sm:left-40 md:left-52 lg:left-64 xl:left-72 text-[6rem] sm:text-[8rem] md:text-[10rem] lg:text-[10rem] xl:text-[12rem] font-bold text-black/10 tracking-widest leading-none">BOOKS</h1>
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl leading-[1.1]">Life Of <br><span class="italic text-gray-700 text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl">The Wild</span></h1>

            <p class="text-gray-500 max-w-md text-xs sm:text-sm md:text-base lg:text-lg leading-relaxed">
                Empowering researchers with global publication support and expert PhD assistance in India.
            </p>
            <div class="flex items-center gap-4 sm:gap-6">
                <a href="#Book-Store" class="btn-outline px-6 sm:px-8 md:px-10 lg:px-12 py-2 sm:py-3 md:py-4 text-[10px] sm:text-xs md:text-sm lg:text-base uppercase tracking-[0.2em]">Read More &rarr;</a>
            </div>
        </div>

        <div class="relative flex items-end justify-center w-full max-w-4xl gap-0 px-2 sm:px-4 md:px-6 mt-12 sm:mt-16 md:mt-20 lg:mt-0">

            <div class="relative z-10 -mr-4 sm:-mr-6 md:-mr-8 lg:-mr-12 transition-transform duration-500 hover:-translate-y-2">
                <img src="assets/image/books/Advanced Design of Reinforced Concrete Structures Anuj kumar p1.png"
                    alt="Toward Tomorrow"
                    class="w-24 sm:w-32 md:w-40 lg:w-48 h-36 sm:h-48 md:h-60 lg:h-72 object-cover shadow-lg sm:shadow-xl md:shadow-2xl rounded-md sm:rounded-lg">
            </div>

            <div class="relative z-30 transition-transform duration-500 hover:scale-105">
                <img src="assets/image/books/Essentials of Artificial Intelligence p1.png"
                    alt="Words of Wisdom"
                    class="w-32 sm:w-44 md:w-56 lg:w-64 h-48 sm:h-64 md:h-80 lg:h-96 object-cover shadow-lg sm:shadow-2xl md:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.25)] lg:shadow-[0_35px_60px_-15px_rgba(0,0,0,0.5)] rounded-md sm:rounded-lg">
            </div>

            <div class="relative z-20 -ml-4 sm:-ml-6 md:-ml-8 lg:-ml-12 transition-transform duration-500 hover:-translate-y-2">
                <img src="assets/image/books/Fundamentals of Biochemistry p1.png"
                    alt="Purpose Unlocked"
                    class="w-24 sm:w-32 md:w-40 lg:w-48 h-36 sm:h-48 md:h-60 lg:h-72 object-cover shadow-lg sm:shadow-xl md:shadow-2xl rounded-md sm:rounded-lg">
            </div>


        </div>
    </section>

    <section id="Book-Store" class="section-divider py-3 sm:py-4 md:py-5 lg:py-6 bg-white/30">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 md:px-8 lg:px-12 flex flex-wrap justify-between items-center gap-3 sm:gap-4 md:gap-5 lg:gap-6 opacity-40 grayscale">
            <img src="https://png.pngtree.com/png-vector/20260118/ourmid/pngtree-education-logo-with-graduation-cap-png-image_18518751.webp" class="h-12 sm:h-16 md:h-20 lg:h-24 w-auto" alt="Partner">
            <img src="https://t3.ftcdn.net/jpg/06/77/55/24/360_F_677552477_n4oAOK2rn5ZGf31QCigKrX38Mv2znhG9.jpg" class="h-12 sm:h-16 md:h-20 lg:h-24 xl:h-28 w-auto" alt="Partner">
            <img src="https://img.freepik.com/premium-vector/skull-with-wings-tattoo_810175-948.jpg?w=1480" class="h-12 sm:h-16 md:h-20 lg:h-24 xl:h-28 w-auto" alt="Partner">
            <img src="https://cdn-icons-png.flaticon.com/256/2708/2708780.png" class="h-8 sm:h-10 md:h-12 lg:h-14 w-auto" alt="Partner">
            <img src="https://static.vecteezy.com/system/resources/thumbnails/036/904/596/small/graduation-hat-flat-icon-education-symbol-class-of-sign-for-graphic-design-logo-website-social-media-mobile-app-ui-illustration-png.png" class="h-8 sm:h-10 md:h-12 lg:h-14 w-auto" alt="Partner">
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-3 sm:px-6 md:px-8 lg:px-12 xl:px-16 py-8 sm:py-12 md:py-16">
        <div class="text-center mb-8 sm:mb-12 md:mb-16 lg:mb-20 space-y-2 sm:space-y-3 md:space-y-4">
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl">Find Your Next Read</h2>
            <div class="max-w-2xl mx-auto relative group">
                <span class="absolute inset-y-0 left-0 pl-3 sm:pl-4 md:pl-6 flex items-center text-gray-400 group-focus-within:text-dark transition-colors text-sm sm:text-base md:text-lg">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="bookSearchInput" onkeyup="filterBooks()" placeholder="Search by title or author..."
                    class="w-full pl-10 sm:pl-12 md:pl-14 pr-4 sm:pr-6 py-3 sm:py-4 md:py-5 lg:py-6 bg-white border border-transparent rounded-full focus:ring-0 focus:border-gray-300 outline-none shadow-sm text-xs sm:text-sm md:text-base lg:text-lg transition-all">
            </div>
            <p id="searchFeedback" class="text-xs sm:text-sm md:text-base text-gray-400 tracking-wide uppercase"></p>
        </div>

        <div id="booksContainer" class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 lg:gap-8 xl:gap-10">
              <!-- Full Stack Web Development -->
            <div class="book-card group cursor-pointer">
                <a href="Full-Stack-Web-Development-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Full Stack Web Development p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Full Stack Web Development</h3>
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Unleashing Machine Learning: From Basics to Innovation</h3>
                              <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">S. Mahesh | V. R. Rejeenth | Jissin Kurien | Arathy Vijayan | Geethu Mohan</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Full-Stack-Web-Development-book.php"                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   "
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                        
                    </div>
                </a>
            </div>
                    <!-- Basic Electrical Engineering -->
            <div class="book-card group cursor-pointer">
                <a href="Basic-Electrical-Engineering-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Basic Electrical Engineering book p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Basic Electrical Engineering</h3>
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Unleashing Machine Learning: From Basics to Innovation</h3>
                              <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Gayathri Pedda | Yerramsetty Pavani</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Basic-Electrical-Engineering-book.php"                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   "
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                        
                    </div>
                </a>
            </div>    
        <!-- Probability and Statistical Analysis -->
            <div class="book-card group cursor-pointer">
                <a href="Probability-and-Statistical-Analysis-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Probability and Statistical Analysis p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Probability and Statistical Analysis</h3>
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Unleashing Machine Learning: From Basics to Innovation</h3>
                              <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. K. Sundareswari | Dr. S. Gomathi | Mrs. C. Krishnaveni | Mrs. P. Nirmala</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1688</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Probability-and-Statistical-Analysis-book.php"                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   "
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                        
                    </div>
                </a>
            </div>
            <!-- Unleashing Machine Learning: From Basics to Innovation -->
             <div class="book-card group cursor-pointer">
                    <a href="/Unleashing-Machine-Learning-From-Basics-Karthikeyan-book.php">
                        <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                            <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                                <img src="assets/image/books/Unleashing Machine Learning From Basics Karthikeyan p1.png" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                                </div>
                            </div>
                        </div>
                        <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                                    <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Unleashing Machine Learning: From Basics to Innovation</h3>
                                    <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. K. Karthikeyan  | Dr. A. Muthumari | Dr. P. Uma Maheswari </p>
                                <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                                <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                                    <a href="/Unleashing-Machine-Learning-From-Basics-Karthikeyan-book.php"
                                        class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                        Read More →
                                    </a>
                                </div>
                        </div>
                    </a>
                </div>
            <!-- Theoretical Foundations of Computation -->
               <div class="book-card group cursor-pointer">
                <a href="/Theoretical-Foundations-of-Computation-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Theoretical Foundations of Computation p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Theoretical Foundations of Computation</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. Kalpana Vivek Metre | Dr. Ranjana Prakash Dahake | Sunita Bhaskar Borse | Manjusha F. Gaikwad </p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1463</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Theoretical-Foundations-of-Computation-book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- The Journey That Built Me -->
            <div class="book-card group cursor-pointer">
                <a href="/The-Journey-That-Built-Me-Book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/The Journey That Built Me p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">The Journey That Built Me</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dhuthisha</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹788</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/The-Journey-That-Built-Me-Book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- A Comprehensive Guide to English Literature: History, Themes and Genres -->
                    <div class="book-card group cursor-pointer">
                <a href="/Comprehensive-Guide-to-English-Literature-Book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/A Comprehensive Guide to English p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">A Comprehensive Guide to English Literature: History, Themes and Genres</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Ms. K. Kayathri</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Comprehensive-Guide-to-English-Literature-Book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>

        
        <!-- Foundation of Quantum Computing -->
            <div class="book-card group cursor-pointer">
                <a href="/Foundation-of-Quantum-Computing-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Foundation of Quantum Computing p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Foundation of Quantum Computing</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. Banoth Ravi Kumar | MR. Guguloth ravinder | Mrs. Jyothi lavudya</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Foundation-of-Quantum-Computing-book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Foundation of E-Business -->
            <div class="book-card group cursor-pointer">
                <a href="/Foundation-of-E-Business-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Foundation of E-Business p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Foundation of E-Business</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. Jeena Raju | Prof. Nagaraj Naik | Prof. Aishwarya Aigod | Prof. Vaishnavi Bhat</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Foundation-of-E-Business-book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Macro Economics II : Theories and Applications -->
            <div class="book-card group cursor-pointer">
                <a href="/Macro-Economics-II-Theories-and-Applications-Book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Macro Economics II  Theories and Applications p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Macro Economics II : Theories and Applications</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. S. Prabakaran | Dr. T. Thailyalnayaki | Dr. R. Rajah | Dr. Madhura Bashini P J</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1336</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Macro-Economics-II-Theories-and-Applications-Book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Essentials of Internet of Things -->
            <div class="book-card group cursor-pointer">
                <a href="/Essentials-of-Internet-of-Things-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Essentials of Internet of Things p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Essentials of Internet of Things</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. Savitha M M | Dr. Chandini A G | Dr. Parvathi C | Vishala I L</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1448</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Essentials-of-Internet-of-Things-book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Big Data Analytics:Concepts,Tools,and Applications -->
            <div class="book-card group cursor-pointer">
                <a href="/Big-Data-Analytics-Concepts,Tools-and-Applications.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Big Data Analytics Concepts,Tools and Applications p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Big Data Analytics:Concepts,Tools,and Applications</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">V Shanmugasundaram | A.Gowtham</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1336</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Big-Data-Analytics-Concepts,Tools-and-Applications.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!--Development Economics -->
            <div class="book-card group cursor-pointer">
                <a href="/Development-Economics-Book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Development Economics p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Development Economics</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. A. Malliga | Dr. R. Anuradha | J. GAJALAKSHMI | R. Vijayalakshmi</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Development-Economics-Book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Cryptography and Network Security -->
            <div class="book-card group cursor-pointer">
                <a href="/Cryptography-and-Network-Security-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Cryptography and Network Security p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Cryptography and Network Security</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">M. Latha | Dr.S.Revathi | Mohammed Irfan SN</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1013</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Cryptography-and-Network-Security-book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Unleashing the Machine Learning: from basics to Innovation -->
            <div class="book-card group cursor-pointer">
                <a href="/Unleashing-the-Machine-Learning-Harshini-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Unleashing the Machine Learning From Basics to Innovation Mrs.M.Harshini p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Unleashing the Machine Learning: from basics to Innovation</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Mrs. M. Harshini | Mrs. Sravanthi Goalla | Mr. Kandukuri Venkatakrishna <br>Mrs. Patil Meenakshi | Mrs. Kunti Parameswari</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1013</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Unleashing-the-Machine-Learning-Harshini-book.php"
                                class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">
                                Read More →
                            </a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Mastering Machine Learning with Python: Hands-On Applications -->
            <div class="book-card group cursor-pointer">
                <a href="/Mastering-Machine-Learning-with-Python Hands-on-Applications-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Mastering Machine Learning with Python Hands on Applications p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Mastering Machine Learning with Python: Hands-On Applications</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. S. V. Vijay Kumar <br> Dr. S. V. Vijay Kumar</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Mastering-Machine-Learning-with-Python Hands-on-Applications-book.php" class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">Read More →</a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Unleashing the Machine Learning: from basics to Innovation -->
            <div class="book-card group cursor-pointer">
                <a href="/Unleashing-the-Machine-Learning-from-Basics-to-Innovation-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Unleashing the Machine Learning From Basics to Innovation p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Unleashing the Machine Learning: from basics to Innovation</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. A .Vanitha M. Mangaiyarkarasi <br>A. Prabha | S. Saranya Devi</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1013</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="Unleashing-the-Machine-Learning-from-Basics-to-Innovation-book.php" class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">Read More →</a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Corporate Taxation and Planning -->
            <div class="book-card group cursor-pointer">
                <a href="/Corporate-Taxation-and-Planning-book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Corporate Taxation and Planning p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Corporate Taxation and Planning</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr. Shilpa B S | Ms. Ameena Firdous .A <br>Mr. Deepak N C | Ms. Manjula B C</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Corporate-Taxation-and-Planning-book.php" class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">Read More →</a>
                        </div>
                    </div>
                </a>
            </div>
            <!-- Essentials of Artificial Intelligence -->
            <div class="book-card group cursor-pointer">
                <a href="/Essentials-of-Artificial-Intelligence-Book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Essentials of Artificial Intelligence p1.png" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Essentials of Artificial Intelligence</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Mrs.B.Rajalakshmi Rajapandi <br> Mr.Balaji Dharuman</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <!-- Action Button -->
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Essentials-of-Artificial-Intelligence-Book.php" class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">Read More →</a>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Fundamentals of Biochemistry -->
            <div class="book-card group cursor-pointer">
                <a href="/Fundamentals-of-Biochemistry-Book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Fundamentals of Biochemistry p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Fundamentals of Biochemistry</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Mr.K. Prasanna <br> Ms. R. Abinaya</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Fundamentals-of-Biochemistry-Book.php" class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">Read More →</a>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Advanced Design of Reinforced Concrete Structures -->
            <div class="book-card group cursor-pointer">
                <a href="/Advanced-Design-of-Reinforced-Concrete-Structures-Anujkumar-Book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Advanced Design of Reinforced Concrete Structures Anuj kumar p1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Advanced Design of Reinforced Concrete Structures</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Er.Anujkumar | Dr.AnkushKumar Dogra <br> Dr.Ajay Pratap | Dr.Ilyas Bhat</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Advanced-Design-of-Reinforced-Concrete-Structures-Anujkumar-Book.php" class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">Read More →</a>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Advanced Design of Reinforced Concrete Structures Riya Day -->
            <div class="book-card group cursor-pointer">
                <a href="/Advanced-Design-of-Reinforced-Concrete-Structures-Riya-Dey-Book.php">
                    <div class="bg-white p-2 sm:p-3 md:p-4 shadow-sm group-hover:shadow-lg md:group-hover:shadow-xl transition-all duration-300 transform group-hover:-translate-y-1 md:group-hover:-translate-y-2 relative">
                        <div class="aspect-[2/3] overflow-hidden bg-gray-100 relative">
                            <img src="assets/image/books/Advanced Design of Reinforced Concrete Structures Riya Dey P1.png" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-end justify-center pb-2 sm:pb-3 md:pb-4 opacity-0 group-hover:opacity-100">
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 md:mt-4 lg:mt-6 text-center space-y-1 sm:space-y-2 md:space-y-3">
                        <h3 class="book-title text-xs sm:text-sm md:text-base lg:text-lg font-semibold line-clamp-2">Advanced Design of Reinforced Concrete Structures</h3>
                        <p class="book-author text-[10px] sm:text-xs md:text-xs lg:text-xs text-gray-400 tracking-widest">Dr.Riya Dey | Chayan Biswas<br> Azharuddin Ahmed | Prama Naskar</p>
                        <p class="book-price text-xs sm:text-sm md:text-sm lg:text-base text-gray-800 font-bold">₹1126</p>
                        <div class="flex gap-2 sm:gap-3 pt-1 sm:pt-2 md:pt-3">
                            <a href="/Advanced-Design-of-Reinforced-Concrete-Structures-Riya-Dey-Book.php" class="flex-1 border border-gray-300 px-2 sm:px-3 md:px-4 py-1.5 sm:py-2 md:py-2.5 text-[8px] sm:text-[9px] md:text-xs lg:text-xs uppercase tracking-widest hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-colors rounded text-gray-700">Read More →</a>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div id="noResults" class="hidden text-center py-12 sm:py-16 md:py-20">
            <p class="serif text-lg sm:text-xl md:text-2xl lg:text-3xl text-gray-400 italic">No books found in our library.</p>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16 md:py-20 lg:py-24 xl:py-32 border-y border-gray-100">
        <div class="max-w-4xl mx-auto px-3 sm:px-6 md:px-8 lg:px-12 text-center space-y-4 sm:space-y-6 md:space-y-8">
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl">Subscribe To Our Newsletter</h2>
            <p class="text-gray-500 text-xs sm:text-sm md:text-base lg:text-lg">Get updates on new releases, patent services, and academic trends.</p>
            <form class="flex flex-col sm:flex-row gap-2 sm:gap-3 md:gap-4 max-w-xl mx-auto">
                <input type="email" placeholder="Your Email Address" class="flex-1 bg-gray-50 px-3 sm:px-6 py-2 sm:py-4 border border-gray-200 focus:outline-none focus:border-dark text-xs sm:text-sm md:text-base">
                <button class="bg-black text-white px-4 sm:px-8 py-2 sm:py-4 text-[10px] sm:text-xs md:text-sm lg:text-base uppercase tracking-widest hover:bg-gray-800 transition-colors whitespace-nowrap">Subscribe</button>
            </form>
        </div>
    </section>

    <?php require_once "Footer.php"; ?>

    <script>
        // Shopping Cart Logic
        let cart = JSON.parse(localStorage.getItem('bookCart')) || [];

        function addToCart(event) {
            event.preventDefault();
            event.stopPropagation();

            const card = event.target.closest('.book-card');
            const title = card.querySelector('.book-title').innerText;
            const author = card.querySelector('.book-author').innerText;
            const price = card.querySelector('.book-price').innerText;

            const book = {
                id: Date.now(),
                title,
                author,
                price: parseFloat(price.replace('₹', '').trim()),
                image: card.querySelector('img').src
            };
            cart.push(book);
            localStorage.setItem('bookCart', JSON.stringify(cart));
            updateCartCount();

            // Success feedback
            const btn = event.target.closest('.add-to-cart-btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check mr-2"></i>Added!';
            btn.classList.add('bg-green-600');
            btn.classList.remove('bg-black');

            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.classList.remove('bg-green-600');
                btn.classList.add('bg-black');
            }, 2000);
        }

        function updateCartCount() {
            const cartCountElements = document.querySelectorAll('#cartCount');
            cartCountElements.forEach(el => {
                el.textContent = cart.length;
            });
        }

        // Like functionality
        function toggleLike(event) {
            event.preventDefault();
            event.stopPropagation();

            const btn = event.target.closest('.like-btn');
            const icon = btn.querySelector('i');

            btn.classList.toggle('liked');
            icon.classList.toggle('far');
            icon.classList.toggle('fas');
        }

        // Share functionality
        function openShareMenu(event) {
            event.preventDefault();
            event.stopPropagation();

            const card = event.target.closest('.book-card');
            const title = card.querySelector('.book-title').innerText;
            const url = window.location.href;

            // Share options
            const shareText = `Check out "${title}" on DH Sparrow International Publishers`;

            const shareOptions = [{
                    name: 'Facebook',
                    icon: 'fab fa-facebook-f',
                    action: () => window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, 'facebook-share', 'width=600,height=400')
                },
                {
                    name: 'Twitter',
                    icon: 'fab fa-twitter',
                    action: () => window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(shareText)}&url=${encodeURIComponent(url)}`, 'twitter-share', 'width=600,height=400')
                },
                {
                    name: 'LinkedIn',
                    icon: 'fab fa-linkedin-in',
                    action: () => window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}`, 'linkedin-share', 'width=600,height=400')
                },
                {
                    name: 'WhatsApp',
                    icon: 'fab fa-whatsapp',
                    action: () => window.open(`https://api.whatsapp.com/send?text=${encodeURIComponent(shareText + ' ' + url)}`, 'whatsapp-share')
                }
            ];

            // Remove existing menu if any
            const existingMenu = document.querySelector('.share-menu');
            if (existingMenu) existingMenu.remove();

            // Create share menu
            const menu = document.createElement('div');
            menu.className = 'share-menu absolute bottom-16 right-0 bg-white shadow-lg rounded-lg p-3 z-50 flex flex-col gap-2';

            shareOptions.forEach(option => {
                const btn = document.createElement('button');
                btn.className = 'flex items-center gap-3 px-4 py-2 hover:bg-gray-100 rounded transition-colors text-sm';
                btn.innerHTML = `<i class="${option.icon}"></i> ${option.name}`;
                btn.onclick = (e) => {
                    e.preventDefault();
                    option.action();
                    menu.remove();
                };
                menu.appendChild(btn);
            });

            event.target.closest('.share-btn').parentElement.parentElement.appendChild(menu);
        }

        // Enhanced filtering logic
        function filterBooks() {
            let input = document.getElementById('bookSearchInput').value.toLowerCase();
            let cards = document.getElementsByClassName('book-card');
            let visibleCount = 0;

            Array.from(cards).forEach(card => {
                let title = card.querySelector('.book-title').innerText.toLowerCase();
                let author = card.querySelector('.book-author').innerText.toLowerCase();

                if (title.includes(input) || author.includes(input)) {
                    card.style.display = "block";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });

            document.getElementById('noResults').classList.toggle('hidden', visibleCount > 0);
            document.getElementById('searchFeedback').innerText = input === "" ? "" : `Found ${visibleCount} Results`;
        }

        // Initialize cart count on page load
        document.addEventListener('DOMContentLoaded', updateCartCount);
    </script>
</body>

</html>