<!-- saved as affiliate-about-page.html -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About | Top Deals Review</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <style>
    :root {
      --primary: #FF9900;
      --secondary: #146EB4;
      --dark: #232F3E;
      --light: #F2F2F2;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f9f9;
    }

    .navbar {
      background: linear-gradient(135deg, var(--dark), var(--secondary));
    }

    .navbar-brand {
      font-weight: 700;
      color: white !important;
    }

    .hero-section {
      background: linear-gradient(rgba(35, 47, 62, 0.9), rgba(35, 47, 62, 0.9)),
        url('https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?auto=format&fit=crop&w=1350&q=80');
      background-size: cover;
      color: white;
      padding: 100px 0;
      text-align: center;
    }

    .hero-title {
      font-size: 3rem;
      font-weight: bold;
    }

    .section {
      padding: 60px 0;
    }

    .section-title {
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 30px;
      text-align: center;
      position: relative;
    }

    .section-title:after {
      content: '';
      position: absolute;
      width: 60px;
      height: 4px;
      background: var(--primary);
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
    }

    .product-item {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.03);
      margin-bottom: 20px;
    }

    .product-item a {
      color: var(--dark);
      font-weight: 600;
      text-decoration: none;
    }

    .product-item a:hover {
      text-decoration: underline;
      color: var(--primary);
    }

    .affiliate-disclosure {
      font-size: 0.875rem;
      color: #555;
      text-align: center;
      margin-top: 30px;
    }

    footer {
      background-color: var(--dark);
      color: white;
      padding: 40px 0;
    }

    footer a {
      color: #ccc;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" height="30" alt="Amazon" class="me-2">
        Top Deals Review
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero-section">
    <div class="container">
      <h1 class="hero-title">Discover Top Amazon Deals</h1>
      <p class="lead">Browse top-rated Amazon products handpicked just for you</p>
    </div>
  </section>

  <!-- About -->
  <section class="section">
    <div class="container">
      <h2 class="section-title">About Us</h2>
      <p class="text-center">Top Deals Review is a curated site to help shoppers find quality Amazon products. We independently research and recommend products we believe offer value, convenience, or reliability.</p>
    </div>
  </section>

  <!-- Product Categories -->
  <section class="section bg-light">
    <div class="container">
      <h2 class="section-title">Popular Picks</h2>
      <div class="row">
        <div class="col-md-4">
          <div class="product-item">
            <a href="https://www.amazon.com/dp/B09N1L4GRW?tag=yourtag-20" target="_blank" rel="nofollow sponsored">Noise Cancelling Headphones</a>
            <p class="text-muted">Top-rated headphones for travel and work-from-home setups.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="product-item">
            <a href="https://www.amazon.com/dp/B0B8K5G5X8?tag=yourtag-20" target="_blank" rel="nofollow sponsored">Smart Home Cameras</a>
            <p class="text-muted">Secure your home with budget-friendly smart surveillance options.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="product-item">
            <a href="https://www.amazon.com/dp/B07FZ8S74R?tag=yourtag-20" target="_blank" rel="nofollow sponsored">Echo Dot 5th Gen</a>
            <p class="text-muted">Voice assistant with smart home integration and Alexa support.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Affiliate Disclosure -->
  <div class="affiliate-disclosure container">
    <p>Disclosure: As an Amazon Associate, we earn from qualifying purchases.</p>
  </div>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h5>About Top Deals Review</h5>
          <p>We help online shoppers discover high-quality, highly rated Amazon products.</p>
        </div>
        <div class="col-md-6">
          <h5>Legal</h5>
          <p>This website is a participant in the Amazon Services LLC Associates Program, an affiliate advertising program designed to provide a means for sites to earn fees by linking to Amazon.com.</p>
        </div>
      </div>
      <hr class="my-3" />
      <p class="text-center small">© 2025 Top Deals Review. Not affiliated with Amazon.com, Inc.</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
