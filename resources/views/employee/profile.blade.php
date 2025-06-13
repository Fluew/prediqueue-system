<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Employee Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      margin: 0;
      font-family: Arial, sans-serif;
    }

    .sidebar {
      width: 240px;
      background-color: #001f3f;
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
    .mt-auto {
      margin-top: auto;
    }
    .bottom-profile {
      background-color: #ffc107;
      color: black !important;
      margin-bottom: 0.5rem;
    }
    .bottom-profile:hover {
      background-color: #e6ac00;
      color: black !important;
    }
    .bottom-logout {
      color: #dc3545;
    }
    .bottom-logout:hover {
      background-color: #a30000;
      color: white;
    }

    .content {
      flex-grow: 1;
      padding: 2rem;
    }

    .form-container {
      max-width: 600px;
      background-color: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .btn-yellow {
      background-color: #ffc107;
      color: #000;
      font-weight: bold;
      border: none;
    }

    .btn-yellow:hover {
      background-color: #e6ac00;
    }
  </style>
</head>
<body class="d-flex">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="header">PrediQueue</div>
    <nav class="nav flex-column">
      <a href="{{ route('employee.dashboard') }}" class="nav-link">Home</a>
      <a href="{{ route('display') }}" class="nav-link">Display</a>
      <a href="{{ route('employee.dashboard') }}" class="nav-link">Employee</a>
    </nav>
    <div class="mt-auto">
      <a href="{{ route('employee.profile') }}" class="nav-link bottom-profile active">Profile</a>
      <form action="{{ route('employee.logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="nav-link bottom-logout" style="background: none; border: none; width: 100%; text-align: left;">Logout</button>
      </form>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="content">
    <div class="form-container">
      <h3 class="mb-4">Edit Profile</h3>
      
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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

      <form action="{{ route('employee.profile.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" value="{{ old('username', $employee->username) }}" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Service</label>
          <input type="text" class="form-control" value="{{ $employee->service->name }}" disabled>
          <small class="text-muted">Service assignment can only be changed by administrators</small>
        </div>
        <div class="mb-3">
          <label class="form-label">New Password</label>
          <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
        </div>
        <div class="mb-3">
          <label class="form-label">Confirm New Password</label>
          <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password">
        </div>
        <button type="submit" class="btn btn-yellow">Update Profile</button>
        <a href="{{ route('employee.dashboard') }}" class="btn btn-secondary ms-2">Back</a>
      </form>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 