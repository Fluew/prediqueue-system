<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Select a Service</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: white;
      color: #001f3f; /* Navy blue text */
      min-height: 100vh;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #001f3f; /* Navy blue */
      padding: 15px 30px;
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .logo-link {
      color: white;
      text-decoration: none;
      font-weight: 700;
      font-size: 1.5rem;
    }
    .btn-back-home {
      background-color: #ffd700; /* Gold */
      color: #001f3f;
      border: none;
      padding: 8px 18px;
      font-weight: 600;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease, color 0.3s ease;
      font-size: 1rem;
      text-decoration: none;
      display: inline-block;
    }
    .btn-back-home:hover,
    .btn-back-home:focus {
      background-color: #e6c200;
      color: #000b00;
      text-decoration: none;
      outline: none;
    }
    .container {
      max-width: 600px;
      width: 100%;
      text-align: center;
      padding: 60px 20px 40px; /* top padding to avoid header */
      margin: auto;
    }
    .service-card {
      cursor: pointer;
      transition: transform 0.2s ease, background-color 0.2s ease;
      border-radius: 0.75rem;
      padding: 1.5rem 0;       /* reduced from 2.5rem */
      margin-bottom: 1rem;
      font-weight: 600;
      font-size: 1.2rem;       /* reduced from 1.5rem */
      background-color: #001f3f; /* Navy blue */
      color: white;
      user-select: none;
      text-decoration: none;
      display: block;
    }
    .service-card:hover {
      background-color: #003366;
      transform: scale(1.05);
      color: #ffd700;
    }
    /* How it works card */
    .how-it-works {
      max-width: 400px;
      margin: 2rem auto;
      padding: 1.5rem;
      border-radius: 0.75rem;
      background-color: #f8f9fa;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .how-it-works h2 {
      margin-bottom: 1rem;
      font-weight: 600;
    }

    .steps {
      display: flex;
      justify-content: center;
      gap: 2rem;   /* space between steps */
      font-size: 0.9rem;
      color: #333;
      margin-top: 0;
      flex-wrap: nowrap;  /* keep on one line */
    }

    .steps span {
      display: inline-block;
    }
  </style>
</head>
<body>
  <header>
    <a href="{{ route('home') }}" class="logo-link">PrediQueue</a>
    <a href="{{ route('home') }}" class="btn-back-home" role="button">Back to Home</a>
  </header>

  <div class="container">
    <h1 class="mb-4">Select a Service</h1>
    <p class="mb-4">Please choose the service you want to access:</p>

    @foreach($services as $service)
    <a href="{{ route('ticket') }}?service={{ urlencode($service->name) }}" class="service-card" data-service="{{ $service->name }}">{{ $service->name }}</a>
    @endforeach

    <div class="how-it-works">
      <h4>How it works</h4>
      <div class="steps">
        <span>1. Select a Service</span>
        <span>2. Get Ticket</span>
        <span>3. Wait for your turn</span>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 