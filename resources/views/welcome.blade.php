<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Showcase</title>
  <style>
    body {
      background-color: #fff5f8;
      font-family: 'Georgia', serif;
      margin: 0;
      padding: 20px;
      color: #a86b6b;
    }

    h1 {
      font-size: 2rem;
      margin-bottom: 10px;
      text-align: center;
    }

    p {
      margin-bottom: 30px;
      color: #b57c7c;
      text-align: center;
    }

    .logo {
  text-align: center;
  animation: float 3s ease-in-out infinite;
}

.logo video {
  width: 180px;
  max-width: 60vw;
  border-radius: 10px; /* Optional, add border radius to video if you want */
}

@keyframes float {
  0% {
    transform: translatey(0px);
  }
  50% {
    transform: translatey(-10px);
  }
  100% {
    transform: translatey(0px);
  }
}


    .category-wrapper {
      display: flex;
      flex-direction: column;
      gap: 40px;
    }

    .category {
      width: 100%;
    }

    .category h2 {
      font-size: 1.5rem;
      margin-bottom: 20px;
      text-align: left;
      padding-left: 10px;
    }

    .product-row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: flex-start;
    }

    .product {
      width: calc(20% - 16px);
      background: white;
      padding: 15px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      flex-grow: 1;
      transition: transform 0.3s ease; /* Efek zoom saat hover */
    }

    .product:hover {
      transform: scale(1.05); /* Efek zoom saat hover */
    }

    .product img {
      width: 100%;
      aspect-ratio: 4 / 3;
      object-fit: contain;
      border-radius: 10px;
      transition: transform 0.3s ease-in-out; /* Animasi gambar */
    }

    .product:hover img {
      transform: scale(1.1); /* Membesarkan gambar saat hover */
    }

    .contact-links {
      margin-top: 60px;
      text-align: center;
    }

    .contact-links a {
      display: inline-block;
      margin: 8px;
      padding: 10px 20px;
      border: 2px solid #d9a7a7;
      border-radius: 30px;
      text-decoration: none;
      color: #a86b6b;
      font-weight: bold;
      transition: background 0.3s;
    }

    .contact-links a:hover {
      background: #f9d5d5;
    }

    @media (max-width: 1024px) {
      .product {
        width: calc(33.333% - 14px);
      }
    }

    @media (max-width: 768px) {
      .product {
        width: calc(50% - 12px);
      }
      .logo img {
        width: 50vw;
      }
    }

    @media (max-width: 480px) {
      .product {
        width: 100%;
      }
    }

    /* Animasi fade-in saat scroll */
    .product.hidden {
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s ease;
    }

    .product.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body>
  <div class="logo">
  <video src="img/logo.mp4" alt="Logo" autoplay loop muted></video>
</div>

  <h1>Our Several Product Collection</h1>
  <p>Take a look at our lovely products below</p>

  <div class="contact-links">
    <p>If you’re interested to purchase, contact us here:</p>
    <a href="https://wa.me/6281234567890" target="_blank">WhatsApp</a>
    <a href="https://instagram.com/yourhandle" target="_blank">Instagram</a>
    <a href="https://www.tiktok.com/@yourhandle" target="_blank">TikTok</a>
  </div>

  <div class="category-wrapper">
    <!-- Cute -->
    <div class="category">
      <h2>Cute</h2>
      <div class="product-row">
        <div class="product">
          <img src="img/cute.png" alt="Cute Product">
        </div>
        <div class="product">
          <img src="img/cute1.png" alt="Cute Product">
        </div>
        <div class="product">
          <img src="img/cute2.png" alt="Cute Product">
        </div>
        <div class="product">
          <img src="img/cute3.png" alt="Cute Product">
        </div>
      </div>
    </div>

    <!-- Vintage -->
    <div class="category">
      <h2>Vintage</h2>
      <div class="product-row">
        <div class="product">
          <img src="img/vintage.png" alt="Vintage Product">
        </div>
        <div class="product">
          <img src="img/vintage1.png" alt="Vintage Product">
        </div>
        <div class="product">
          <img src="img/vintage2.png" alt="Vintage Product">
        </div>
        <div class="product">
          <img src="img/vintage3.png" alt="Vintage Product">
        </div>
      </div>
    </div>

    <!-- Casual -->
    <div class="category">
      <h2>Casual</h2>
      <div class="product-row">
        <div class="product">
          <img src="img/casual1.png" alt="Casual Product">
        </div>
        <div class="product">
          <img src="img/casual2.png" alt="Casual Product">
        </div>
        <div class="product">
          <img src="img/casual3.png" alt="Casual Product">
        </div>
        <div class="product">
          <img src="img/casual4.png" alt="Casual Product">
        </div>
      </div>
    </div>
  </div>

  <script>
    // Fade-in animation on scroll
    const products = document.querySelectorAll('.product');

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('show');
        }
      });
    }, {
      threshold: 0.1
    });

    products.forEach(product => {
      product.classList.add('hidden');
      observer.observe(product);
    });

    // Smooth scroll to top on load
    window.onload = () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    };
  </script>
</body>
</html>
