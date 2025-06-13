<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Employee Forgot Password - PrediQueue</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    * {
      box-sizing: border-box;
    }

    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: white;
      color: #001F3F;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-container {
      background: #001F3F;
      color: white;
      width: 400px;
      max-width: 90vw;
      padding: 32px 28px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 31, 63, 0.25);
      text-align: center;
    }

    .form-container h2 {
      margin-bottom: 24px;
      font-weight: 700;
      font-size: 28px;
      letter-spacing: 1px;
    }

    .form-container p {
      margin-bottom: 24px;
      font-size: 14px;
      color: #ccc;
      line-height: 1.5;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    label {
      font-weight: 600;
      font-size: 14px;
      text-align: left;
      display: block;
      margin-bottom: 6px;
      color: white;
    }

    input[type="text"],
    input[type="password"] {
      padding: 12px 14px;
      font-size: 16px;
      border: 2px solid #ccc;
      border-radius: 8px;
      transition: border-color 0.3s ease;
      outline-offset: 2px;
      outline-color: transparent;
      color: #001F3F;
      background: white;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #ffd700;
      outline-color: #ffd700;
      box-shadow: 0 0 8px #ffd700aa;
    }

    .submit-button {
      background-color: #ffd700;
      border: none;
      padding: 14px 0;
      font-size: 18px;
      font-weight: 700;
      color: #001F3F;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
      user-select: none;
    }

    .submit-button:hover,
    .submit-button:focus {
      background-color: #e6c200;
      transform: scale(1.05);
      box-shadow: 0 6px 14px rgba(230, 194, 0, 0.7);
      outline: none;
    }

    .back-link {
      margin-top: 12px;
      font-size: 14px;
      color: white;
      text-decoration: underline;
      cursor: pointer;
      display: inline-block;
    }

    .back-link:hover {
      color: #ffd700;
    }

    .error {
      color: #dc3545;
      font-size: 14px;
      margin-top: 5px;
      background: white;
      padding: 5px;
      border-radius: 4px;
    }

    .success {
      color: #28a745;
      font-size: 14px;
      margin-top: 5px;
      background: white;
      padding: 5px;
      border-radius: 4px;
    }

    @media (max-width: 400px) {
      .form-container {
        padding: 24px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="form-container" role="main">
    <h2>Reset Password</h2>
    <p>Enter your username and set a new password</p>
    
    @if(session('success'))
      <div class="success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('employee.reset-password') }}" method="POST" autocomplete="off" novalidate>
      @csrf
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required autocomplete="username" placeholder="Enter your username" value="{{ old('username') }}" />
      @error('username')
        <div class="error">{{ $message }}</div>
      @enderror

      <label for="password">New Password</label>
      <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="Enter new password" />
      @error('password')
        <div class="error">{{ $message }}</div>
      @enderror

      <label for="password_confirmation">Confirm New Password</label>
      <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm new password" />

      <button type="submit" class="submit-button" aria-label="Reset Password">Reset Password</button>
    </form>
    
    <a href="{{ route('employee.login') }}" class="back-link" aria-label="Back to login">← Back to Login</a>
  </div>

</body>
</html> 