<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Section</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f5f5f5;
            margin: 0;
        }
        .product-section {
            padding: 20px;
            height: 500px;
            color: white;
            
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100vw;
            padding-bottom: 50px;
        }
        .gradient-khatta { background: radial-gradient(circle, rgba(135, 206, 250, 0.8) 0%, rgba(5, 82, 146, 0.8) 100%); }
        .gradient-cocktail { background: radial-gradient(circle, rgba(202, 156, 171, 0.8) 0%, rgba(199, 21, 133, 0.8) 100%); }
        .gradient-chinese { background: radial-gradient(circle, rgba(231, 231, 168, 0.8) 0%, rgba(241, 210, 7, 0.8) 100%); }
        .gradient-hot-saucy { background: radial-gradient(circle, rgba(230, 162, 150, 0.8) 0%, rgba(133, 51, 21, 0.8) 100%); }
        .gradient-manchurian { background: radial-gradient(circle, rgba(223, 181, 151, 0.8) 0%, rgba(255, 86, 7, 0.8) 100%); }
        .gradient-talli-tamatar { background: radial-gradient(circle, rgba(217, 123, 123, 0.8) 0%, rgba(233, 7, 7, 0.8) 100%); }
        .gradient-tangy-pudina { background: radial-gradient(circle, rgba(165, 235, 165, 0.8) 0%, rgba(2, 161, 2, 0.8) 100%); }

        .carousel img { 
            transition: transform 0.4s ease-in-out; 
            width: 250px;
            transform: scale(1); 
            margin-top: 20px; 
        }
        .carousel img:hover {
            transform: scale(1.1); 
        }
        .carousel { 
            position: relative; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
        }
        .carousel button {
            position: absolute;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            top: 50%;
            transform: translateY(-50%);
        }
        .carousel .prev { left: -40px; }
        .carousel .next { right: -40px; }
    </style>
</head>
<body>

<div id="carousel-container"></div>

<script>
    const products = [
        { folder: 'khatta', title: 'Khatta Meetha', gradient: 'gradient-khatta' },
        { folder: 'cocktail', title: 'Cocktail', gradient: 'gradient-cocktail' },
        { folder: 'chinese', title: 'Chinese Tadka', gradient: 'gradient-chinese' },
        { folder: 'HotSausy', title: 'Hot and Saucy', gradient: 'gradient-hot-saucy' },
        { folder: 'manchurian', title: 'Manchurian', gradient: 'gradient-manchurian' },
        { folder: 'talli-tamatar', title: 'Talli Tamatar', gradient: 'gradient-talli-tamatar' },
        { folder: 'tangy-pudina', title: 'Tangy Pudina', gradient: 'gradient-tangy-pudina' }
    ];

    function createCarousel(product) {
        const carouselContainer = document.getElementById('carousel-container');
        const images = ['front.png', 'back.png', '1.png', '2.png', '3.png', '4.png', '5.png']
            .map(img => `images/${product.folder}/${img}`);

        let currentIndex = 0;

        const carousel = document.createElement('div');
        carousel.className = `${product.gradient} product-section`;
        carousel.innerHTML = `
            <section class="text-center py-12 text-white">
                <h2 class="text-3xl mt-4 text-center font-bold">${product.title}</h2>
                <hr class="w-16 mx-auto my-4 border-t-2 border-white">
                <p class="text-white mb-4">Experience the Noise-cancelling crunch of O'yes</p>
                <div class="carousel">
                    <button class="prev" onclick="changeImage('${product.folder}', -1)">&#60;</button>
                    <img id="${product.folder}-image" src="${images[0]}" alt="O'yes ${product.title}">
                    <button class="next" onclick="changeImage('${product.folder}', 1)">&#62;</button>
                </div>
            </section>
        `;
        carouselContainer.appendChild(carousel);

        window[`${product.folder}Images`] = images;
        window[`${product.folder}Index`] = currentIndex;
    }

    function changeImage(folder, direction) {
        const images = window[`${folder}Images`];
        let index = window[`${folder}Index`] + direction;

        if (index < 0) index = images.length - 1;
        if (index >= images.length) index = 0;

        window[`${folder}Index`] = index;
        document.getElementById(`${folder}-image`).src = images[index];
    }

    products.forEach(createCarousel);
</script>

</body>
</html>