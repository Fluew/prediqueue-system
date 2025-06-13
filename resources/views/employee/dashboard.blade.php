<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Employee Dashboard</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .sidebar {
      width: 240px;
      background-color: #001f3f; /* Navy blue */
      min-height: 100vh;
      color: white;
      display: flex;
      flex-direction: column;
      padding: 1rem;
    }
    .sidebar .header {
      font-weight: bold;
      font-size: 1.25rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid #003366;
      margin-bottom: 1rem;
    }
    .sidebar .nav-link {
      color: white;
      padding: 10px 15px;
      text-decoration: none;
      border-radius: 5px;
      display: block;
      margin-bottom: 0.5rem;
      transition: background-color 0.3s;
    }
    .sidebar .nav-link:hover {
      background-color: #001a35;
    }
    .sidebar .nav-link.active {
      background-color: #ffc107;
      color: black;
      font-weight: 600;
    }
    /* Push bottom section down */
    .mt-auto {
      margin-top: auto;
    }

    /* Profile button at bottom - yellow background with margin bottom */
    .bottom-profile {
      background-color: #ffc107;
      color: black !important;
      margin-bottom: 0.5rem; /* mb-2 equivalent */
    }
    .bottom-profile:hover {
      background-color: #e6ac00;
      color: black !important;
    }
    /* Logout button with red text only */
    .bottom-logout {
      color: #dc3545;
    }
    .bottom-logout:hover {
      background-color: #a30000;
      color: white;
    }
  </style>
</head>
<body class="d-flex">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="header">PrediQueue</div>
    <nav class="nav flex-column">
      <a href="{{ route('home') }}" class="nav-link">Home</a>
      <a href="{{ route('display') }}" class="nav-link">Display</a>
      <a href="#" class="nav-link active">Employee</a>
    </nav>

    <div class="mt-auto">
      <a href="{{ route('employee.profile') }}" class="nav-link bottom-profile">Profile</a>
      <form action="{{ route('employee.logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="nav-link bottom-logout" style="background: none; border: none; width: 100%; text-align: left;">Logout</button>
      </form>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-grow-1 p-4">
    <h2 class="mb-0">Employee Dashboard</h2>
    <p class="text-muted mb-4">Hello {{ $employee->name }}</p>

    <!-- Call Next Customer -->
    <section class="card mb-4">
      <div class="card-body">
        <h5 class="card-title text-success">Call Next Customer</h5>
        <div class="mb-3">
          <label for="service" class="form-label">Your Service:</label>
          <select id="service" class="form-select" disabled>
            <option value="{{ $employee->service->id }}" selected>
              {{ $employee->service->name }}
            </option>
          </select>
        </div>
        <button class="btn btn-success" onclick="callNext()">Call Next Customer</button>
        @if($currentServing)
        <button class="btn btn-warning ms-2" onclick="completeTicket()">Complete Current Ticket</button>
        @endif
      </div>
    </section>

    <!-- Current Status -->
    <div class="row mb-4">
      <div class="col-md-6 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <h6 class="text-primary">Current Status</h6>
            @if($currentServing)
              <p class="text-success">Currently serving: <strong>{{ $currentServing->ticket_number }}</strong></p>
              <p class="text-muted small">Service: {{ $currentServing->service->name }}</p>
            @else
              <p class="text-muted small">No customer currently being served</p>
            @endif
          </div>
        </div>
      </div>
      <div class="col-md-6 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <h6 class="text-warning">Quick Actions</h6>
            <a href="{{ route('display') }}" class="btn btn-outline-secondary btn-sm">View Display</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Queue Overview -->
    <section class="card">
      <div class="card-body">
        <h5 class="card-title">Queue Overview</h5>
        <div class="row text-center">
          <div class="col-12">
            <div class="border rounded p-3">
              <h6 class="text-primary">{{ $service->name }}</h6>
              <p class="mb-1">Waiting: <strong>{{ $service->queueTickets->where('status', 'waiting')->count() }}</strong></p>
              @php
                $serving = $service->queueTickets->where('status', 'serving')->first();
              @endphp
              <p class="mb-1 text-success">Serving: {{ $serving ? $serving->ticket_number : '--' }}</p>
              <p class="text-muted small">Total today: {{ $service->queueTickets->filter(function($ticket) { return $ticket->created_at->isToday(); })->count() }}</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    function callNext() {
      fetch('{{ route("employee.call-next") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          service_id: document.getElementById('service').value
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert(data.message);
          location.reload();
        } else {
          alert(data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
      });
    }

    function completeTicket() {
      fetch('{{ route("employee.complete") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Ticket completed successfully');
          location.reload();
        } else {
          alert(data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
      });
    }
  </script>
</body>
</html> 