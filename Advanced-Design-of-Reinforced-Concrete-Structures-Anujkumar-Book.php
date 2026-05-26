<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Advanced Design of Reinforced Concrete Structures - DH Sparrow International</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Tenor+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" href="assets/image/DH-Sparrow-rounde-logo.png" type="image/x-icon">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F9FA;
            color: #1a1a1a;
        }

        .serif-title {
            font-family: 'Tenor Sans', sans-serif;
            letter-spacing: 0.05em;
            line-height: 1.2;
        }

        .vertical-text {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 3px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d1d1d1;
            border-radius: 10px;
        }

        /* Image Preview Modal - fullscreen overlay */
        .image-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            animation: fadeIn 0.3s;
        }

        .image-modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .image-modal-content {
            position: relative;
            background: white;
            border-radius: 12px;
            max-width: 90%;
            max-height: 90%;
            overflow: hidden;
            animation: slideIn 0.3s;
        }

        .modal-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            max-height: 80vh;
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            z-index: 10;
            background: rgba(0, 0, 0, 0.5);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.3s;
        }

        .close-modal:hover {
            background: rgba(0, 0, 0, 0.8);
        }

        .nav-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 24px;
            color: white;
            cursor: pointer;
            background: rgba(0, 0, 0, 0.5);
            padding: 10px 15px;
            border-radius: 4px;
            transition: background 0.3s;
            user-select: none;
        }

        .nav-arrow:hover {
            background: rgba(0, 0, 0, 0.8);
        }

        .prev {
            left: 15px;
        }

        .next {
            right: 15px;
        }

        .page-indicator {
            position: absolute;
            bottom: 15px;
            right: 20px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        /* Popup modals (order & contact) */
        .popup-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1001;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease, visibility 0.3s;
        }

        .popup-modal.active {
            visibility: visible;
            opacity: 1;
        }

        .popup-overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        .popup-content {
            position: relative;
            background: white;
            width: 90%;
            max-width: 480px;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            z-index: 1002;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Thumbnail active state */
        .preview-thumbnail {
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }

        .preview-thumbnail.active {
            border-color: #000000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .preview-thumbnail:hover {
            transform: scale(1.05);
            border-color: #333;
        }

        .btn-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-[#F0F2F5] antialiased">

    <?php include 'navbar.php'; ?>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 pt-28">

        <!-- ======== BREADCRUMB NAVIGATION ======== -->
        <div class="mb-0  lg:mb-0 px-0 sm:px-2 md:px-2 lg:px-2 xl:px-10  lg:py-1 ">
            <nav class="flex items-center  text-xs sm:text-sm md:text-base lg:text-sm flex-wrap">
                <!-- Home / Index -->
                <a href="index.php" class="flex items-center gap-1 sm:gap-1.5 md:gap-2 lg:gap-1 text-blue-600 hover:text-blue-800 font-medium sm:font-semibold md:font-bold transition-all duration-300 hover:gap-2 sm:hover:gap-2.5 md:hover:gap-3 lg:hover:gap-3.5 group">
                    <i class="fas fa-home text-xs sm:text-sm md:text-base lg:text-sm xl:text-sm group-hover:scale-110 transition-transform"></i>
                    <span class="hidden sm:inline text-xs sm:text-xs md:text-xs lg:text-sm xl:text-sm font-semibold">Index</span>
                </a>

                <!-- Separator -->
                <span class="text-blue-300 text-lg sm:text-lg md:text-xl lg:text-2xl xl:text-3xl px-0.5 sm:px-1">/</span>

                <!-- Book Store -->
                <a href="Book-Store.php" class="flex items-center gap-1 sm:gap-1.5 md:gap-2 lg:gap-1 text-blue-600 hover:text-blue-800 font-medium sm:font-semibold md:font-bold transition-all duration-300 hover:gap-2 sm:hover:gap-2.5 md:hover:gap-3 lg:hover:gap-3.5 group">
                    <i class="fas fa-store text-xs sm:text-sm md:text-base lg:text-sm xl:text-sm group-hover:scale-110 transition-transform"></i>
                    <span class="hidden sm:inline text-xs sm:text-xs md:text-xs lg:text-sm xl:text-sm font-semibold">Book Store</span>
                </a>

                <!-- Separator -->
                <span class="text-blue-300 text-lg sm:text-lg md:text-xl lg:text-2xl xl:text-3xl px-0.5 sm:px-1">/</span>

                <!-- Current Book -->
                <span class="flex items-center gap-1 sm:gap-1.5 md:gap-2 lg:gap-1.5 text-gray-700 font-medium sm:font-semibold md:font-bold px-2 sm:px-2.5 md:px-3 lg:px-2 py-0.5 sm:py-1 md:py-1.5 lg:py-2  rounded-md    hover:shadow-md transition-shadow text-xs sm:text-xs md:text-sm lg:text-base xl:text-lg">
                    <i class="fas fa-book text-blue-600 text-xs sm:text-xs md:text-xs lg:text-sm xl:text-sm"></i>
                    <span class="hidden sm:inline text-sm font-semibold">Advanced Design of Reinforced Concrete Structures</span>
                    <span class="sm:hidden font-semibold text-xs">Current Book</span>
                </span>
            </nav>
        </div>

        <!-- ======== MAIN PRODUCT CARD ======== -->
        <div class="bg-white rounded-lg sm:rounded-xl md:rounded-2xl lg:rounded-3xl shadow-lg sm:shadow-xl md:shadow-2xl lg:shadow-2xl overflow-hidden hover:shadow-2xl lg:hover:shadow-3xl transition-shadow duration-300">
            <div class="flex flex-col-reverse lg:flex-row">

                <!-- LEFT COLUMN: Book details -->
                <div class="flex-1 p-3 sm:p-4 md:p-6 lg:p-10 xl:p-12">
                    <div class="flex items-start gap-4 sm:gap-6 md:gap-8 lg:gap-3">
                        <!-- Vertical category indicator (hidden on mobile) -->
                        <div class="hidden lg:block">
                            <span class="vertical-text text-[10px] sm:text-[11px] md:text-[12px] lg:text-[13px] xl:text-[14px] uppercase tracking-[0.4em] sm:tracking-[0.45em] md:tracking-[0.5em] lg:tracking-[0.55em] text-gray-400 font-bold">SCIENCE & TECH</span>
                        </div>
                        <div class=""></div>
                        <!-- Main content -->
                        <div class="flex-1">
                            <!-- Breadcrumb / Category -->
                            <div class="text-[10px] sm:text-[11px] md:text-[12px] lg:text-[13px] xl:text-[14px] uppercase tracking-[0.15em] sm:tracking-[0.18em] md:tracking-[0.2em] lg:tracking-[0.22em] font-semibold text-gray-400 mb-2 sm:mb-3 md:mb-4">BOOK</div>

                            <!-- Title -->
                            <h1 class="text-md sm:text-lg md:text-xl lg:text-xl xl:text-4xl serif-title font-semibold uppercase text-[#1a1a1a] mb-4 sm:mb-5 md:mb-6 lg:mb-8 leading-tight">
                                Advanced Design of Reinforced Concrete Structures
                            </h1>

                            <!-- Authors & Publisher -->
                            <div class="flex flex-col sm:flex-row flex-wrap gap-6 sm:gap-8 md:gap-10 lg:gap-12 mb-6 sm:mb-8 md:mb-10">
                                <div>
                                    <div class="text-[10px] sm:text-[11px] md:text-[12px] lg:text-[13px] uppercase font-semibold tracking-[0.15em] sm:tracking-[0.18em] md:tracking-[0.2em] text-gray-400 mb-1 sm:mb-2">Authors</div>
                                    <div class="font-semibold text-xs sm:text-sm md:text-sm lg:text-md">Er.Anujkumar <br> Dr.AnkushKumar Dogra <br> Dr.Ajay Pratap <br> Dr.Ilyas Bhat</div>
                                </div>
                                <div>
                                    <div class="text-[10px] sm:text-[11px] md:text-[12px] lg:text-[13px] uppercase font-semibold  tracking-[0.15em] sm:tracking-[0.18em] md:tracking-[0.2em] text-gray-400 mb-1 sm:mb-2">Publisher</div>
                                    <div class="font-semibold text-xs sm:text-sm md:text-sm lg:text-md">DH Sparrow International</div>
                                </div>
                            </div>
                            <div class="w-full space-y-3 sm:space-y-4 md:space-y-5">
                                <div class="flex justify-between py-2 sm:py-3 md:py-4 border-b border-gray-200">
                                    <span class="text-[9px] sm:text-[10px] md:text-[11px] lg:text-[12px] uppercase tracking-widest text-gray-400 font-semibold">ISBN</span>
                                    <span class="text-xs sm:text-sm md:text-sm lg:text-md font-semibold">978-81-996784-9-1</span>
                                </div>
                                <div class="flex justify-between py-2 sm:py-3 md:py-4 border-b border-gray-200">
                                    <span class="text-[9px] sm:text-[10px] md:text-[11px] lg:text-[12px] uppercase tracking-widest text-gray-400 font-semibold">Format</span>
                                    <span class="text-xs sm:text-sm md:text-sm lg:text-md font-semibold">Paperback</span>
                                </div>
                                <div class="flex justify-between py-2 sm:py-3 md:py-4 border-b border-gray-200">
                                    <span class="text-[9px] sm:text-[10px] md:text-[11px] lg:text-[12px] uppercase tracking-widest text-gray-400 font-semibold">Pages</span>
                                    <span class="text-xs sm:text-sm md:text-sm lg:text-lg font-semibold">242</span>
                                </div>
                                <div class="flex justify-between py-2 sm:py-3 md:py-4">
                                    <span class="text-[9px] sm:text-[10px] md:text-[11px] lg:text-[12px] uppercase tracking-widest text-gray-400 font-semibold">Price</span>
                                    <span class="text-xl sm:text-2xl md:text-xl lg:text-2xl serif-title font-semibold text-black">₹1126.00</span>
                                </div>
                            </div>

                            <!-- Summary -->
                            <div class="mb-6 sm:mb-8 md:mb-10">
                                <h3 class="text-[9px] sm:text-[10px] md:text-[11px] lg:text-[12px] uppercase tracking-[0.25em] sm:tracking-[0.27em] md:tracking-[0.3em] font-bold text-gray-400 mb-2 sm:mb-3">SUMMARY</h3>
                                <div class="max-h-32 sm:max-h-36 md:max-h-40 overflow-y-auto pr-2 custom-scrollbar text-gray-600 text-xs sm:text-sm md:text-base leading-relaxed">
                                    <p class="text-justify">Advanced Design of Reinforced Concrete Structures focuses on the analysis and design of complex reinforced concrete elements subjected to various loads and environmental conditions. It covers limit state design, shear and torsion, bond and anchorage, deflection control, and crack analysis. The subject also includes design of slabs, beams, columns, footings, retaining walls, and special structures using relevant codes. Emphasis is placed on structural safety, durability, serviceability, and modern construction practices.</p>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-3 sm:space-y-4 md:space-y-5">
                                <button onclick="toggleModal('orderModal')"
                                    class="w-full flex items-center justify-center gap-2 sm:gap-3 md:gap-4 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-2 sm:py-4 md:py-1 lg:py-2 px-1 sm:px-6 md:px-2 rounded-lg sm:rounded-xl md:rounded-2xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 text-xs sm:text-sm md:text-base lg:text-md">
                                    <i class="fab fa-whatsapp text-lg sm:text-xl md:text-2xl"></i>
                                    <span class="text-sm sm:text-base md:text-lg lg:text-xl">Order via WhatsApp</span>
                                    <i class="fas fa-arrow-right ml-auto text-sm sm:text-base"></i>
                                </button>

                                <div class="grid grid-cols-2 gap-3 sm:gap-4 md:gap-5">
                                    <button onclick="toggleModal('contactModal')"
                                        class="flex items-center justify-center gap-1 sm:gap-2 md:gap-3 bg-white text-gray-700 font-semibold border-2 border-blue-200 hover:border-blue-500 hover:text-blue-700 hover:bg-blue-50 py-2 sm:py-4 md:py-1 lg:py-2 px-3 sm:px-4 md:px-2 lg:px-2 rounded-lg sm:rounded-xl md:rounded-2xl transition-all duration-300 text-xs sm:text-sm md:text-base">
                                        <i class="fas fa-building text-blue-600 text-sm sm:text-base md:text-lg"></i>
                                        <span class="hidden sm:inline">Bulk / Institutional</span>
                                        <span class="sm:hidden text-xs">Bulk</span>
                                    </button>
                                    <button onclick="previewBook()"
                                        class="flex items-center justify-center gap-1 sm:gap-2 md:gap-3 bg-white text-gray-700 font-semibold border-2 border-gray-200 hover:border-purple-500 hover:text-purple-700 hover:bg-purple-50 py-2 sm:py-4 md:py-1 lg:py-2 px-3 sm:px-4 md:px-2 lg:px-2 rounded-lg sm:rounded-xl md:rounded-2xl transition-all duration-300 text-xs sm:text-sm md:text-base">
                                        <i class="fas fa-eye text-purple-600 text-sm sm:text-base md:text-lg"></i>
                                        <span class="hidden sm:inline">Preview Sample</span>
                                        <span class="sm:hidden text-xs">Preview</span>
                                    </button>
                                </div>
                            </div>

                            <!-- SM ONLY: Trust badges under action buttons -->
                            <div class="md:hidden mt-4 w-full pt-3 border-t border-gray-200">
                                <div class="flex flex-wrap items-center justify-center gap-2 text-center">
                                    <div class="flex items-center text-gray-600 text-xs">
                                        <i class="fas fa-lock text-green-500 mr-1 text-xs"></i>
                                        <span class="text-[10px] font-medium">Secure</span>
                                    </div>
                                    <div class="h-3 w-px bg-gray-300"></div>
                                    <div class="flex items-center text-gray-600 text-xs">
                                        <i class="fas fa-shield-alt text-blue-500 mr-1 text-xs"></i>
                                        <span class="text-[10px] font-medium">Genuine</span>
                                    </div>
                                    <div class="h-3 w-px bg-gray-300"></div>
                                    <div class="flex items-center text-gray-600 text-xs">
                                        <i class="fas fa-undo text-orange-500 mr-1 text-xs"></i>
                                        <span class="text-[10px] font-medium">Returns</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Cover & pricing -->
                <div class="lg:w-[420px] bg-gradient-to-br from-gray-50 to-white p-4 sm:p-6 md:p-8 lg:p-12 xl:p-14 flex flex-col items-center">
                    <!-- Book cover with 3D shadow effect -->
                    <div class="relative group mb-6 sm:mb-8 md:mb-10 lg:mb-12">
                        <div class="absolute inset-0 bg-black/5 blur-2xl sm:blur-3xl rounded-full scale-50 sm:scale-75 group-hover:scale-100 transition-transform duration-700"></div>
                        <img src="assets/image/books/Advanced Design of Reinforced Concrete Structures Anuj kumar p1.png"
                            alt="Advanced Design of Reinforced Concrete Structures cover"
                            class="w-40 sm:w-56 md:w-64 lg:w-72 xl:w-80 shadow-[10px_10px_30px_rgba(0,0,0,0.2)] sm:shadow-[15px_15px_40px_rgba(0,0,0,0.2)] md:shadow-[20px_20px_50px_rgba(0,0,0,0.2)] relative z-10 transition-all duration-500 group-hover:scale-[1.02] group-hover:shadow-[20px_20px_50px_rgba(0,0,0,0.25)] md:group-hover:shadow-[25px_25px_60px_rgba(0,0,0,0.25)] rounded-lg">
                    </div>

                    <!-- Trust badges (inline with right column) - Hidden on SM -->
                    <div class="hidden md:block mt-6 sm:mt-8 md:mt-5 lg:mt-12 w-full pt-4 sm:pt-5 md:pt-3 border-t border-gray-200">
                        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 md:gap-4 text-center">
                            <div class="flex items-center text-gray-600 text-xs sm:text-sm md:text-base">
                                <i class="fas fa-lock text-green-500 mr-1 sm:mr-2 text-xs sm:text-sm md:text-base"></i>
                                <span class="text-[10px] sm:text-xs md:text-sm font-medium hidden xs:inline">Secure CheckOut</span>
                                <span class="text-[10px] sm:hidden font-medium">Secure</span>
                            </div>
                            <div class="h-3 sm:h-4 w-px bg-gray-300 hidden sm:block"></div>
                            <div class="flex items-center text-gray-600 text-xs sm:text-sm md:text-base">
                                <i class="fas fa-shield-alt text-blue-500 mr-1 sm:mr-2 text-xs sm:text-sm md:text-base"></i>
                                <span class="text-[10px] sm:text-xs md:text-sm font-medium">100% Genuine</span>
                            </div>
                            <div class="h-3 sm:h-4 w-px bg-gray-300 hidden sm:block"></div>
                            <div class="flex items-center text-gray-600 text-xs sm:text-sm md:text-base">
                                <i class="fas fa-undo text-orange-500 mr-1 sm:mr-2 text-xs sm:text-sm md:text-base"></i>
                                <span class="text-[10px] sm:text-xs md:text-sm font-medium hidden sm:inline">Easy Returns</span>
                                <span class="text-[10px] sm:hidden font-medium">Returns</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick features (grid) - Hidden on SM -->
                    <div class="hidden md:grid mt-4 sm:mt-5 md:mt-3 lg:mt-8 w-full grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-2 sm:gap-2.5 md:gap-3 lg:gap-4">
                        <div class="text-center p-2 sm:p-3 md:p-2 bg-gray-100/80 rounded-md sm:rounded-lg">
                            <i class="fas fa-shipping-fast text-blue-600 text-lg sm:text-xl md:text-2xl mb-1 sm:mb-2"></i>
                            <p class="text-[9px] sm:text-[10px] md:text-xs lg:text-xs font-medium text-gray-700">Safe Shipping</p>
                        </div>
                        <div class="text-center p-2 sm:p-3 md:p-2 bg-gray-100/80 rounded-md sm:rounded-lg">
                            <i class="fas fa-headset text-green-600 text-lg sm:text-xl md:text-2xl mb-1 sm:mb-2"></i>
                            <p class="text-[9px] sm:text-[10px] md:text-xs lg:text-xs font-medium text-gray-700">24/7 Support</p>
                        </div>
                        <div class="text-center p-2 sm:p-3 md:p-2 bg-gray-100/80 rounded-md sm:rounded-lg">
                            <i class="fas fa-award text-yellow-600 text-lg sm:text-xl md:text-2xl mb-1 sm:mb-2"></i>
                            <p class="text-[9px] sm:text-[10px] md:text-xs lg:text-xs font-medium text-gray-700">Authentic</p>
                        </div>
                        <div class="text-center p-2 sm:p-3 md:p-2 bg-gray-100/80 rounded-md sm:rounded-lg">
                            <i class="fas fa-gift text-red-600 text-lg sm:text-xl md:text-2xl mb-1 sm:mb-2"></i>
                            <p class="text-[9px] sm:text-[10px] md:text-xs lg:text-xs font-medium text-gray-700">Bubble wrap</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======== PRODUCT DETAILS CARD ======== -->
        <div class="mt-8 sm:mt-10 md:mt-12 lg:mt-14 xl:mt-16 bg-white rounded-lg sm:rounded-xl md:rounded-2xl lg:rounded-3xl shadow-lg sm:shadow-xl md:shadow-2xl overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="p-4 sm:p-6 md:p-8 lg:p-10 xl:p-12">
                <h2 class="text-xl sm:text-2xl md:text-xl lg:text-2xl font-bold text-gray-900 serif-title mb-4 sm:mb-6 md:mb-8">Product Details</h2>
                <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 md:gap-x-12 md:gap-y-4 lg:gap-x-16 xl:gap-x-20">
                    <div class="space-y-2 sm:space-y-3 md:space-y-3">
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-base lg:text-sm">Publisher</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">DH Sparrow International</span>
                        </div>
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-xs lg:text-sm">Edition</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">1st Edition, 2026</span>
                        </div>
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-xs lg:text-sm">Binding</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">Paperback</span>
                        </div>
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-xs lg:text-sm">Language</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">English</span>
                        </div>
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-xs lg:text-sm">Pages</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">203</span>
                        </div>
                    </div>
                    <div class="space-y-2 sm:space-y-3 md:space-y-3">
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-xs lg:text-sm">ISBN-13</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">978-81-996784-9-1</span>
                        </div>
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-xs lg:text-sm">Item Weight</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">320 g</span>
                        </div>
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-xs lg:text-sm">Dimensions</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">7.0 x 9.4 inches</span>
                        </div>
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-xs lg:text-sm">Print Format</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">Single Color</span>
                        </div>
                        <div class="flex justify-between py-2 sm:py-3 md:py-3 border-b border-gray-100">
                            <span class="font-semibold text-gray-600 text-xs sm:text-sm md:text-xs lg:text-sm">Copyright</span>
                            <span class="text-xs sm:text-sm md:text-xs lg:text-sm text-gray-900">2026</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ======== IMAGE PREVIEW MODAL (fullscreen) ======== -->
    <div id="imageModal" class="image-modal">
        <div class="image-modal-content">
            <span class="close-modal" onclick="closeImageModal()">&times;</span>
            <img id="modalImage" src="" alt="Book page preview" class="modal-image">
            <div class="nav-arrow prev" onclick="changeImage(-1)">&#10094;</div>
            <div class="nav-arrow next" onclick="changeImage(1)">&#10095;</div>
            <div class="page-indicator">
                <span id="currentPage">1</span> / <span id="totalPages">2</span>
            </div>
        </div>
    </div>

    <!-- ======== ORDER VIA WHATSAPP MODAL ======== -->
    <div id="orderModal" class="popup-modal">
        <div class="popup-overlay" onclick="toggleModal('orderModal')"></div>
        <div class="popup-content text-xs sm:text-sm md:text-base lg:text-lg">
            <div class="bg-gray-50 px-4 sm:px-6 md:px-8 py-3 sm:py-4 md:py-5 border-b border-gray-100 flex justify-between items-center rounded-t-xl sm:rounded-t-2xl md:rounded-t-3xl">
                <h3 class="font-bold text-sm sm:text-base md:text-lg lg:text-xl text-gray-900">Confirm Order</h3>
                <button onclick="toggleModal('orderModal')" class="text-gray-500 hover:text-red-500 transition">
                    <i class="fas fa-times text-lg sm:text-xl md:text-2xl"></i>
                </button>
            </div>
            <div class="px-4 sm:px-6 md:px-8 py-4 sm:py-5 md:py-6 lg:py-8">
                <div class="flex items-center gap-3 sm:gap-4 md:gap-5 mb-4 sm:mb-5 md:mb-6 lg:mb-8 bg-blue-50 p-2 sm:p-3 md:p-4 rounded-lg">
                    <img src="assets/image/books/Advanced Design of Reinforced Concrete Structures Anuj kumar p1.png" alt="Book cover" class="w-12 sm:w-14 md:w-16 h-16 sm:h-20 md:h-24 object-cover rounded shadow-sm">
                    <div>
                        <p class="text-xs sm:text-sm md:text-base font-bold text-gray-800">Advanced Design of Reinforced Concrete Structures</p>
                        <p class="text-[11px] sm:text-xs md:text-sm text-gray-500">by Er.Anujkumar & Dr.AnkushKumar Dogra <br> Dr.Ajay Pratap & Dr.Ilyas Bhat</p>
                        <p class="text-sm sm:text-base md:text-lg font-bold text-green-700 mt-1">₹1126.00</p>
                    </div>
                </div>

                <form id="whatsappForm" onsubmit="sendToWhatsApp(event)">
                    <div class="mb-3 sm:mb-4 md:mb-5">
                        <label class="block text-gray-700 text-xs sm:text-sm md:text-base font-bold mb-1.5 sm:mb-2">Your Name</label>
                        <input type="text" id="custName" class="w-full px-3 sm:px-4 md:px-5 py-2 sm:py-3 md:py-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-xs sm:text-sm md:text-base" placeholder="Full name" required>
                    </div>
                    <div class="mb-3 sm:mb-4 md:mb-5">
                        <label class="block text-gray-700 text-xs sm:text-sm md:text-base font-bold mb-1.5 sm:mb-2">Delivery City / Pincode</label>
                        <input type="text" id="custLocation" class="w-full px-3 sm:px-4 md:px-5 py-2 sm:py-3 md:py-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-xs sm:text-sm md:text-base" placeholder="City and pincode" required>
                    </div>
                    <div class="mb-4 sm:mb-5 md:mb-6 lg:mb-8">
                        <label class="block text-gray-700 text-xs sm:text-sm md:text-base font-bold mb-1.5 sm:mb-2">Quantity</label>
                        <select id="custQty" class="w-full px-3 sm:px-4 md:px-5 py-2 sm:py-3 md:py-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white text-xs sm:text-sm md:text-base">
                            <option value="1">1 Copy</option>
                            <option value="2">2 Copies</option>
                            <option value="5">5 Copies</option>
                            <option value="10">10+ (Bulk)</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 sm:py-4 md:py-5 px-4 sm:px-6 md:px-8 rounded-lg sm:rounded-xl md:rounded-2xl shadow-md transition flex items-center justify-center gap-2 sm:gap-3 text-xs sm:text-sm md:text-base lg:text-lg">
                        <i class="fab fa-whatsapp text-base sm:text-lg md:text-xl"></i>
                        <span>Place Order on WhatsApp</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ======== INSTITUTIONAL / BULK INQUIRY MODAL ======== -->
    <div id="contactModal" class="popup-modal">
        <div class="popup-overlay" onclick="toggleModal('contactModal')"></div>
        <div class="popup-content text-center p-4 sm:p-6 md:p-8 lg:p-10">
            <div class="w-12 sm:w-14 md:w-16 lg:w-20 h-12 sm:h-14 md:h-16 lg:h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4 md:mb-5 lg:mb-6">
                <i class="fas fa-building text-lg sm:text-xl md:text-3xl lg:text-4xl"></i>
            </div>
            <h3 class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-bold text-gray-900 mb-1 sm:mb-2 md:mb-3">Institutional Inquiry</h3>
            <p class="text-gray-600 text-xs sm:text-sm md:text-base mb-6 sm:mb-8">For colleges, libraries, or bulk orders, contact our sales team directly.</p>

            <a href="tel:+91 8925835601" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 sm:py-4 md:py-5 px-4 sm:px-6 md:px-8 rounded-lg sm:rounded-xl md:rounded-2xl mb-3 sm:mb-4 transition shadow-md text-xs sm:text-sm md:text-base lg:text-lg">
                <i class="fas fa-phone mr-2"></i> Call Sales Team
            </a>
            <a href="mailto:textbookmanager@pencilbitz.com" class="block w-full border-2 border-gray-200 hover:border-blue-600 text-gray-700 hover:text-blue-700 font-bold py-3 sm:py-4 md:py-5 px-4 sm:px-6 md:px-8 rounded-lg sm:rounded-xl md:rounded-2xl transition mb-4 sm:mb-6 text-xs sm:text-sm md:text-base lg:text-lg">
                <i class="fas fa-envelope mr-2"></i> Send Email
            </a>
            <button onclick="toggleModal('contactModal')" class="text-xs sm:text-sm md:text-base text-gray-500 underline hover:text-gray-700 transition">
                Close
            </button>
        </div>
    </div>

    <script>
        // ========== GLOBAL MODAL TOGGLE (for order & contact) ==========
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.toggle('active');
            document.body.style.overflow = modal.classList.contains('active') ? 'hidden' : 'auto';
        }

        // ========== WHATSAPP ORDER ==========
        function sendToWhatsApp(e) {
            e.preventDefault();
            const phoneNumber = "918925835601"; // WhatsApp number with country code
            const name = document.getElementById('custName').value.trim();
            const location = document.getElementById('custLocation').value.trim();
            const qty = document.getElementById('custQty').value;
            const bookTitle = "Advanced Design of Reinforced Concrete Structures Anujkumar - DH Sparrow International";
            const price = "1126";

            let message = `New Order Request%0a`;
            message += `-----------------------%0a`;
            message += `Book: ${bookTitle}%0a`;
            message += `Price: ₹${price}%0a`;
            message += `Quantity: ${qty}%0a`;
            message += `-----------------------%0a`;
            message += `Name: ${name}%0a`;
            message += `Location: ${location}%0a`;
            message += `-----------------------%0a`;
            message += `Please confirm availability and payment.`;

            window.open(`https://wa.me/${phoneNumber}?text=${message}`, '_blank');
            toggleModal('orderModal');
        }

        // ========== IMAGE GALLERY (preview modal) ==========
        const bookPages = [
            'assets/image/books/Advanced Design of Reinforced Concrete Structures Anuj kumar p1.png',
            'assets/image/books/Advanced Design of Reinforced Concrete Structures Anuj kumar p2.png'
        ];
        let currentImageIndex = 0;

        function openImageModal(index) {
            currentImageIndex = Math.min(Math.max(index, 0), bookPages.length - 1);
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            const currentPageSpan = document.getElementById('currentPage');
            const totalPagesSpan = document.getElementById('totalPages');

            modalImg.src = bookPages[currentImageIndex];
            currentPageSpan.textContent = currentImageIndex + 1;
            totalPagesSpan.textContent = bookPages.length;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            updateThumbnailActiveState();
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function changeImage(direction) {
            currentImageIndex += direction;
            if (currentImageIndex < 0) currentImageIndex = 0;
            if (currentImageIndex >= bookPages.length) currentImageIndex = bookPages.length - 1;

            const modalImg = document.getElementById('modalImage');
            const currentPageSpan = document.getElementById('currentPage');
            modalImg.src = bookPages[currentImageIndex];
            currentPageSpan.textContent = currentImageIndex + 1;
            updateThumbnailActiveState();
        }

        function updateThumbnailActiveState() {
            const thumbnails = document.querySelectorAll('.preview-thumbnail');
            thumbnails.forEach((thumb, idx) => {
                if (idx === currentImageIndex) {
                    thumb.classList.add('active');
                } else {
                    thumb.classList.remove('active');
                }
            });
        }

        // Preview sample button
        function previewBook() {
            openImageModal(0);
        }

        // Keyboard navigation for image modal
        document.addEventListener('keydown', function(e) {
            const imgModal = document.getElementById('imageModal');
            if (imgModal.classList.contains('active')) {
                if (e.key === 'ArrowLeft') changeImage(-1);
                if (e.key === 'ArrowRight') changeImage(1);
                if (e.key === 'Escape') closeImageModal();
            }

            // Close popup modals with Escape
            if (e.key === 'Escape') {
                const activePopup = document.querySelector('.popup-modal.active');
                if (activePopup) toggleModal(activePopup.id);
            }
        });

        // Click outside image modal to close
        window.addEventListener('click', function(e) {
            const imgModal = document.getElementById('imageModal');
            if (e.target === imgModal) closeImageModal();
        });
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>