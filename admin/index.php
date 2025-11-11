<?php
  require_once('../connection.php');
  require_once('include/admin-header.php');
?>
<?php
// Gather stats (try DB if $conn exists, otherwise use demo values)
$totalUsers = $usersWeek = $usersMonth = $totalApplicants = $applicantsWeek = $applicantsMonth = 0;

if (isset($conn) && ($conn instanceof mysqli)) {
  $week = date('Y-m-d H:i:s', strtotime('-7 days'));
  $month = date('Y-m-d H:i:s', strtotime('-30 days'));

  $map = [
    'totalUsers'      => "SELECT COUNT(*) AS cnt FROM users",
    'usersWeek'       => "SELECT COUNT(*) AS cnt FROM users WHERE created >= '$week'",
    'usersMonth'      => "SELECT COUNT(*) AS cnt FROM users WHERE created >= '$month'",
    'totalApplicants' => "SELECT COUNT(*) AS cnt FROM applicant",
    'applicantsWeek'  => "SELECT COUNT(*) AS cnt FROM applicant WHERE created >= '$week'",
    'applicantsMonth' => "SELECT COUNT(*) AS cnt FROM applicant WHERE created >= '$month'",
  ];

  foreach ($map as $var => $sql) {
    if ($res = $conn->query($sql)) {
      $row = $res->fetch_assoc();
      $$var = (int)$row['cnt'];
      $res->free();
    }
  }
} else {
  // fallback demo numbers
  $totalUsers = 128;
  $usersWeek = 5;
  $usersMonth = 23;
  $totalApplicants = 342;
  $applicantsWeek = 12;
  $applicantsMonth = 47;
}
?>

<div class="page-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="header-text">
          <h2>Hi, <?php echo !empty($_SESSION['user']['firstname'])?$_SESSION['user']['firstname'].' '.$_SESSION['user']['lastname']:'Admin'; ?></h2>
          <div class="div-dec"></div>
          <p>Welcome back — here’s a quick overview of users and applicants.</p>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="container container-fluid admin-dashboard">

  <div class="row dashboard-grid">
    <div class="col-lg-6 col-md-12 mb-3">
      <div class="stat-card">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="title">Users</div>
          </div>
          <div class="text-muted">
            <div class="stat-value"><?php echo number_format($totalUsers); ?></div>
            <small>Active users</small>
          </div>
        </div>

        <div class="stat-row mt-3">
          <div class="stat-box bg-primary-orange">
            <div style="font-size:18px; font-weight:700;"><?php echo number_format($usersWeek); ?></div>
            <small>Added last week</small>
          </div>
          <div class="stat-box bg-purple">
            <div style="font-size:18px; font-weight:700;"><?php echo number_format($usersMonth); ?></div>
            <small>Added last month</small>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-6 col-md-12 mb-3">
      <div class="stat-card">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="title">Applicants</div>
          </div>
          <div class="text-muted">
            <div class="stat-value"><?php echo number_format($totalApplicants); ?></div>
            <small>Applications</small>
          </div>
        </div>

        <div class="stat-row mt-3">
          <div class="stat-box bg-purple">
            <div style="font-size:18px; font-weight:700;"><?php echo number_format($applicantsWeek); ?></div>
            <small>Last week</small>
          </div>
          <div class="stat-box bg-primary-orange">
            <div style="font-size:18px; font-weight:700;"><?php echo number_format($applicantsMonth); ?></div>
            <small>Last month</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
  
<?php
  require_once('include/admin-footer.php');
?>