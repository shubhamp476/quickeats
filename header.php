<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oyes Brand</title>
    <!-- Tailwind CSS CDN (for quick setup) -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
</head>
<body class="font-sans">

    <header class="bg-blue-500 text-white relative">

<!-- Desktop Header (visible only on large screens) -->
<div class="hidden lg:flex items-end justify-between p-2 mb-0 mt-0">
            <!-- Left side -->
            <div class="flex  space-x-6 mr-5 ml-8 ">
                <a href="#"><img src="images/insta.png" alt="Instagram" class="h-6"></a>
                <a href="#"><img src="images/youtube.png" alt="Youtube" class="h-6"></a>
                <a href="#"><img src="images/twitter.png" alt="Twitter" class="h-6"></a>
            </div>

            
            <div class="flex items-end justify-center  ">
            <div class="flex space-x-4 ml-30">
                    <a href="index.php" class="hover:text-blue-300 text-base uppercase font-thin">Home</a>
                    <a href="ourstory.php" class="hover:text-blue-300 text-base uppercase font-thin ">Our Story</a>
                    <a href="/product.php" class="hover:text-blue-300 text-base uppercase font-thin">Products</a>
            </div>
            <!-- Center: Logo -->
             <div class="flex justify-center items-end flex-grow mx-auto">
                <a href="index.php">
                    <img src="images/logoo.png" alt="Oyes Brand" class="h-16 mx-16"> <!-- Adjust height as needed -->
                </a>
            </div>
            
            <div class="flex space-x-4 mr-8 items-end justify-end">
                    
                    <a href="contactus.php" class="hover:text-blue-300 text-base uppercase font-thin">Contact</a>
                    <a href="distributor/index.php" class="hover:text-blue-300 text-base uppercase font-thin">Distributor</a>
                    <a href="fanclub/index.php" class="hover:text-blue-300 text-base uppercase font-thin">Fanclub</a>
            </div>
            </div>

            <!-- Right side -->
            <div class="items-centre items-centre justify-centre mr-8">
                <a href="https://blinkit.com/s/?q=o%27yes" class="bg-red-700 rounded-full text-white text-sm uppercase py-2 px-4 rounded hover:bg-red-700 ">Shop Now</a>
            </div>
        </div>
        

<!-- Mobile Header (visible only on small screens) -->
        <div class="flex lg:hidden justify-between items-center px-4 py-3 relative z-20">
    
    <!-- Social Icons on Left -->
    <div class="flex space-x-2">
        <a href="#"><img src="images/insta.png" alt="Instagram" class="h-5 w-5"></a>
        <a href="#"><img src="images/youtube.png" alt="Youtube" class="h-5 w-5"></a>
        <a href="#"><img src="images/twitter.png" alt="Twitter" class="h-5 w-5"></a>
    </div>

    <!-- Centered Logo -->
    <div class="flex-grow flex justify-center">
        <a href="index.php">
            <img src="images/logoo.png" alt="Oyes Brand" class="h-10">
        </a>
    </div>

    <!-- Hamburger Menu -->
    <button id="menu-btn" class="focus:outline-none p-2">
        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>
</div>

        <!-- Mobile Menu Overlay -->
        <nav id="mobile-menu-overlay" class="hidden fixed inset-0 bg-blue-500 z-30 flex flex-col">
            
            <div class="flex justify-between items-center px-4 py-3 border-b border-blue-400">
                
                <!-- Logo in Overlay -->
                <div class="flex-grow flex justify-center">
                    <img src="images/logoo.png" alt="Oyes Brand" class="h-10">
                </div>
                <!-- Close Button -->
                <button id="close-menu-btn" class="focus:outline-none p-2">
                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation Links in Overlay -->
            <ul class="flex flex-col items-start px-8 mt-8 flex-grow overflow-y-auto">
                <li class="w-full">
                    <a href="index.php" class="block w-full text-2xl md:text-3xl font-extrabold py-3 border-b border-blue-400">Home</a>
                </li>
                <li class="w-full">
                    <a href="product.php" class="block w-full text-2xl md:text-3xl font-extrabold py-3 border-b border-blue-400">Products</a>
                </li>
                <li class="w-full">
                    <a href="ourstory.php" class="block w-full text-2xl md:text-3xl font-extrabold py-3 border-b border-blue-400">Our Story</a>
                </li>
                <li class="w-full">
                    <a href="fanclub/index.php" class="block w-full text-2xl md:text-3xl font-extrabold py-3 border-b border-blue-400">Fanclub</a>
                </li>
                <li class="w-full">
                    <a href="contactus.php" class="block w-full text-2xl md:text-3xl font-extrabold py-3">Contact Us</a> 
                </li>
                <li class="w-full">
                    <a href="distributor/index.php" class="block w-full text-2xl md:text-3xl font-extrabold py-3">Distributor</a> 
                </li>
            </ul>
        </nav>
    </header>

    

    <!-- JavaScript for menu toggle -->
    <script>

    document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('menu-btn');
    const closeMenuBtn = document.getElementById('close-menu-btn');
    const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');

    // Open mobile menu
    menuBtn.addEventListener('click', () => {
        mobileMenuOverlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; 
    });

    // Close mobile menu
    closeMenuBtn.addEventListener('click', () => {
        mobileMenuOverlay.classList.add('hidden');
        
        document.body.style.overflow = '';
    });
});

    </script>
</body>
</html>