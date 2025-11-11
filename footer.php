<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer - Kettle Brand</title>
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- You can add any custom CSS styles here if needed -->
    <style>
        /* Optional: If you need to ensure the footer sticks to the bottom on short content pages */
        /* body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        footer {
            margin-top: auto;
        } */
    </style>
</head>
<body>

    <!-- This is where your main page content (header, sections, etc.) would go -->
    <!-- For demonstration, I'm just putting the footer here. -->
    <!-- In a real setup, this file (footer.php) would be included at the end of your main page files. -->


    <footer class="text-white text-center">

        <!-- Section 1: Social Media Icons (Dark Blue) -->
        <div class="bg-blue-800 py-4">
            <div class="container mx-auto flex justify-center space-x-6">
                <a href="#" target="_blank" rel="noopener noreferrer">
                    <img src="images/insta.png" alt="Instagram" class="h-8">
                </a>
                <a href="#" target="_blank" rel="noopener noreferrer">
                    <img src="images/youtube.png" alt="TikTok" class="h-8">
                </a>
            </div>
        </div>

        <!-- Section 2: Main Footer Content (Light Blue - Logo & Main Links) -->
        <div class="bg-blue-500 py-10 md:py-14 px-4">
            <div class="container mx-auto flex flex-col items-center">
                <!-- Logo -->
                <div class="mb-4">
                    <img src="images/logoo.png" alt="O'Yes" class="h-24 md:h-32 object-contain">
                </div>

                <!-- Main Navigation Links -->
                <div class="flex flex-col md:flex-row md:space-x-8 space-y-2 md:space-y-0 text-xs md:text-base font-thin uppercase">
                    <a href="product.php" class="hover:text-blue-200">Products</a>
                    <a href="#" class="hover:text-blue-200">Customer Care</a>
                    <a href="#" class="hover:text-blue-200">Corporate Site</a>
                    <a href="#" class="hover:text-blue-200">Where to Buy</a>
                </div>
            </div>
        </div>

        <!-- Section 3: Legal/Policy Links (Purple) -->
        <div style="background-color:rgb(169, 5, 184);" class=" py-3 px-4">
            <div class="container mx-auto flex flex-col md:flex-row justify-center items-center text-[2px] md:text-xs font-thin text-gray-200 uppercase space-y-2 md:space-y-0 md:divide-x md:divide-gray-400">
        <a href="product.php" class="md:px-4 hover:text-white">Privacy Policy</a>
        <a href="#" class="md:px-4 hover:text-white">Terms of Use</a>
        <a href="#" class="md:px-4 hover:text-white">Interest Based Ads</a>
        <a href="#" class="md:px-4 hover:text-white">Cookie Settings </a>
    </div>
        </div>

        <!-- Section 4: Copyright Info (Yellow) -->
        <div class="bg-yellow-400 py-6 px-4 text-black">
            <div style="font-size: 10px;" class="container mx-auto text-xs  text-[0.325rem] font-thin">
                <p>&copy; 2025 KETTLE BRAND. ALL RIGHTS RESERVED.</p>
                <p><a href="fanclub/admin/admin.php" >FOR </a> SCREEN READER PROBLEMS WITH THIS WEBSITE, PLEASE CALL 1-844-995-5545.</p>
            </div>
        </div>

    </footer>

    

</body>
</html>