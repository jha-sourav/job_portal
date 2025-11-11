<?php
require_once('include/header.php');
require_once('connection.php');
require_once('constant.php');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
  $_SESSION['response'] = ['status' => 'error', 'message' => 'No job post specified.'];
  header('Location: ' . BASE_URL . 'jobs.php');
  exit;
}

// Example table name: job_posts
// Adjust column names/table names to match your DB schema.
$sql = "SELECT jp.*, CONCAT(u.firstname, ' ', u.lastname) AS author_name
                FROM job_post jp
                LEFT JOIN users u ON u.id = jp.created_by
                WHERE jp.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();
$stmt->close();

if (!$job) {
  $_SESSION['response'] = ['status' => 'error', 'message' => 'Job post not found.'];
  header('Location: ' . BASE_URL . 'jobs.php');
  exit;
}

$userRole = isset($_SESSION['user']['role']) ? $_SESSION['user']['role'] : '';

if (empty($userRole)) {
  if($job['candidate_type'] !== 'common') {
    $_SESSION['response'] = ['status' => 'error', 'message' => 'Access denied'];
    header('Location: ' . BASE_URL . 'jobs.php');
    exit;
  }
} elseif (strtolower($userRole) !== 'hr') {
  if(strtolower($job['candidate_type']) !== strtolower($userRole)) {
    $_SESSION['response'] = ['status' => 'error', 'message' => 'Access denied'];
    header('Location: ' . BASE_URL . 'jobs.php');
    exit;
  }
} 

// helper to safely output
function e($v)
{
  return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

?>

<div class="page-heading">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="header-text">
          <h2>Single Job Title</h2>
          <div class="div-dec"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ***** Main Banner Area End ***** -->
<section class="job-details-section py-5">

  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <div class="job-card">
          <div class="job-header d-flex flex-column">
            <h1 class="h4 mb-2"><?php echo htmlspecialchars($job['title'] ?? 'Job Title'); ?></h1>
            <div class="d-flex flex-wrap align-items-center job-meta">
              <span class="me-3"><b>Posted:</b> <?php echo htmlspecialchars($job['posted_date'] ?? date('Y-m-d')); ?></span>
              <span class="me-3"><b>Location:</b> <?php echo htmlspecialchars($job['location'] ?? 'Brroklyn'); ?></span>
              <span class="me-3"><b>Shift:</b> <?php echo htmlspecialchars($job['shift'] ?? 'Day'); ?></span>
              <span class="me-3"><b>Vacancies:</b> <?php echo htmlspecialchars($job['vacancies'] ?? '1'); ?></span>
            </div>
          </div>

          <div class="job-body">
            <h5 class="mb-3">Job Description</h5>
            <div class="mb-4" style="white-space:pre-wrap; color:#333;">
              <?php echo nl2br(htmlspecialchars($job['description'] ?? 'No description provided.')); ?>
            </div>

            <h6 class="mb-2">Skills Required</h6>
            <div class="mb-3">
              <?php
              $skills = $job['skills_required'] ? json_decode($job['skills_required'],1):[];
              if (!is_array($skills)) {
                $skills = array_filter(array_map('trim', explode(',', $skills)));
              }
              if (count($skills) === 0) {
                echo '<small class="text-muted">Not specified</small>';
              } else {
                foreach ($skills as $s) {
                  echo '<span class="badge bg-light border text-dark skill-badge">' . SKILLS_REQUIRED[$s] . '</span>';
                }
              }
              ?>
            </div>

          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="job-card job-sidebar">
          <h6 class="mb-3">Quick Details</h6>
          <div class="job-attribute">
            <div class="text-muted">Salary</div>
            <div class="fw-semibold">$<?php echo htmlspecialchars($job['salary'] ?? 'Negotiable'); ?></div>
          </div>
          <div class="job-attribute">
            <div class="text-muted">Employment Type</div>
            <div class="fw-semibold"><?php echo htmlspecialchars(EMPLOYEMENT_TYPE[$job['employement_type']] ?? 'Full-time'); ?></div>
          </div>
          <div class="job-attribute">
            <div class="text-muted">Experience</div>
            <div class="fw-semibold"><?php echo htmlspecialchars(EXPERIENCE_LEVELS[$job['experience']] ?? 'Not Specified'); ?></div>
          </div>
          <div class="job-attribute">
            <div class="text-muted">Posted</div>
            <div class="fw-semibold"><?php echo htmlspecialchars(date("d M Y", strtotime($job['created'])) ?? date('d M, Y')); ?></div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<section class="calculator">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <div class="left-image">
          <img src="assets/images/calculator-image.png" alt="">
        </div>
      </div>
      <div class="col-lg-5">
        <div class="section-heading">
          <h6>Your Dream Job</h6>
          <h4>Apply for the Job. Now!</h4>
        </div>
        <form class="apply-form" action="" method="get">
          <input type="hidden" name="job_id" value="<?php echo htmlspecialchars($job['id'] ?? ''); ?>">
          <div class="row">
            <div class="col-lg-6">
              <fieldset>
                <label for="name">Your Name</label>
                <input type="name" name="name" id="name" placeholder="" autocomplete="on" required>
              </fieldset>
            </div>
            <div class="col-lg-6">
              <fieldset>
                <label for="email">Your Email</label>
                <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="" required="">
              </fieldset>
            </div>
            <div class="col-lg-12">
              <fieldset>
                <label for="phone">Phone</label>
                <input type="phone" name="phone" id="phone" placeholder="" autocomplete="on">
              </fieldset>
            </div>
            <div class="col-lg-12">
              <fieldset>
                <label for="resume" class="form-label">Resume</label>
                <input class="form-control resume-input" style="background:unset;" type="file" id="resume" name="resume" required>
              </fieldset>
            </div>
            <div class="col-lg-12">
              <fieldset>
                <button type="submit" id="form-submit" class="orange-button">Apply</button>
              </fieldset>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<?php
require_once('include/footer.php');
?>