<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oyes Brand Carousel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
               .carousel-images picture {
            width: 100%;
            flex-shrink: 0; 
            aspect-ratio: 4 / 5; 
        }

        .carousel-images picture img {
            width: 100%;
            height: 100%;
            object-fit: contain; 
        }

        
        @media (min-width: 768px) {
            .carousel-images picture {
                height: 100%; 
                aspect-ratio: auto; 
                display: flex;
                justify-content: center;
                align-items: center;
                overflow: hidden;
            }

            .carousel-images picture img {
                object-fit: cover; 
            }
        }
    .gradient-bg {
        background: radial-gradient(circle, rgba(255,140,0,1) 0%, rgba(220,20,60,1) 100%);
    }
    .gradient-khatta {
        background: radial-gradient(circle, rgba(254, 255, 255, 0.8) 0%, rgba(2, 41, 73, 0.8) 100%);
    }
    .gradient-cocktail {
        background: radial-gradient(circle, rgba(255, 255, 255, 0.8) 0%, rgba(74, 10, 51, 0.8) 100%);
    }
    .gradient-chinese {
        background: radial-gradient(circle, rgba(255, 255, 255, 0.8) 0%, rgb(182, 158, 2) 100%);
    }
    .gradient-hot-saucy {
        background: radial-gradient(circle, rgb(255, 255, 255) 0%, rgba(143, 39, 2, 0.8) 100%);
    }
    .gradient-manchurian {
        background: radial-gradient(circle, rgb(255, 255, 255) 0%, rgba(97, 38, 11, 0.8) 100%);
    }
    .gradient-talli-tamatar {
        background: radial-gradient(circle, rgba(255, 255, 255, 0.8) 0%, rgba(105, 7, 7, 0.8) 100%);
    }
    .gradient-tangy-pudina {
        background: radial-gradient(circle, rgba(165, 235, 165, 0.8) 0%, rgba(2, 161, 2, 0.8) 100%);
    }
    </style>
</head>
<body class="bg-gray-100"> 
    
    
    <div class="relative overflow-hidden w-screen md:h-screen"> 
        <div class="carousel-images flex h-full transition-transform duration-500 ease-in-out">
            <picture>
                <source media="(max-width: 767px)" srcset="images/1.webp">
                <img src="images/image01.webp" alt="Brand Image 1">
            </picture>
            <picture>
                <source media="(max-width: 767px)" srcset="images/2.webp">
                <img src="images/image02.webp" alt="Brand Image 2">
            </picture>
            <picture>
                <source media="(max-width: 767px)" srcset="images/3.webp">
                <img src="images/image03.webp" alt="Brand Image 3">
            </picture>
        </div>
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 z-10">
            <span class="dot w-3 h-3 bg-white rounded-full cursor-pointer"></span>
            <span class="dot w-3 h-3 bg-gray-300 rounded-full cursor-pointer"></span>
            <span class="dot w-3 h-3 bg-gray-300 rounded-full cursor-pointer"></span>
        </div>
    </div>

<!-- Best Seller -->

    <div class="gradient-bg">
    <section class="container mx-auto text-center">
        
        <h1 class="text-4xl font-bold">Best Seller</h1>
        <p class="italic mb-8">"Delicious Puffs"</p>
        <div class="flex justify-center space-x-8 ">
            <img src="images/cocktail.webp" alt="O'yes" class="w-1/5 mx-4 transform transition-transform duration-300 ease-in-out hover:scale-110">
            <img src="images/chinese.webp" alt="O'yes" class="w-1/5 mx-4 transform transition-transform duration-300 ease-in-out hover:scale-110">
            <img src="images/khatta.webp" alt="O'yes" class="w-1/5 mx-4 transform transition-transform duration-300 ease-in-out hover:scale-110">
        </div>
        <p class="mt-8">O'yes! No Rulz is the perfect snack which will melt in your mouth with a burst of flavour. Make play time into No Rulz time with this finger-licking yummy treat.</p>
    </section>
</div>


<!-- Our Story Section -->
<section  style="background-color: #5a9c0d;"  class=" py-12 md:py-12 px-4 sm:px-6 lg:px-8">
    <div class="container mx-auto flex flex-col md:flex-row items-center md:items-start md:space-x-12">
        <!-- Image Column -->
        <div class="md:w-1/2 w-full mb-8 md:mb-0 flex justify-center">
            <img src="images/image04.webp" alt="Oyes Story Truck" class="w-full max-w-xl h-auto object-contain">
        </div>

        <!-- Text Column -->
        <div class="md:w-1/2 w-full text-white text-center md:text-left">
            <h2 class="text-5xl md:text-7xl font-extrabold  mt--4 leading-tight">OUR </h2>
            <h2 class="text-5xl md:text-7xl font-extrabold mb-4 text-green-200  leading-tight">STORY</h2>
            <p class="text-lg md:text-xl font-thin text-white mb-8 leading-relaxed opacity-90">
                We've been extra since the start. That's because our founder believed whole-heartedly in going the extra mile to bring 
                delicious, authentic foods out into the world. His vision first came to life in 1978 when he took to the road to sell simple, 
                high quality foods out of the back of his van.
            </p>
            <a href="ourstory.php" class="inline-block bg-yellow-400 hover:bg-yellow-500 text-white font-bold py-3 px-10 rounded-full transition duration-300 ease-in-out transform hover:scale-105">
                READ MORE
            </a>
        </div>
    </div>
</section>

<!-- Fanclub Section -->
<section  style="background-color: #8E2FA6"  class=" py-12 md:py-12 px-4 sm:px-6 lg:px-8">
    <div class="container mx-auto  flex flex-col md:flex-row items-center md:items-start md:space-x-12">
        

        <!-- Text Column -->
        <div class="md:w-1/2 w-full text-white text-center md:text-left">
            <h2 class="text-5xl md:text-7xl font-extrabold  mt--4 leading-tight">Fan </h2>
            <h2 class="text-5xl md:text-7xl font-extrabold mb-4 text-green-200  leading-tight">Club</h2>
            <p class="text-lg md:text-xl font-thin text-white mb-8 leading-relaxed opacity-90">
               Join the O'Yes Fanclub and get a chance to win amazing gift hampers!
Click a photo, share your excitement, and become a part of the O'Yes community.
Lucky fans will receive exclusive O'Yes merchandise and surprise gifts!
Don't miss out — this is your moment to shine with O’Yes.
Show your love and win big!
            </p>
            <a href="fanclub/index.php" class="inline-block bg-yellow-400 hover:bg-yellow-500 text-white font-bold py-3 px-10 rounded-full transition duration-300 ease-in-out transform hover:scale-105">
                Join Now
            </a>
        </div>

        <!-- Image Column -->
        <div class="md:w-1/2 w-full mb-8 md:mb-0 items-center mt-10 flex justify-center">
            <img src="images/fanclub.webp" alt="Oyes Story Truck" class="w-full max-w-xl h-auto object-contain">
        </div>
    </div>
</section>


<!-- Product Section -->
<section class="flex flex-col md:flex-row md:justify-around items-center">

    <!-- Cocktail -->
    <div class="gradient-cocktail w-full md:w-1/3">
        <section class="container mx-auto text-center py-12 text-white">
            <h2 class="text-2xl md:text-3xl mt-4 font-bold">Cocktail</h2>
            <hr class="w-16 mx-auto my-4 border-t-2 border-white">
            <div class="flex justify-center">
                <img src="images/cocktail.webp" alt="O'yes Cocktail" class="w-3/4 md:w-3/4 transform transition-transform duration-300 ease-in-out hover:scale-110">
            </div>
        </section>
    </div>

    <!-- Chinese Tadka -->
    <div class="gradient-chinese w-full md:w-1/3">
        <section class="container mx-auto text-center py-12 text-white">
            <h2 class="text-2xl md:text-3xl mt-4 font-bold">Chinese Tadka</h2>
            <hr class="w-16 mx-auto my-4 border-t-2 border-white">
            <div class="flex justify-center">
                <img src="images/chinese.webp" alt="O'yes Chinese Tadka" class="w-3/4 md:w-3/4 transform transition-transform duration-300 ease-in-out hover:scale-110">
            </div>
        </section>
    </div>

    <!-- Khatta Meetha -->
    <div class="gradient-khatta w-full md:w-1/3">
        <section class="container mx-auto text-center py-12 text-white">
            <h2 class="text-2xl md:text-3xl mt-4 font-bold">Khatta Meetha</h2>
            <hr class="w-16 mx-auto my-4 border-t-2 border-white">
            <div class="flex justify-center">
                <img src="images/khatta.webp" alt="O'yes Khatta Meetha" class="w-3/4 md:w-3/4 transform transition-transform duration-300 ease-in-out hover:scale-110">
            </div>
        </section>
    </div>

</section>

<!-- Product Section 2 -->
<section class="flex flex-col md:flex-row md:justify-around items-center">

    <!-- Hot and Sausy -->
    <div class="gradient-hot-saucy w-full md:w-1/3">
        <section class="container mx-auto text-center py-12 text-white">
            <h2 class="text-2xl md:text-3xl mt-4 font-bold">Hot and Sausy</h2>
            <hr class="w-16 mx-auto my-4 border-t-2 border-white">
            <div class="flex justify-center">
                <img src="images/hotsaucy.webp" alt="O'Yes Hot and Sausy" class="w-3/4 md:w-3/4 transform transition-transform duration-300 ease-in-out hover:scale-110">
            </div>
        </section>
    </div>

    <!-- Manchurian -->
    <div class="gradient-manchurian w-full md:w-1/3">
        <section class="container mx-auto text-center py-12 text-white">
            <h2 class="text-2xl md:text-3xl mt-4 font-bold">Manchurian</h2>
            <hr class="w-16 mx-auto my-4 border-t-2 border-white">
            <div class="flex justify-center">
                <img src="images/manchurian.webp" alt="O'Yes Manchurian" class="w-3/4 md:w-3/4 transform transition-transform duration-300 ease-in-out hover:scale-110">
            </div>
        </section>
    </div>

    <!-- Talli Tamatar -->
    <div class="gradient-talli-tamatar w-full md:w-1/3">
        <section class="container mx-auto text-center py-12 text-white">
            <h2 class="text-2xl md:text-3xl mt-4 font-bold">Talli Tamatar</h2>
            <hr class="w-16 mx-auto my-4 border-t-2 border-white">
            <div class="flex justify-center">
                <img src="images/tamatar.webp" alt="O'Yes Talli Tamatar" class="w-3/4 md:w-3/4 transform transition-transform duration-300 ease-in-out hover:scale-110">
            </div>
        </section>
    </div>

</section>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const carouselContainer = document.querySelector('.carousel-images');
        const originalImages = Array.from(document.querySelectorAll('.carousel-images picture'));
        const dots = document.querySelectorAll('.dot');
        const totalOriginalImages = originalImages.length;

        const lastClone = originalImages[totalOriginalImages - 1].cloneNode(true);
        carouselContainer.prepend(lastClone);

        const firstClone = originalImages[0].cloneNode(true);
        carouselContainer.appendChild(firstClone);

        let currentIndex = 1;

        carouselContainer.style.transition = 'none';
        carouselContainer.style.transform = `translateX(${-currentIndex * 100}%)`;
        carouselContainer.offsetHeight; 
        carouselContainer.style.transition = 'transform 0.5s ease-in-out';

        function updateDots(index) {
            let activeDotIndex = index - 1;
            if (index === 0) {
                activeDotIndex = totalOriginalImages - 1;
            } else if (index === totalOriginalImages + 1) {
                activeDotIndex = 0;
            }
            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-white', i === activeDotIndex);
                dot.classList.toggle('bg-gray-300', i !== activeDotIndex);
            });
        }

        function slideTo(index) {
            carouselContainer.style.transition = 'transform 0.5s ease-in-out';
            carouselContainer.style.transform = `translateX(${-index * 100}%)`;
            currentIndex = index;
            updateDots(currentIndex);
        }

        function nextImage() {
            slideTo(currentIndex + 1);
        }

        carouselContainer.addEventListener('transitionend', () => {
            if (currentIndex === 0) {
                carouselContainer.style.transition = 'none';
                currentIndex = totalOriginalImages;
                carouselContainer.style.transform = `translateX(${-currentIndex * 100}%)`;
            } else if (currentIndex === totalOriginalImages + 1) {
                carouselContainer.style.transition = 'none';
                currentIndex = 1;
                carouselContainer.style.transform = `translateX(${-currentIndex * 100}%)`;
            }
            carouselContainer.offsetHeight; 
            carouselContainer.style.transition = 'transform 0.5s ease-in-out';
        });

        updateDots(currentIndex);

        let autoSlide = setInterval(nextImage, 3000);

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                clearInterval(autoSlide);
                slideTo(index + 1);
                autoSlide = setInterval(nextImage, 3000);
            });
        });

         });
    </script>

</body>
</html>
<?php include 'footer.php'; ?>