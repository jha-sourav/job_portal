<?php
require_once('include/header.php');
require_once('connection.php');

// Fetch all job posts from database
$userRole = isset($_SESSION['user']['role']) ? $_SESSION['user']['role'] : '';

if (empty($userRole)) {
    $query = "SELECT * FROM job_post
              WHERE candidate_type = 'common'
              ORDER BY created DESC";
} elseif (strtolower($userRole) !== 'hr') {
    $query = "SELECT * FROM job_post
              WHERE candidate_type = '{$userRole}'
              ORDER BY created DESC";
} else {
    $query = "SELECT id, title, description, salary, location, candidate_type, created
              FROM job_post
              ORDER BY created DESC";
}
$result = mysqli_query($conn, $query);

$jobs = [];
while ($row = mysqli_fetch_assoc($result)) {
    $jobs[] = $row;
}

?>

<div class="page-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="header-text">
          <h2>Jobs</h2>
          <div class="div-dec"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="jobs-container">
  <div class="container">
    <div class="row">
      <?php if(!empty($jobs)):
        foreach($jobs as $job): ?>
      <div class="col-lg-6 mb-4">
        <div class="job-card">
            <div class="job-date">Posted: <?php echo date('d M Y', strtotime($job['created'])) ?></div>
          <h3 class="job-title"><?php echo ucwords($job['title']); ?></h3>
          <p class="job-description"><?php echo substr($job['description'], 0, 100) . '...'; ?></p>
          <div class="job-location">
            <i class="fas fa-map-marker-alt"></i> <?php echo $job['location']; ?>
          </div>
          <a class="view-more-btn orange-button" href="single-job.php?id=<?= $job['id']; ?>">View Details</a>
        </div>
      </div>
      <?php endforeach; else: ?>
      <div class="col-12">
        <p>No job postings available at the moment. Please check back later.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<style>
</style>
   

<?php
require_once('include/footer.php');
?>