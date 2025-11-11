<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Cards (Same Fixed Size)</title>
    <!-- Tailwind CSS CDN (for demonstration) -->
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

</head>
<body style="background-color: #f472b6;" class="min-h-screen py-10">
    
    <picture>
        <!-- Mobile view (max-width: 767px) with 4:5 aspect ratio -->
        <source srcset="images/contact1.webp" media="(max-width: 767px)">
        
        <!-- Default: Desktop full screen -->
        <img src="images/contact.webp" alt="Contact Banner"
            class="block w-full md:w-screen md:h-screen object-cover aspect-[4/5] md:aspect-auto rounded-lg shadow-lg mx-auto">
    </picture>

    <div class="flex flex-col md:flex-row items-center justify-center gap-8 mt-14 mb-14 px-4">
        <!-- CALL US Card -->
        <div class="bg-gray-300 rounded-xl shadow-lg text-blue-900 p-6 md:p-12 w-full max-w-xs md:max-w-none md:w-80 h-96 text-center flex flex-col justify-between mb-8 md:mb-0">
            <div class="flex-shrink-0">
                <div class="bg-gray-300 rounded-full w-16 h-16 flex items-center justify-center mx-auto">
                    <!-- Phone Icon -->
                    <img src="images/call.png" alt="Email Icon" class="h-8 w-8">
                </div>
                <h3 class="text-xl font-bold mt-4 text-blue-600">CALL US</h3>
            </div>

            <div class="flex-grow flex flex-col justify-center items-center py-4">
                <p class="text-blue-500 font-thin mb-2">1-800-438-1880</p>
                <p class="font-thin mb-2">Monday to Saturday</p>
                <p class="font-thin">9:00am to 6:00pm</p>
            </div>

            <div class="flex-shrink-0"> 
                <a href="tel:18004381880" class="inline-block bg-blue-600 text-white py-2 px-10 rounded transition duration-300 ease-in-out hover:bg-blue-700">
                    CALL NOW
                </a>
            </div>
        </div>
        <!-- EMAIL US Card -->
        <div class="bg-gray-300 rounded-xl shadow-lg text-blue-900 p-6 md:p-12 w-full max-w-xs md:max-w-none md:w-80 h-96 text-center flex flex-col justify-between mb-8 md:mb-0">
            <div class="flex-shrink-0">
                <div class="bg-gray-300 rounded-full w-16 h-16 flex items-center justify-center mx-auto">
                    <!-- Email Icon -->
                    <img src="images/email.png" alt="Email Icon" class="h-8 w-8">
                </div>
                <h3 class="text-xl font-bold mt-4 text-blue-600">EMAIL US</h3>
            </div>

            <!-- This div takes up the remaining middle space and centers its content vertically -->
            <div class="flex-grow flex flex-col justify-center items-center py-4">
                <p class="text-blue-500 font-thin">If you have a question or feedback, we'd love to hear it.</p>
            </div>

            <div class="flex-shrink-0"> <!-- Button section -->
                <a href="mailto:example@example.com" class="inline-block bg-blue-600 text-white py-2 px-10 rounded transition duration-300 ease-in-out hover:bg-blue-700">
                    SEND AN EMAIL
                </a>
            </div>
        </div>
        <!-- MEDIA CONTACT Card -->
        <div class="bg-gray-300 rounded-xl shadow-lg text-blue-900 p-6 md:p-12 w-full max-w-xs md:max-w-none md:w-80 h-96 text-center flex flex-col justify-between">
            <div class="flex-shrink-0">
                <div class="bg-gray-300 rounded-full w-16 h-16 flex items-center justify-center mx-auto">
                    <!-- Location Icon -->
                    <img src="images/location.png" alt="Location Icon" class="h-8 w-8">
                </div>
                <h3 class="text-xl font-bold mt-4 text-blue-600">WRITE US</h3>
            </div>

            <div class="flex-grow flex flex-col justify-center items-center py-4">
                <p class="text-blue-500 font-thin">Looking for our Address ?</p>
            </div>

            <div class="flex-shrink-0"> 
                <a href="#" class="inline-block bg-blue-600 text-white py-2 px-12 rounded transition duration-300 ease-in-out hover:bg-blue-700">
                    CLICK HERE
                </a>
            </div>
        </div>
    </div>
    <a href="https://wa.me/917404733594" target="_blank" style="position: fixed; bottom: 20px; right: 20px; z-index: 100;">
    <img src="images/whatsapp.png" alt="WhatsApp Chat" style="width: 50px; height: 50px; border-radius: 50%;">
</a>
</body>
</html>
<?php include 'footer.php'; ?>