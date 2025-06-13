<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>PrediQueue Admin Login</title>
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
      background: linear-gradient(135deg, #001F3F 0%, #003366 100%);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-container {
      background: white;
      color: #001F3F;
      width: 360px;
      max-width: 90vw;
      padding: 32px 28px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 31, 63, 0.25);
      text-align: center;
    }

    .login-container h2 {
      margin-bottom: 24px;
      font-weight: 700;
      font-size: 28px;
      letter-spacing: 1px;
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
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #ffd700;
      outline-color: #ffd700;
      box-shadow: 0 0 8px #ffd700aa;
    }

    .login-button {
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

    .login-button:hover,
    .login-button:focus {
      background-color: #e6c200;
      transform: scale(1.05);
      box-shadow: 0 6px 14px rgba(230, 194, 0, 0.7);
      outline: none;
    }

    .back-home {
      margin-top: 12px;
      font-size: 14px;
      color: #001F3F;
      text-decoration: underline;
      cursor: pointer;
      display: inline-block;
    }

    .back-home:hover {
      color: #003366;
    }

    .error {
      color: #dc3545;
      font-size: 14px;
      margin-top: 5px;
    }

    @media (max-width: 400px) {
      .login-container {
        padding: 24px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="login-container" role="main">
    <h2>Admin Login</h2>
    <form action="{{ route('admin.login') }}" method="POST" autocomplete="off" novalidate>
      @csrf
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required autocomplete="username" placeholder="Enter username" value="{{ old('username') }}" />
      @error('username')
        <div class="error">{{ $message }}</div>
      @enderror

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Enter password" />
      @error('password')
        <div class="error">{{ $message }}</div>
      @enderror

      <button type="submit" class="login-button" aria-label="Login to admin panel">Login</button>
    </form>
    <a href="{{ route('home') }}" class="back-home" aria-label="Back to home page">← Back to Home</a>
  </div>

</body>
</html> 