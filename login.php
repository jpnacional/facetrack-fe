<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Page</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #9ac2e8, #d99adf);
    }

    .container {
      display: flex;
      background: #fff;
      width: 900px;
      max-width: 95%;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .form-section {
      flex: 1;
      padding: 50px;
    }

    .form-section h2 {
      color: #e37e9b;
      font-weight: bold;
      font-size: 22px;
    }

    .form-section h3 {
      margin-top: 8px;
      font-size: 14px;
      color: #666;
    }

    .form-section h1 {
      font-size: 34px;
      margin: 15px 0 30px;
      font-weight: bold;
    }

    .input-group {
      margin-bottom: 20px;
    }

    .input-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
      color: #444;
    }

    .input-group input {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ccc;
      border-radius: 10px;
      background: #f9f9f9;
      font-size: 14px;
      transition: all 0.3s;
    }

    .input-group input:focus {
      outline: none;
      border-color: #9ac2e8;
      background: #fff;
      box-shadow: 0 0 5px rgba(154, 194, 232, 0.5);
    }

    .password-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 5px;
      margin-bottom: 10px;
    }

    .password-row a {
      font-size: 12px;
      color: #888;
      text-decoration: none;
    }

    .btn {
      display: block;
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 25px;
      background: #e37e9b;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      margin: 20px 0;
      transition: 0.3s;
      font-size: 15px;
    }

    .btn:hover {
      background: #d26584;
    }

    .divider {
      text-align: center;
      margin: 15px 0;
      color: #666;
      font-size: 14px;
      position: relative;
    }

    .divider::before,
    .divider::after {
      content: "";
      position: absolute;
      top: 50%;
      width: 35%;
      height: 1px;
      background: #ccc;
    }

    .divider::before {
      left: 0;
    }

    .divider::after {
      right: 0;
    }

    .social-login {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 20px;
    }

    .social-login button {
      border: 1px solid #bbb;
      border-radius: 50px;
      padding: 8px 20px;
      background: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      transition: 0.3s;
    }

    .social-login button:hover {
      background: #f4f4f4;
    }

    .google-icon {
      width: 20px;
      height: 20px;
    }

    .signup-text {
      text-align: center;
      font-size: 13px;
      color: #555;
    }

    .signup-text a {
      color: #e37e9b;
      text-decoration: none;
      font-weight: bold;
    }

    /* Image section */
    .image-section {
      flex: 1;
      background: #e5f1fb;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      padding: 20px;
    }

    .image-section img {
      max-width: 85%;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Left form section -->
    <div class="form-section">
      <h2>FaceTrack</h2>
      <h3>Welcome back, Teacher!</h3>
      <h1>Log In</h1>

      <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" placeholder="login@gmail.com">
      </div>

      <div class="input-group">
        <div class="password-row">
          <label for="password">Password</label>
          <a href="#">Forgot Password?</a>
        </div>
        <input type="password" id="password" placeholder="***********">
      </div>

      <a href="dashboard.php"><button class="btn">Login</button></a>

      <div class="divider">or continue with</div>
      <div class="social-login">
        <button>
          <!-- Google SVG Icon -->
          <svg class="google-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 488 512">
            <path fill="#4285F4" d="M488 261.8c0-17.8-1.6-35.1-4.6-51.8H249v97.9h135c-5.8 31.1-23.4 57.4-50 75l80.6 62.5c47-43.3 73.9-107 73.9-183.6z"/>
            <path fill="#34A853" d="M249 492c67.7 0 124.6-22.5 166.2-61.1l-80.6-62.5c-22.4 15-51 23.8-85.6 23.8-65.9 0-121.7-44.5-141.7-104.3H23v65.6C64.8 445.2 150.6 492 249 492z"/>
            <path fill="#FBBC05" d="M107.3 287.9c-4.9-14.8-7.7-30.5-7.7-46.9s2.8-32.1 7.7-46.9v-65.6H23C8.3 166.2 0 206.9 0 241s8.3 74.8 23 107.6l84.3-60.7z"/>
            <path fill="#EA4335" d="M249 97.6c36.8 0 69.8 12.7 95.8 37.6l71.6-71.6C373.6 25.1 316.7 0 249 0 150.6 0 64.8 46.8 23 133.4l84.3 60.7c20-59.8 75.8-104.3 141.7-104.3z"/>
          </svg>
          Google
        </button>
      </div>

      <p class="signup-text">Don’t have an account yet? <a href="signup.php">Sign up</a></p>
    </div>

    <!-- Right image section -->
    <div class="image-section">
      <img src="https://static.vecteezy.com/system/resources/previews/011/834/682/original/young-businesswoman-sit-and-holding-laptop-3d-cartoon-illustration-png.png" alt="Login illustration">
    </div>
  </div>
</body>
</html>
