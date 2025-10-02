<?php
require_once __DIR__ . "/../Database/session-checker.php";
require_once __DIR__ . "/../Database/connection.php";

// Ensure student is logged in
$student_id = $_SESSION['student_id'] ?? null;
if (!$student_id) {
    header("Location: ../student/index.php");
    exit();
}

// Fetch student info
$stmt = $conn->prepare("
    SELECT student_id, first_name, last_name, program, year_level, section, photo_path
    FROM students 
    WHERE student_id = ?
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    die("Student not found in database.");
}

// Fetch all student requests
$stmt2 = $conn->prepare("SELECT * FROM document_requests WHERE student_id = ? ORDER BY request_date DESC");
$stmt2->bind_param("i", $student_id); // integer binding
$stmt2->execute();
$result = $stmt2->get_result();
if (!$result) {
    die("Error fetching requests: " . $conn->error);
}

// Fetch latest 5 requests
$latest = $conn->prepare("
    SELECT document_type, status, request_date 
    FROM document_requests 
    WHERE student_id = ? 
    ORDER BY request_date DESC LIMIT 5
");
$latest->bind_param("i", $student_id);
$latest->execute();
$latestResult = $latest->get_result();
if (!$latestResult) {
    die("Error fetching latest requests: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../components/css/StudentDashboard.css">
</head>
<body>
<?php include 'StudentSidenav.php'; ?>

<div class="container">
  <h1>Welcome, <?= htmlspecialchars($student['first_name'] . " " . $student['last_name']) ?></h1>
  <p>Program: <?= htmlspecialchars($student['program']) ?> (Year <?= htmlspecialchars($student['year_level']) ?>)</p>

  <!-- Latest Requests -->
  <div class="card">
    <h2>Latest Requests</h2>
    <ul>
      <?php if ($latestResult->num_rows > 0): ?>
        <?php while($row = $latestResult->fetch_assoc()): ?>
          <?php
            $statusClass = '';
            switch (strtolower($row['status'])) {
                case 'pending': $statusClass = 'Pending'; break;
                case 'approved': $statusClass = 'Approved'; break;
                case 'rejected': $statusClass = 'Rejected'; break;
            }
          ?>
          <li>
            <?= htmlspecialchars($row['document_type']) ?> - <strong><?= $statusClass ?></strong> (<?= htmlspecialchars($row['request_date']) ?>)
          </li>
        <?php endwhile; ?>
      <?php else: ?>
        <li>No recent requests</li>
      <?php endif; ?>
    </ul>
  </div>

  <!-- Full Requests Table -->
  <div class="card">
    <h2>My Requests</h2>
    <table border="1" cellpadding="5" cellspacing="0">
      <tr>
        <th>Document</th>
        <th>Notes</th>
        <th>Status</th>
        <th>Request Date</th>
        <th>Release Date</th>
      </tr>
      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['document_type']) ?></td>
            <td><?= htmlspecialchars($row['notes']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= htmlspecialchars($row['request_date']) ?></td>
            <td><?= $row['release_date'] ?? '-' ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No requests found</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>
</body>
</html>
