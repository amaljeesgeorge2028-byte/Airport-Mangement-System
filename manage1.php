<?php include "session_start.php"; ?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Flights</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url("qatar.png") no-repeat center center fixed;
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
      margin: 50px auto;
      max-width: 950px;
      background: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.3);
    }
    h1 {
      text-align: center;
      color: #003366;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #ccc;
      text-align: center;
      font-size: 16px;
    }
    th { background: #003366; color: white; }
    tr:hover { background: #f2f2f2; }
    button {
      padding: 6px 12px;
      margin: 2px;
      background: #00aced;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover { background: #0077b5; }
    #nextFlight {
      margin-top: 20px;
      font-weight: bold;
      font-size: 18px;
      color: #003366;
      text-align: center;
      padding: 10px;
      background: #e6f2ff;
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <a href="home1.php">Home</a>
<a href="add1.php">Add Flight</a>
<a href="manage1.php">Manage Flights</a>
<a href="logout.php">Logout</a>
  </div>

  <div class="container">
    <h1>Manage Flights</h1>
    <table id="flightTable">
      <tr>
        <th>Flight No</th>
        <th>Airline</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </table>
    <div id="nextFlight">Next flight to takeoff: None</div>
  </div>

  <script>
    function loadFlights() {
      let flights = JSON.parse(localStorage.getItem("flights")) || [];
      let table = document.getElementById("flightTable");

      table.innerHTML = `
        <tr>
          <th>Flight No</th>
          <th>Airline</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>`;

      flights.forEach((flight, index) => {
        let row = table.insertRow(-1);
        row.insertCell(0).innerHTML = flight.flightNo;
        row.insertCell(1).innerHTML = flight.airline;
        row.insertCell(2).innerHTML = flight.status;
        row.insertCell(3).innerHTML = `
          <button onclick="updateStatus(${index})">Update</button>
          <button onclick="deleteFlight(${index})">Delete</button>
        `;
      });

      updateNextFlight();
    }

    function updateStatus(index) {
      let flights = JSON.parse(localStorage.getItem("flights")) || [];
      let currentStatus = flights[index].status;
      let newStatus = prompt("Enter new status (Takeoff / Landed / Waiting):", currentStatus);
      if(newStatus) {
        flights[index].status = newStatus;
        localStorage.setItem("flights", JSON.stringify(flights));
        loadFlights();
      }
    }

    function deleteFlight(index) {
      let flights = JSON.parse(localStorage.getItem("flights")) || [];
      flights.splice(index, 1);
      localStorage.setItem("flights", JSON.stringify(flights));
      loadFlights();
    }

    function updateNextFlight() {
      let flights = JSON.parse(localStorage.getItem("flights")) || [];
      let next = "None";

      for(let i=0; i<flights.length; i++) {
        if(flights[i].status === "Waiting") {
          next = flights[i].flightNo + " (" + flights[i].airline + ")";
          break;
        }
      }
      document.getElementById("nextFlight").innerHTML = "Next flight to takeoff: " + next;
    }

    window.onload = loadFlights;
  </script>
</body>
</html>