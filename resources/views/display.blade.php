<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Queue Display</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #001f3f;
      color: white;
    }
    .serving-number {
      font-size: 4.5rem;  /* Slightly smaller */
      font-weight: bold;
      color: #ffc107;
    }
    .card-title {
      font-size: 1.8rem;  /* Slightly smaller */
      font-weight: 700;
    }
    .card {
      background-color: #ffffff;
      color: #000;
      border: none;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
      padding: 1.8rem 2rem;  /* Slightly smaller padding */
      min-height: 250px;  /* Smaller height */
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .card p {
      font-size: 1.1rem;
    }
  </style>
</head>
<body>

  <!-- Main Content -->
  <main class="container py-5">
    <!-- Header -->
    <header class="mb-5 text-center">
      <h2 class="fw-bold text-white">Queue Display</h2>
      <p class="text-light">Live service queue information</p>
    </header>

    <!-- Service Cards -->
    <div class="row g-4" id="serviceCards">
      @foreach($services as $service)
      <div class="col-md-4">
        <div class="card text-center">
          <div class="card-body">
            <h5 class="card-title">{{ $service->name }}</h5>
            @php
              $currentTicket = $service->queueTickets->first();
            @endphp
            <div class="serving-number">{{ $currentTicket ? $currentTicket->ticket_number : '--' }}</div>
            <p class="text-muted mb-0">Now Serving</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Echo JS for real-time updates -->
  <script src="/js/echo.js"></script>
  
  <script>
    let lastData = {};

    // Listen for real-time queue updates
    Echo.channel('queue-updates')
      .listen('.ticket.called', (data) => {
        console.log('Ticket called:', data);
        updateSingleService(data);
        playNotificationSound();
        playVoiceNotification(data.ticket_number, data.service_name);
      });

    // Fallback: Refresh display every 5 seconds
    setInterval(() => {
      fetch('/api/queue-data')
        .then(response => response.json())
        .then(data => {
          updateDisplay(data);
        })
        .catch(error => console.error('Error:', error));
    }, 5000);

    function updateDisplay(services) {
      const container = document.getElementById('serviceCards');
      
      services.forEach((service, index) => {
        const card = container.children[index];
        if (card) {
          const numberElement = card.querySelector('.serving-number');
          const currentNumber = service.current_ticket || '--';
          
          // Check if this is a new ticket
          const lastNumber = lastData[service.service] || '--';
          
          if (numberElement.textContent !== currentNumber) {
            numberElement.textContent = currentNumber;
            
            // Play notification sound and announce if new ticket (not initial load)
            if (currentNumber !== '--' && currentNumber !== lastNumber && lastNumber !== undefined) {
              playNotificationSound();
              playVoiceNotification(currentNumber, service.service);
            }
          }
          
          // Update last data
          lastData[service.service] = currentNumber;
        }
      });
    }

    function updateSingleService(data) {
      const container = document.getElementById('serviceCards');
      const cards = container.children;
      
      for (let i = 0; i < cards.length; i++) {
        const card = cards[i];
        const titleElement = card.querySelector('.card-title');
        
        if (titleElement && titleElement.textContent === data.service_name) {
          const numberElement = card.querySelector('.serving-number');
          numberElement.textContent = data.ticket_number;
          
          // Add visual highlight effect
          card.style.transform = 'scale(1.05)';
          card.style.transition = 'transform 0.3s ease';
          setTimeout(() => {
            card.style.transform = 'scale(1)';
          }, 1000);
          
          break;
        }
      }
    }
  </script>
</body>
</html> 