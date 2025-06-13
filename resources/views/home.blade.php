<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>PrediQueue</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #fff;
      color: #333;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    header {
      background-color: white;
      border-bottom: 1px solid #ddd;
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 24px;
      flex-wrap: wrap;
    }

    .logo-link {
      text-decoration: none;
      font-size: 24px;
      font-weight: bold;
      color: #001F3F;
    }

    .services-box {
      background-color: #f9f9f9;
      padding: 10px 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .menu {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .menu > li {
      position: relative;
    }

    .menu > li > a {
      display: inline-block;
      padding: 10px;
      text-decoration: none;
      font-size: 16px;
      color: #001F3F;
      cursor: pointer;
      user-select: none;
    }

    .submenu {
      display: none;
      position: absolute;
      top: 100%;
      right: 0;
      background-color: white;
      border: 1px solid #ccc;
      border-radius: 4px;
      min-width: 160px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
      list-style: none;
      margin: 0;
      padding: 0;
      z-index: 100;
    }

    .submenu li a {
      display: block;
      padding: 10px 16px;
      text-decoration: none;
      color: #001F3F;
      transition: background-color 0.3s;
    }

    .submenu li a:hover {
      background-color: #f0f0f0;
    }

    .menu > li:hover .submenu {
      display: block;
    }

    main {
      padding: 80px 20px;
      text-align: center;
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('images/back.png') center/cover no-repeat;
      color: white;
    }

    main h1 {
      font-size: 42px;
      font-weight: bold;
      margin-bottom: 16px;
    }

    main p {
      font-size: 18px;
      max-width: 600px;
      margin: 0 auto 30px;
      line-height: 1.6;
    }

    .get-started-button {
      margin-top: 10px;
      background-color: yellow;
      color: black;
      padding: 16px 32px;
      font-size: 18px;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      transition: all 0.3s ease;
      cursor: pointer;
      display: inline-block;
      font-weight: 600;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .get-started-button:hover,
    .get-started-button:focus {
      background-color: #001F3F;
      color: white;
      transform: scale(1.05);
      box-shadow: 0 6px 12px rgba(0,31,63,0.6);
      outline: none;
    }

    #services {
      padding: 60px 20px 80px;
      background-color: #f4f4f4;
      text-align: center;
    }

    #services h2 {
      font-size: 34px;
      font-weight: bold;
      margin-bottom: 40px;
      color: #001F3F;
    }

    .service-cards {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 24px;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      width: 260px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      opacity: 0;
      transform: translateY(20px);
      cursor: default;
    }

    .card.visible {
      animation: fadeUp 0.6s ease forwards;
    }

    .card:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 12px 24px rgba(0,0,0,0.15);
      cursor: pointer;
    }

    .card i {
      font-size: 28px;
      color: gold;
      transition: color 0.3s ease;
    }

    .card:hover i {
      color: #ffd700cc; /* Slightly brighter gold */
    }

    .card h3 {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 20px;
      margin-top: 10px;
      color: #001F3F;
    }

    .card p {
      font-size: 15px;
      color: #555;
      margin-top: 8px;
      line-height: 1.4;
    }

    #how-it-works {
      background-color: #ffffff;
      padding: 60px 20px 80px;
      text-align: center;
    }

    #how-it-works h2 {
      font-size: 34px;
      color: #001F3F;
      margin-bottom: 40px;
    }

    .steps {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 24px;
    }

    .step {
      width: 220px;
      padding: 20px;
      background-color: #f4f4f4;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      opacity: 0;
      transform: translateY(20px);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: default;
    }

    .step.visible {
      animation: fadeUp 0.6s ease forwards;
    }

    .step:hover {
      transform: translateY(-6px) scale(1.02);
      box-shadow: 0 10px 20px rgba(0,0,0,0.12);
      cursor: pointer;
    }

    .step i {
      font-size: 26px;
      color: gold;
      margin-bottom: 12px;
      transition: color 0.3s ease;
    }

    .step:hover i {
      color: #ffd700cc;
    }

    .step h4 {
      font-size: 18px;
      color: #001F3F;
      margin-bottom: 8px;
    }

    .step p {
      font-size: 14px;
      color: #555;
      line-height: 1.4;
    }

    footer {
      background-color: #001F3F;
      color: white;
      text-align: center;
      padding: 20px 10px;
      font-size: 14px;
      user-select: none;
    }

    /* Animations */
    @keyframes fadeUp {
      0% {
        opacity: 0;
        transform: translateY(20px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
        padding: 16px;
      }

      .services-box {
        margin-top: 10px;
        width: 100%;
      }

      main h1 {
        font-size: 32px;
      }

      main p {
        font-size: 16px;
        max-width: 100%;
      }

      .card, .step {
        width: 100%;
        max-width: 360px;
      }

      .service-cards, .steps {
        flex-direction: column;
        align-items: center;
      }
    }

    @media (max-width: 480px) {
      .get-started-button {
        width: 100%;
        text-align: center;
      }

      .submenu {
        position: static;
        box-shadow: none;
        border: none;
      }
    }
  </style>
</head>
<body>

  <header>
    <nav>
      <a href="{{ route('home') }}" class="logo-link">PrediQueue</a>
      <div class="services-box">
        <ul class="menu">
          <li>
            <a href="#services">Services ▾</a>
            <ul class="submenu">
              <li><a href="{{ route('services') }}">Cashier</a></li>
              <li><a href="{{ route('services') }}">Registrar</a></li>
              <li><a href="{{ route('services') }}">Admission</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <main>
    <h1>Welcome to PrediQueue</h1>
    <p>
      PrediQueue is queue management system designed to streamline service flow in National Teachers College. 
      It reduces wait times, enhances customer experience, and improves operational efficiency. 
      Whether you're visiting the cashier, registrar, or admissions, PrediQueue helps ensure your time is well spent.
    </p>
    <div class="cta">
      <a href="{{ route('services') }}" class="get-started-button">Get Queue Number</a>
    </div>
  </main>

  <section id="services">
    <h2>Our Services</h2>
    <div class="service-cards">
      <div class="card" id="cashier">
        <h3><i class="fas fa-money-bill-wave"></i>Cashier</h3>
        <p>Efficient, fast transaction processing and queue tracking for all payments.</p>
      </div>
      <div class="card" id="registrar">
        <h3><i class="fas fa-file-alt"></i>Registrar</h3>
        <p>Organized records and appointment scheduling to simplify registrar visits.</p>
      </div>
      <div class="card" id="admission">
        <h3><i class="fas fa-user-graduate"></i>Admission</h3>
        <p>Quick and structured processing for student admissions and forms.</p>
      </div>
    </div>
  </section>

  <section id="how-it-works">
    <h2>How It Works</h2>
    <div class="steps">
      <div class="step">
        <i class="fas fa-hand-pointer"></i>
        <h4>Select Service</h4>
        <p>Choose the service you want to access (e.g., cashier, registrar).</p>
      </div>
      <div class="step">
        <i class="fas fa-ticket-alt"></i>
        <h4>Get Your Ticket</h4>
        <p>Receive a virtual or printed ticket with your queue number.</p>
      </div>
      <div class="step">
        <i class="fas fa-clock"></i>
        <h4>Wait for Turn</h4>
        <p>Relax while PrediQueue notifies you when it's your turn.</p>
      </div>
    </div>
  </section>

  <footer>
    &copy; 2025 PrediQueue. All rights reserved.
  </footer>

  <script>
    // IntersectionObserver for fade-up animation on scroll
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, { threshold: 0.3 });

    document.querySelectorAll('.card, .step').forEach(el => {
      observer.observe(el);
    });
  </script>

</body>
</html>
