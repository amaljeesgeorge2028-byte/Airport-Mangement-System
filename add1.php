<?php include "session_start.php"; ?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Flight</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url("runway.png") no-repeat center center fixed;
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
      margin: 80px auto;
      max-width: 400px;
      background: rgba(255, 255, 255, 0.9);
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.3);
    }
    h1 { color: #003366; margin-bottom: 20px; }
    input, select {
      width: 90%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }
    button {
      padding: 12px 25px;
      margin-top: 15px;
      background: #00aced;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover { background: #0077b5; }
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
    <h1>Add New Flight</h1>
    <form onsubmit="saveFlight(); return false;">
      <input type="text" id="flightNo" placeholder="Enter Flight No" required>
      <input type="text" id="airline" placeholder="Enter Airline Name" required>
      <select id="status">
        <option value="Takeoff">Takeoff</option>
        <option value="Landed">Landed</option>
        <option value="Waiting">Waiting</option>
      </select>
      <button type="submit">Save Flight</button>
    </form>
  </div>

  <script>
    function saveFlight() {
      let flightNo = document.getElementById("flightNo").value;
      let airline = document.getElementById("airline").value;
      let status = document.getElementById("status").value;

      let flights = JSON.parse(localStorage.getItem("flights")) || [];
      flights.push({ flightNo, airline, status });
      localStorage.setItem("flights", JSON.stringify(flights));

      alert("Flight saved successfully!");
      document.getElementById("flightNo").value = "";
      document.getElementById("airline").value = "";
    }
  </script>
</body>
</html>