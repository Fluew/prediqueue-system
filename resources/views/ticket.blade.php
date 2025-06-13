<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Print Queue Ticket - PrediQueue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: white;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #001f3f; /* navy blue */
      padding: 0.75rem 1.5rem;
      box-shadow: 0 2px 4px rgb(0 0 0 / 0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo-link {
      font-weight: 700;
      font-size: 1.5rem;
      color: white;
      text-decoration: none;
    }
    nav .btn-yellow {
      background-color: #ffc107;
      color: #001f3f; /* navy text for contrast */
      border: none;
      padding: 0.4rem 1.2rem;
      border-radius: 5px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
      text-decoration: none;
      display: inline-block;
      text-align: center;
    }
    nav .btn-yellow:hover,
    nav .btn-yellow:focus {
      background-color: #e6ac00;
      color: #001f3f;
      text-decoration: none;
      outline: none;
    }
    main {
      max-width: 420px;
      margin: 3rem auto;
      padding: 0 1rem;
      text-align: center;
    }
    .page-header {
      font-weight: 700;
      font-size: 1.75rem;
      margin-bottom: 0.5rem;
      color: #333;
    }
    .instructions {
      font-size: 1rem;
      color: #555;
      margin-bottom: 2rem;
      line-height: 1.4;
    }
    .ticket-card {
      border: 2px solid #ffc107;
      border-radius: 12px;
      padding: 2rem 1.5rem;
      box-shadow: 0 4px 12px rgb(255 193 7 / 0.3);
    }
    #serviceName {
      font-weight: 600;
      font-size: 1.2rem;
      color: #ffc107;
      margin-bottom: 0.5rem;
    }
    #ticketNumber {
      font-size: 4rem;
      font-weight: 800;
      margin: 0.2rem 0 1rem 0;
      color: #333;
      letter-spacing: 0.1em;
    }
    .ticket-card p {
      font-size: 1rem;
      color: #666;
      margin-bottom: 2rem;
    }
    .btn-group {
      display: flex;
      justify-content: center;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .btn-yellow {
      background-color: #ffc107;
      color: #001f3f;
      border: none;
      padding: 0.6rem 1.5rem;
      border-radius: 5px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
      min-width: 140px;
    }
    .btn-yellow:hover,
    .btn-yellow:focus {
      background-color: #e6ac00;
      color: #001f3f;
      outline: none;
    }
    .btn-outline-secondary {
      border: 2px solid #6c757d;
      background-color: transparent;
      color: #6c757d;
      padding: 0.6rem 1.5rem;
      border-radius: 5px;
      font-weight: 600;
      cursor: pointer;
      min-width: 140px;
      transition: background-color 0.3s ease, color 0.3s ease;
      text-decoration: none;
    }
    .btn-outline-secondary:hover,
    .btn-outline-secondary:focus {
      background-color: #6c757d;
      color: white;
      outline: none;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <header>
    <a href="{{ route('home') }}" class="logo-link">PrediQueue</a>
    <nav>
      <a href="{{ route('home') }}" class="btn-yellow">Back to Home</a>
    </nav>
  </header>

  <main>
    <h2 class="page-header">Queue Ticket Generated</h2>

    @if($ticket && $service)
    <div class="ticket-card" role="main" aria-label="Your ticket information">
      <h4 id="serviceName">{{ $service->name }}</h4>
      <h1 id="ticketNumber">{{ $ticket->ticket_number }}</h1>
      <p class="instructions">
        Please wait for your number to be called<br />
        @php
        $waitingCount = $service->queueTickets()->where('status', 'waiting')->where('id', '<', $ticket->id)->count();
        $estimatedTime = $waitingCount * 5;
        @endphp
        Estimated waiting time: {{ $estimatedTime }} mins
      </p>
      <div class="btn-group">
        <button class="btn-yellow" onclick="window.print()">Print Ticket</button>
        <a href="{{ route('services') }}" class="btn-outline-secondary">Get Another Number</a>
      </div>
    </div>
    @else
    <p class="text-danger">No service selected. Please <a href="{{ route('services') }}">select a service</a> first.</p>
    @endif
  </main>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 