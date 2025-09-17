<?php
// Fetch Students API
$studentsData = @file_get_contents("http://localhost:5000/api/students");
$students = $studentsData ? json_decode($studentsData, true) : [];

// Fetch Attendance API
$attendanceData = @file_get_contents("http://localhost:5000/api/attendance");
$attendance = $attendanceData ? json_decode($attendanceData, true) : [];

// Dashboard stats
$totalStudents = count($students);
$presentToday = count(array_filter($attendance, fn($a) => $a['status'] === 'Present'));
$absentToday = $totalStudents - $presentToday;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <style>
    /* --- your original CSS kept unchanged --- */
    * {margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
    body {display:flex;height:100vh;background:linear-gradient(135deg,#eef2f7,#ffffff);color:#333;}
    .sidebar {width:250px;background:#ffffffcc;backdrop-filter:blur(10px);color:#333;display:flex;flex-direction:column;padding:20px;box-shadow:2px 0 10px rgba(0,0,0,0.1);}
    .sidebar h2 {margin-bottom:30px;font-size:24px;font-weight:700;text-align:center;color:#1e3a8a;letter-spacing:1px;}
    .sidebar a {color:#444;text-decoration:none;margin:12px 0;display:block;padding:12px 18px;border-radius:12px;transition:0.3s;font-weight:500;}
    .sidebar a:hover {background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#1e3a8a;font-weight:600;transform:translateX(5px);}
    .main {flex:1;padding:25px;overflow-y:auto;}
    .header {display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;}
    .header h1 {font-size:32px;font-weight:700;color:#1e3a8a;text-shadow:1px 1px 2px rgba(0,0,0,0.05);}
    .header .profile {display:flex;align-items:center;gap:12px;background:#fff;padding:10px 18px;border-radius:50px;box-shadow:0 2px 12px rgba(0,0,0,0.08);transition:0.3s;}
    .header .profile:hover {transform:scale(1.05);}
    .header .profile img {width:45px;height:45px;border-radius:50%;border:2px solid #1e3a8a;}
    .cards {display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:30px;}
    .card {background:#fff;padding:25px;border-radius:20px;box-shadow:0 4px 15px rgba(0,0,0,0.1);transition:transform 0.3s,box-shadow 0.3s;position:relative;overflow:hidden;}
    .card::before {content:"";position:absolute;top:-30px;right:-30px;width:100px;height:100px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);border-radius:50%;opacity:0.3;}
    .card:hover {transform:translateY(-8px);box-shadow:0 8px 20px rgba(0,0,0,0.15);}
    .card h3 {margin-bottom:10px;font-size:20px;color:#1e3a8a;}
    .card p {font-size:28px;font-weight:bold;color:#444;}
    .table-container {background:#fff;padding:25px;border-radius:20px;box-shadow:0 4px 15px rgba(0,0,0,0.1);margin-bottom:30px;}
    .table-container h2 {font-size:22px;margin-bottom:15px;color:#1e3a8a;border-left:6px solid #93c5fd;padding-left:10px;}
    table {width:100%;border-collapse:collapse;margin-top:10px;font-size:15px;}
    table thead {background:linear-gradient(135deg,#dbeafe,#bfdbfe);}
    table thead th {padding:12px;text-align:left;color:#1e293b;font-weight:600;}
    table tbody tr {border-bottom:1px solid #f0f0f0;transition:0.3s;}
    table tbody tr:hover {background:#f1f5f9;transform:scale(1.01);}
    table td {padding:12px;color:#555;}
    .status-present {background:#dcfce7;color:#166534;padding:5px 12px;border-radius:14px;font-size:13px;font-weight:600;}
    .status-absent {background:#fee2e2;color:#b91c1c;padding:5px 12px;border-radius:14px;font-size:13px;font-weight:600;}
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
      <h1>Dashboard</h1>
      <div class="profile">
        <img src="https://via.placeholder.com/40" alt="Admin">
        <span>Francine Gail</span>
      </div>
    </div>

    <!-- Cards -->
    <div class="cards">
      <div class="card">
        <h3>Total Students</h3>
        <p><?= $totalStudents ?></p>
      </div>
      <div class="card">
        <h3>Present Today</h3>
        <p><?= $presentToday ?></p>
      </div>
      <div class="card">
        <h3>Absent Today</h3>
        <p><?= $absentToday ?></p>
      </div>
    </div>

    <!-- Students Info Table -->
    <div class="table-container">
      <h2>Students Info</h2>
      <table>
        <thead>
          <tr>
            <th>Picture</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Section</th>
            <th>Date In</th>
            <th>Time In</th>
            <th>Time Out</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($students)): ?>
            <?php foreach ($students as $s): 
              $nameParts = explode(" ", $s['name']);
              $firstName = $nameParts[0] ?? '';
              $lastName = $nameParts[1] ?? '';
            ?>
            <tr>
              <td><img src="https://via.placeholder.com/40" style="border-radius:50%;"></td>
              <td><?= htmlspecialchars($firstName) ?></td>
              <td><?= htmlspecialchars($lastName) ?></td>
              <td><?= htmlspecialchars($s['section'] ?? '-') ?></td>
              <td><?= date("Y-m-d") ?></td>
              <td>-</td>
              <td>-</td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="7">No students found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Attendance List Table -->
    <div class="table-container">
      <h2>Attendance List</h2>
      <table>
        <thead>
          <tr>
            <th>Picture</th>
            <th>Name</th>
            <th>Section</th>
            <th>Status</th>
            <th>Time In</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($attendance)): ?>
            <?php foreach ($attendance as $a): ?>
            <tr>
              <td><img src="https://via.placeholder.com/40" style="border-radius:50%;"></td>
              <td><?= htmlspecialchars($a['name']) ?></td>
              <td><?= htmlspecialchars($a['section'] ?? '-') ?></td>
              <td>
                <?php if ($a['status'] === 'Present'): ?>
                  <span class="status-present">Present</span>
                <?php else: ?>
                  <span class="status-absent">Absent</span>
                <?php endif; ?>
              </td>
              <td><?= $a['time_in'] ?? '-' ?></td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="5">No attendance records found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
