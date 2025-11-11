<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <picture>
    <!-- Mobile view (max-width: 767px) with 4:5 aspect ratio -->
    <source srcset="images/OUR.webp" media="(max-width: 767px)">
    
    <!-- Default: Desktop full screen -->
    <img src="images/OUR.webp" alt="Contact Banner"
         class="block w-full md:w-screen md:h-screen object-cover aspect-[4/5] md:aspect-auto rounded-lg shadow-lg mx-auto">
</picture>
</body>
</html>

<?php include 'footer.php'; ?>