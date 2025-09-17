<?php
// =============================
// Fetch Student Data from Python API
// =============================
$api_url = "http://localhost:5000/api/students"; // FaceTrack Flask API
$response = @file_get_contents($api_url);

// Handle errors gracefully
if ($response === FALSE) {
  $students = [];
} else {
  $students = json_decode($response, true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students</title>
  <style>
    /* Global Style */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      height: 100vh;
      background: linear-gradient(135deg, #eef2f7, #ffffff);
      color: #333;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background: #ffffffcc;
      backdrop-filter: blur(10px);
      color: #333;
      display: flex;
      flex-direction: column;
      padding: 20px;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidebar h2 {
      margin-bottom: 30px;
      font-size: 24px;
      font-weight: 700;
      text-align: center;
      color: #1e3a8a;
      letter-spacing: 1px;
    }

    .sidebar a {
      color: #444;
      text-decoration: none;
      margin: 12px 0;
      display: block;
      padding: 12px 18px;
      border-radius: 12px;
      transition: 0.3s;
      font-weight: 500;
    }

    .sidebar a:hover {
      background: linear-gradient(135deg, #dbeafe, #bfdbfe);
      color: #1e3a8a;
      font-weight: 600;
      transform: translateX(5px);
    }

    /* Main Content */
    .main {
      flex: 1;
      padding: 25px;
      overflow-y: auto;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .header h1 {
      font-size: 32px;
      font-weight: 700;
      color: #1e3a8a;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
    }

    .header .profile {
      display: flex;
      align-items: center;
      gap: 12px;
      background: #fff;
      padding: 10px 18px;
      border-radius: 50px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
      transition: 0.3s;
    }

    .header .profile:hover {
      transform: scale(1.05);
    }

    .header .profile img {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      border: 2px solid #1e3a8a;
    }

    /* Students Section */
    .students-container {
      background: #fff;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .students-container h2 {
      font-size: 22px;
      margin-bottom: 15px;
      color: #1e3a8a;
      border-left: 6px solid #93c5fd;
      padding-left: 10px;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }

    .search-box input {
      padding: 8px 15px;
      border: 1px solid #ddd;
      border-radius: 20px;
      outline: none;
      width: 220px;
    }

    .add-btn {
      background: linear-gradient(135deg, #dbeafe, #bfdbfe);
      border: none;
      padding: 10px 18px;
      border-radius: 12px;
      cursor: pointer;
      font-weight: 600;
      color: #1e3a8a;
      transition: 0.3s;
    }

    .add-btn:hover {
      background: linear-gradient(135deg, #bfdbfe, #93c5fd);
      transform: translateY(-2px);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      font-size: 15px;
    }

    table thead {
      background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    }

    table thead th {
      padding: 12px;
      text-align: left;
      color: #1e293b;
      font-weight: 600;
    }

    table tbody tr {
      border-bottom: 1px solid #f0f0f0;
      transition: 0.3s;
    }

    table tbody tr:hover {
      background: #f1f5f9;
      transform: scale(1.01);
    }

    table td {
      padding: 12px;
      color: #555;
    }

    .status-active {
      background: #dcfce7;
      color: #166534;
      padding: 5px 12px;
      border-radius: 14px;
      font-size: 13px;
      font-weight: 600;
    }

    .status-inactive {
      background: #fee2e2;
      color: #b91c1c;
      padding: 5px 12px;
      border-radius: 14px;
      font-size: 13px;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>FaceTrack</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="students.php">Students</a>
    <a href="attendance.php">Attendance</a>
    <a href="#">Reports</a>
    <a href="login.php">Logout</a>
  </div>

  <div class="main">
    <div class="header">
      <h1>Students</h1>
      <div class="profile">
        <img src="https://via.placeholder.com/40" alt="Admin">
        <span>Admin</span>
      </div>
    </div>

    <!-- Students Table -->
    <div class="students-container">
      <h2>Student Records</h2>

      <div class="top-bar">
        <div class="search-box">
          <input type="text" placeholder="Search student...">
        </div>
        <button class="add-btn">+ Add Student</button>
      </div>

      <table>
        <thead>
          <tr>
            <th>Picture</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Section</th>
            <th>Year Level</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($students)): ?>
            <?php foreach ($students as $student): ?>
              <tr>
                <td>
                  <?php if (!empty($student['picture'])): ?>
                    <img src="<?php echo htmlspecialchars($student['picture']); ?>" style="border-radius:50%; width:40px; height:40px;">
                  <?php else: ?>
                    <img src="https://via.placeholder.com/40" style="border-radius:50%;">
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                <td><?php echo htmlspecialchars($student['section']); ?></td>
                <td><?php echo htmlspecialchars($student['year_level']); ?></td>
                <td>
                  <?php if ($student['status'] === 'active'): ?>
                    <span class="status-active">Active</span>
                  <?php else: ?>
                    <span class="status-inactive">Inactive</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="6">No student records found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
