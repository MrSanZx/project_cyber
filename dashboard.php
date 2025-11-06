<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// โหลดข้อมูล
$login_file = __DIR__.'/data/login_captured.txt';
$forgot_file = __DIR__.'/data/forgot_password_requests.txt';

$login_data = file_exists($login_file) ? file($login_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$forgot_data = file_exists($forgot_file) ? file($forgot_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

// วิเคราะห์ข้อมูล
$total_attempts = count($login_data);
$today_attempts = 0;
$unique_users = [];
$peak_hours = array_fill(0, 24, 0);
$unique_ips = [];

foreach ($login_data as $line) {
    if (preg_match('/^(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}).*USER: ([^-]+).*IP: ([^-]+)/', $line, $matches)) {
        $timestamp = strtotime($matches[1]);
        $user = trim($matches[2]);
        $ip = trim($matches[3]);
        
        if (date('Y-m-d', $timestamp) === date('Y-m-d')) {
            $today_attempts++;
        }
        
        $hour = (int)date('H', $timestamp);
        $peak_hours[$hour]++;
        
        $unique_users[$user] = ($unique_users[$user] ?? 0) + 1;
        $unique_ips[$ip] = ($unique_ips[$ip] ?? 0) + 1;
    }
}

arsort($unique_users);
$top_users = array_slice($unique_users, 0, 5, true);
$peak_hour = array_search(max($peak_hours), $peak_hours);
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard - Security Awareness</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      padding: 20px;
    }

    .container {
      max-width: 1400px;
      margin: 0 auto;
    }

    .header {
      background: white;
      border-radius: 15px;
      padding: 25px 30px;
      margin-bottom: 25px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
    }

    .header h1 {
      font-size: 28px;
      color: #2d3748;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .header-actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn {
      padding: 10px 20px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s;
      text-decoration: none;
      display: inline-block;
      color: white;
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .btn-danger {
      background: #f56565;
    }

    .btn-success {
      background: #48bb78;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 25px;
    }

    .stat-card {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .stat-card:hover {
      transform: translateY(-5px);
    }

    .stat-icon {
      font-size: 36px;
      margin-bottom: 10px;
    }

    .stat-value {
      font-size: 32px;
      font-weight: 700;
      color: #2d3748;
      margin-bottom: 5px;
    }

    .stat-label {
      color: #718096;
      font-size: 14px;
      font-weight: 500;
    }

    .card {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #e2e8f0;
    }

    .card-title {
      font-size: 20px;
      font-weight: 700;
      color: #2d3748;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .badge {
      background: #667eea;
      color: white;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }

    .log-entry {
      background: #f7fafc;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 10px;
      border-left: 4px solid #667eea;
      font-family: 'Courier New', monospace;
      font-size: 13px;
      overflow-x: auto;
      word-break: break-all;
    }

    .timestamp {
      color: #667eea;
      font-weight: 600;
    }

    .user-data {
      color: #e53e3e;
      font-weight: 600;
    }

    .filter-bar {
      display: flex;
      gap: 15px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .filter-bar input {
      padding: 10px 15px;
      border: 2px solid #e2e8f0;
      border-radius: 8px;
      font-size: 14px;
      min-width: 200px;
    }

    .chart-container {
      margin-top: 20px;
      height: 200px;
      display: flex;
      align-items: flex-end;
      gap: 5px;
      padding: 10px;
      background: #f7fafc;
      border-radius: 8px;
    }

    .bar {
      flex: 1;
      background: linear-gradient(to top, #667eea, #764ba2);
      border-radius: 4px 4px 0 0;
      transition: all 0.3s;
      position: relative;
      min-height: 2px;
    }

    .bar:hover {
      opacity: 0.8;
    }

    .bar-label {
      position: absolute;
      bottom: -25px;
      left: 50%;
      transform: translateX(-50%);
      font-size: 10px;
      color: #718096;
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: #a0aec0;
    }

    .empty-state-icon {
      font-size: 64px;
      margin-bottom: 15px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #e2e8f0;
      font-size: 14px;
    }

    th {
      background: #f7fafc;
      font-weight: 600;
      color: #4a5568;
    }

    tr:hover {
      background: #f7fafc;
    }

    @media (max-width: 768px) {
      .stats-grid {
        grid-template-columns: 1fr;
      }

      .header {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    .progress-bar {
      width: 100%;
      height: 8px;
      background: #e2e8f0;
      border-radius: 10px;
      overflow: hidden;
      margin-top: 8px;
    }

    .progress-fill {
      height: 100%;
      background: linear-gradient(90deg, #667eea, #764ba2);
      transition: width 0.3s;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>
        <span>🛡️</span>
        Security Awareness Dashboard
      </h1>
      <div class="header-actions">
        <button class="btn btn-success" onclick="window.location.reload()">🔄 Refresh</button>
        <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div class="stat-value"><?= $total_attempts ?></div>
        <div class="stat-label">Total Login Attempts</div>
        <div class="progress-bar">
          <div class="progress-fill" style="width: <?= min(($total_attempts/100)*100, 100) ?>%"></div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div class="stat-value"><?= $today_attempts ?></div>
        <div class="stat-label">Today's Attempts</div>
        <div class="progress-bar">
          <div class="progress-fill" style="width: <?= $total_attempts > 0 ? ($today_attempts/$total_attempts)*100 : 0 ?>%"></div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-value"><?= count($unique_users) ?></div>
        <div class="stat-label">Unique Users</div>
      </div>

      <div class="stat-card">
        <div class="stat-icon">⏰</div>
        <div class="stat-value"><?= sprintf('%02d:00', $peak_hour) ?></div>
        <div class="stat-label">Peak Hour</div>
      </div>
    </div>

    <!-- Peak Hours Chart -->
    <?php if ($total_attempts > 0): ?>
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">📈 Activity by Hour</h2>
      </div>
      <div class="chart-container">
        <?php 
        $max_val = max($peak_hours) ?: 1;
        for ($h = 0; $h < 24; $h++): 
          $height = ($peak_hours[$h] / $max_val) * 100;
        ?>
          <div class="bar" style="height: <?= $height ?>%" title="<?= $h ?>:00 - <?= $peak_hours[$h] ?> attempts">
            <span class="bar-label"><?= $h ?></span>
          </div>
        <?php endfor; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Top Users -->
    <?php if (!empty($top_users)): ?>
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">🏆 Top 5 Users by Attempts</h2>
      </div>
      <table>
        <thead>
          <tr>
            <th>Rank</th>
            <th>User</th>
            <th>Attempts</th>
            <th>Percentage</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $rank = 1;
          foreach ($top_users as $user => $count): 
            $percentage = ($count / $total_attempts) * 100;
          ?>
          <tr>
            <td><?= $rank++ ?></td>
            <td><strong><?= htmlspecialchars($user) ?></strong></td>
            <td><?= $count ?></td>
            <td>
              <?= number_format($percentage, 1) ?>%
              <div class="progress-bar">
                <div class="progress-fill" style="width: <?= $percentage ?>%"></div>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <!-- Login Attempts Log -->
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">
          🔐 Login Attempts Log
          <span class="badge"><?= count($login_data) ?></span>
        </h2>
      </div>

      <div class="filter-bar">
        <input type="text" id="searchInput" placeholder="🔍 Search..." onkeyup="filterLogs()">
        <button class="btn btn-primary" onclick="resetFilters()">Reset</button>
      </div>

      <div id="logContainer">
        <?php if (empty($login_data)): ?>
          <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <h3>No data yet</h3>
            <p>Login attempts will appear here</p>
          </div>
        <?php else: ?>
          <?php foreach (array_reverse($login_data) as $line): ?>
            <div class="log-entry">
              <?php
              if (preg_match('/^(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})(.*)/', $line, $matches)) {
                echo '<span class="timestamp">' . htmlspecialchars($matches[1]) . '</span>';
                echo '<span class="user-data">' . htmlspecialchars($matches[2]) . '</span>';
              } else {
                echo htmlspecialchars($line);
              }
              ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Forgot Password Requests -->
    <?php if (!empty($forgot_data)): ?>
    <div class="card">
      <div class="card-header">
        <h2 class="card-title">
          🔑 Password Reset Requests
          <span class="badge"><?= count($forgot_data) ?></span>
        </h2>
      </div>
      <?php foreach (array_reverse($forgot_data) as $line): ?>
        <div class="log-entry">
          <?= htmlspecialchars($line) ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <script>
    function filterLogs() {
      const searchTerm = document.getElementById('searchInput').value.toLowerCase();
      const logs = document.querySelectorAll('#logContainer .log-entry');

      logs.forEach(log => {
        const text = log.textContent.toLowerCase();
        log.style.display = text.includes(searchTerm) ? 'block' : 'none';
      });
    }

    function resetFilters() {
      document.getElementById('searchInput').value = '';
      filterLogs();
    }
  </script>
</body>
</html>
