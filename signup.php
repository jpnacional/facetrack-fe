<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up Page</title>
  <style>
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
      width: 950px;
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

    .input-row {
      display: flex;
      gap: 15px;
    }

    .input-group {
      margin-bottom: 20px;
      flex: 1;
    }

    .input-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
      color: #444;
    }

    .input-group input,
    .input-group textarea,
    .input-group select {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ccc;
      border-radius: 10px;
      background: #f9f9f9;
      font-size: 14px;
      transition: all 0.3s;
      resize: none;
    }

    .input-group input:focus,
    .input-group textarea:focus,
    .input-group select:focus {
      outline: none;
      border-color: #9ac2e8;
      background: #fff;
      box-shadow: 0 0 5px rgba(154, 194, 232, 0.5);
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
      <h3>Welcome, create your account!</h3>
      <h1>Sign Up</h1>

      <form>
        <div class="input-row">
          <div class="input-group">
            <label for="fname">First Name</label>
            <input type="text" id="fname" placeholder="Enter your first name" required>
          </div>
          <div class="input-group">
            <label for="lname">Last Name</label>
            <input type="text" id="lname" placeholder="Enter your last name" required>
          </div>
        </div>

        <div class="input-row">
          <div class="input-group">
            <label for="age">Age</label>
            <input type="number" id="age" placeholder="Enter your age" required>
          </div>
          <div class="input-group">
            <label for="time">Preferred Time</label>
            <input type="time" id="time" required>
          </div>
        </div>

        <div class="input-group">
          <label for="address">Address</label>
          <textarea id="address" rows="3" placeholder="Enter your address" required></textarea>
        </div>

        <div class="input-group">
          <label for="course">Course Handle</label>
          <select id="course" required>
            <option value="" disabled selected>Select your course</option>
            <option value="LDS">Logic Design & Switching</option>
            <option value="NETWORK">Networking</option>
            <option value="ELECTIVE">IT Elective</option>
            <option value="SoftEng">Software Engineering</option>
            <option value="Websys2">Websystem 2</option>
          </select>
        </div>

        <button type="submit" class="btn">SIGN UP →</button>
      </form>

      <p class="signup-text">Already have an account? <a href="login.php">Log in</a></p>
    </div>

    <!-- Right image section -->
    <div class="image-section">
      <img src="https://static.vecteezy.com/system/resources/previews/011/834/682/original/young-businesswoman-sit-and-holding-laptop-3d-cartoon-illustration-png.png" alt="Signup illustration">
    </div>
  </div>
</body>
</html>
