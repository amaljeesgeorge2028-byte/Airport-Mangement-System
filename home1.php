<?php include "session_start.php"; ?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><strong>AIRPORT RUNWAY MANAGEMENT SYSTEM</strong></title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url("parking.png") no-repeat center center fixed;
      background-size: cover;
      position: relative;
    }
    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: -1;
    }
    .navbar {
      background: rgba(255, 255, 255, 0.1);
      padding: 15px;
      display: flex;
      justify-content: center;
      backdrop-filter: blur(6px);
    }
    .navbar a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
      font-size: 18px;
    }
    .navbar a:hover { color: #00aced; }
    .container {
      text-align: center;
      color: white;
      margin-top: 15%;
    }
    .container h1 { font-size: 48px; margin-bottom: 20px; }
    .btn {
      display: inline-block;
      margin: 15px;
      padding: 15px 30px;
      background: #00aced;
      color: white;
      border-radius: 8px;
      font-size: 18px;
      text-decoration: none;
      transition: background 0.3s ease;
    }
    .btn:hover { background: #0077b5; }
  </style>
</head>
<body>
  <div class="navbar">
    <a href="home1.php">Home</a>
<a href="add1.php">Add Flight</a>
<a href="manage.php">Manage Flights</a>
<a href="logout.php">Logout</a>
  </div>

  <div class="container">
    <h1>Airport Runway Management System</h1>
    <p>Track Takeoffs, Landings & Next Departures</p>
    <a class="btn" href="add.html">Add Flight</a>
    <a class="btn" href="manage.html">Manage Flights</a>
  </div>
</body>
</html>