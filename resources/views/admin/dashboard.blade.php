<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - PrediQueue</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 240px;
      background-color: #001f3f;
      color: white;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      padding: 0.75rem 1rem;
      display: block;
      border-radius: 0.375rem;
    }
    .sidebar a:hover {
      background-color: #001a35;
    }
    .sidebar .active {
      background-color: #ffc107;
      color: #000;
    }
    main {
      margin-left: 240px;
      padding: 2rem;
    }
  </style>
</head>
<body>

  <div class="sidebar d-flex flex-column">
    <div class="p-3 border-bottom fw-bold fs-5">PrediQueue</div>
    <nav class="flex-grow-1 p-2">
      <a href="{{ route('home') }}">Home</a>
      <a href="{{ route('display') }}">Display</a>
      <a href="{{ route('employee.login') }}">Employee</a>
      <a href="#" class="active fw-semibold">Admin</a>
    </nav>
    <div class="p-3 border-top">
      <div class="small">Administrator</div>
      <div class="text-white-50 small">{{ Auth::user()->name }}</div>
      <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-link text-danger p-0 small">Logout</button>
      </form>
    </div>
  </div>

  <main>
      <!-- Header -->
      <header class="mb-4">
        <h2 class="fw-bold">Admin Dashboard</h2>
        <p class="text-muted">Queue monitoring and reports</p>
      </header>

      <!-- Summary Cards -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
          <div class="card text-center">
            <div class="card-body">
              <h4 class="text-primary">{{ $stats['total_today'] }}</h4>
              <p class="text-muted small mb-0">Total Today</p>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card text-center">
            <div class="card-body">
              <h4 class="text-warning">{{ $stats['waiting'] }}</h4>
              <p class="text-muted small mb-0">Waiting</p>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card text-center">
            <div class="card-body">
              <h4 class="text-success">{{ $stats['serving'] }}</h4>
              <p class="text-muted small mb-0">Being Served</p>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="card text-center">
            <div class="card-body">
              <h4 class="text-secondary">{{ $stats['completed'] }}</h4>
              <p class="text-muted small mb-0">Completed</p>
            </div>
          </div>
        </div>
      </div>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Filter Section -->
      <div class="card mb-4">
        <div class="card-body">
          <h5 class="card-title">Filter Records</h5>
          <form method="GET" action="{{ route('admin.dashboard') }}">
            <div class="row g-3 align-items-end">
              <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
              </div>
              <div class="col-md-4">
                <label class="form-label">Service</label>
                <select name="service" class="form-select">
                  <option value="">All Services</option>
                  @foreach($services as $service)
                    <option value="{{ $service->name }}" {{ request('service') == $service->name ? 'selected' : '' }}>
                      {{ $service->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Clear</a>
              </div>
            </div>
          </form>
          <!-- Reset Queue Button -->
          <div class="mt-3">
            <form action="{{ route('admin.reset') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to reset all tickets for today? This action cannot be undone.')">
                Reset Today's Queue
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Queue Records Table -->
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">Queue Records</h5>
            <span class="text-muted small">{{ count($tickets) }} records</span>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered align-middle text-nowrap">
              <thead class="table-primary">
                <tr>
                  <th>Queue Number</th>
                  <th>Service</th>
                  <th>Status</th>
                  <th>Created</th>
                  <th>Called At</th>
                  <th>Duration</th>
                </tr>
              </thead>
              <tbody>
                @forelse($tickets as $ticket)
                <tr>
                  <td>{{ $ticket->ticket_number }}</td>
                  <td>{{ $ticket->service->name }}</td>
                  <td>
                    @if($ticket->status == 'waiting')
                      <span class="badge bg-warning">Waiting</span>
                    @elseif($ticket->status == 'serving')
                      <span class="badge bg-success">Serving</span>
                    @elseif($ticket->status == 'completed')
                      <span class="badge bg-secondary">Completed</span>
                    @else
                      <span class="badge bg-danger">Cancelled</span>
                    @endif
                  </td>
                  <td>
                    {{ $ticket->created_at->format('M d, Y') }}<br>
                    <small class="text-muted">{{ $ticket->created_at->format('h:i A') }}</small>
                  </td>
                  <td>
                    @if($ticket->called_at)
                      {{ $ticket->called_at->format('M d, Y') }}<br>
                      <small class="text-muted">{{ $ticket->called_at->format('h:i A') }}</small>
                    @else
                      --
                    @endif
                  </td>
                  <td>
                    @if($ticket->duration)
                      {{ number_format($ticket->duration, 2) }} min
                    @else
                      --
                    @endif
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center">No records found</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- CRUD Employee Section -->
      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex justify-content-between mb-3">
            <h5 class="card-title mb-0">Manage Employees</h5>
            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">+ Add Employee</button>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered align-middle text-nowrap">
              <thead class="table-dark">
                <tr>
                  <th>Name</th>
                  <th>Username</th>
                  <th>Service</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($employees as $employee)
                <tr>
                  <td>{{ $employee->name }}</td>
                  <td>{{ $employee->username }}</td>
                  <td>{{ $employee->service->name }}</td>
                  <td>
                    @if($employee->active)
                      <span class="badge bg-success">Active</span>
                    @else
                      <span class="badge bg-danger">Inactive</span>
                    @endif
                  </td>
                  <td>
                    <button class="btn btn-warning btn-sm edit-employee-btn" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editEmployeeModal"
                            data-id="{{ $employee->id }}"
                            data-name="{{ $employee->name }}"
                            data-username="{{ $employee->username }}"
                            data-service="{{ $employee->service_id }}"
                            data-active="{{ $employee->active ? '1' : '0' }}">
                      Edit
                    </button>
                    <form action="{{ route('admin.employees.destroy', $employee->id) }}" method="POST" class="d-inline" 
                          onsubmit="return confirm('Are you sure you want to delete this employee?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>

  <!-- Add Employee Modal -->
  <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" action="{{ route('admin.employees.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="addEmployeeModalLabel">Add Employee</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Service</label>
            <select name="service_id" class="form-select" required>
              <option value="">Select Service</option>
              @foreach($services as $service)
                <option value="{{ $service->id }}">{{ $service->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="active" value="1" checked id="activeCheck">
              <label class="form-check-label" for="activeCheck">
                Active
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit Employee Modal -->
  <div class="modal fade" id="editEmployeeModal" tabindex="-1" aria-labelledby="editEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" id="editEmployeeForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title" id="editEmployeeModalLabel">Edit Employee</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" id="editName" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" id="editUsername" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Service</label>
            <select name="service_id" id="editService" class="form-select" required>
              @foreach($services as $service)
                <option value="{{ $service->id }}">{{ $service->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
          </div>
          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="active" value="1" id="editActiveCheck">
              <label class="form-check-label" for="editActiveCheck">
                Active
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Handle edit employee button clicks
    document.addEventListener('DOMContentLoaded', function() {
      console.log('Admin dashboard loaded, setting up employee edit handlers');
      
      document.querySelectorAll('.edit-employee-btn').forEach(button => {
        button.addEventListener('click', function() {
          const id = this.getAttribute('data-id');
          const name = this.getAttribute('data-name');
          const username = this.getAttribute('data-username');
          const serviceId = this.getAttribute('data-service');
          const active = this.getAttribute('data-active') === '1';
          
          console.log('Edit employee clicked:', { id, name, username, serviceId, active });
          
          const form = document.getElementById('editEmployeeForm');
          const actionUrl = `{{ url('/admin/employees') }}/${id}`;
          
          form.action = actionUrl;
          document.getElementById('editName').value = name;
          document.getElementById('editUsername').value = username;
          document.getElementById('editService').value = serviceId;
          document.getElementById('editActiveCheck').checked = active;
          
          console.log('Form action set to:', form.action);
        });
      });

      // Add form submission logging
      const editForm = document.getElementById('editEmployeeForm');
      if (editForm) {
        editForm.addEventListener('submit', function(e) {
          console.log('Edit form submitted:', this.action);
          console.log('Form data:', new FormData(this));
        });
      }
    });
  </script>
</body>
</html> 