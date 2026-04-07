<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
    body { display: flex; background: #f8f9fc; }

    .sidebar {
      width: 250px;
      min-height: 100vh;
      background: #1f2937;
      color: white;
      padding: 20px 0;
      position: fixed;
      left: 0;
      top: 0;
    }

    .sidebar h2 {
      padding: 0 20px 20px;
      font-size: 22px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .sidebar a {
      display: block;
      color: #d1d5db;
      text-decoration: none;
      padding: 14px 20px;
      transition: 0.3s;
    }

    .sidebar a:hover {
      background: #374151;
      color: white;
    }

    .main {
      margin-left: 250px;
      width: calc(100% - 250px);
    }

    .topbar {
      background: white;
      padding: 15px 25px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .search-box input {
      padding: 10px;
      width: 250px;
      border: 1px solid #ddd;
      border-radius: 6px;
    }

    .content {
      padding: 25px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin: 20px 0;
    }

    .card {
      padding: 25px;
      color: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      font-weight: bold;
    }

    .blue { background: #0d6efd; }
    .yellow { background: #ffc107; color: #222; }
    .green { background: #198754; }
    .red { background: #dc3545; }

    .charts {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-top: 20px;
    }

    .chart-box {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    h1 { margin-bottom: 10px; }

    @media (max-width: 992px) {
      .cards, .charts { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 768px) {
      .sidebar { width: 200px; }
      .main { margin-left: 200px; width: calc(100% - 200px); }
      .cards, .charts { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>Start Bootstrap</h2>
    <a href="#">Dashboard</a>
    <a href="#">Layouts</a>
    <a href="#">Pages</a>
    <a href="#">Charts</a>
    <a href="#">Tables</a>
  </div>

  <div class="main">
    <div class="topbar">
      <h3>Dashboard</h3>
      <div class="search-box">
        <input type="text" placeholder="Search for..." />
      </div>
    </div>

    <div class="content">
      <h1>Dashboard</h1>

      <div class="cards">
        <div class="card blue">Primary Card</div>
        <div class="card yellow">Warning Card</div>
        <div class="card green">Success Card</div>
        <div class="card red">Danger Card</div>
      </div>

      <div class="charts">
        <div class="chart-box">
          <h3>Area Chart Example</h3>
          <canvas id="lineChart"></canvas>
        </div>
        <div class="chart-box">
          <h3>Bar Chart Example</h3>
          <canvas id="barChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <script>
    new Chart(document.getElementById('lineChart'), {
      type: 'line',
      data: {
        labels: ['Mar 1', 'Mar 3', 'Mar 5', 'Mar 7', 'Mar 9', 'Mar 11', 'Mar 13'],
        datasets: [{
          label: 'Data',
          data: [10000, 30000, 18000, 29000, 33000, 24000, 38000],
          fill: true,
          tension: 0.4
        }]
      }
    });

    new Chart(document.getElementById('barChart'), {
      type: 'bar',
      data: {
        labels: ['January', 'February', 'March', 'April', 'May', 'June'],
        datasets: [{
          label: 'Sales',
          data: [4000, 5200, 6200, 7800, 10000, 15000]
        }]
      }
    });
  </script>
</body>
</html>