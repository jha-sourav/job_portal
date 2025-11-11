<?php
require_once('include/admin-header.php');
require_once('../connection.php');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['response'] = ['status' => 'error', 'message' => 'No job post specified.'];
    header('Location: ' . BASE_URL . '/admin');
    exit;
}

// Example table name: job_posts
// Adjust column names/table names to match your DB schema.
$sql = "SELECT * FROM job_post jp WHERE jp.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();
$stmt->close();

if (!$post) {
    $_SESSION['response'] = ['status' => 'error', 'message' => 'Job post not found.'];
    header('Location: ' . BASE_URL . '/admin');
    exit;
}

$userRole = isset($_SESSION['user']['role']) ? $_SESSION['user']['role'] : '';
$userId = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : '';
$roleLower = strtolower((string)$userRole);

if (!($roleLower === 'hr' || $post['created_by'] == $userId)) {
    $_SESSION['response'] = ['status' => 'error', 'message' => 'Access denied'];
    header('Location: ' . BASE_URL . '/admin');
    exit;
}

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
                    <h2>Edit Job Post</h2>
                    <div class="div-dec"></div>
                    <p>Edit the Detail of Applicant: <?php echo e($post['title'] ?? '—'); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mt-4 mb-4">
    <div class="row mb-3">
        <div class="col-12">
            <a href="post-list.php" class="btn btn-secondary">Back to Posts List</a>
            <a href="post-view.php?id=<?php echo (int)$post['id']; ?>" class="btn btn-primary">View Post</a>
        </div>
    </div>
    <div class="row register-form-container">
        <div class="col-lg-6 offset-lg-3">
            <div class="section-heading">
                <h6><?php echo e($post['title'] ?? '—'); ?></h6>
                <h4>Job Title.</h4>
            </div>
        </div>
        <div class="col-lg-10 offset-lg-1">
            <form id="edit_job" action="" method="post" class="contact">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="title" id="title" placeholder="Title..." value="<?php echo e($post['title'] ?? '-') ?>" required>
                            <label for="title">Title</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" name="vacancy" id="vacancy" placeholder="Vacancy..." value="<?php echo e($post['vacancy'] ?? '—'); ?>" required>
                            <label for="vacancy">Vacancy</label>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-floating mb-3">
                            <textarea class="form-control" placeholder="Description..." id="description" name="description" required><?php echo e($post['description'] ?? '—'); ?></textarea>
                            <label for="description">Description</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="input-group mb-3">
                            <span class="input-group-text" style="margin-bottom: 30px;">$</span>
                            <input type="text" class="form-control" id="salary" name="salary" placeholder="Salary Amount" value="<?php echo e($post['salary'] ?? '—'); ?>" required>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="location" id="location" placeholder="Location..." value="<?php echo e($post['location'] ?? '—'); ?>" required>
                            <label for="location">Location</label>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="experience">Experience</label>
                            <select class="form-control" id="experience" name="experience" required>
                                <?php if (defined('EXPERIENCE_LEVELS')):
                                    foreach (EXPERIENCE_LEVELS as $key => $value): ?>
                                        <option value="<?= $key ?>" <?php echo ($post['experience'] == $key) ? 'selected' : ''; ?>><?= $value ?></option>
                                <?php endforeach;
                                endif;
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="skills_required">Skills Required</label>
                            <select multiple class="form-control" id="skills_required" name="skills_required[]" required>
                                <?php if (defined('SKILLS_REQUIRED')):
                                    $db_skills = json_decode($post['skills_required'], 1);
                                    foreach (SKILLS_REQUIRED as $key => $value): ?>
                                        <option value="<?= $key ?>" <?php echo (in_array($key, $db_skills)) ? 'selected' : ''; ?>><?= $value ?></option>
                                <?php endforeach;
                                endif;
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="radio-wrapper d-flex gap-5 align-items-center">
                            <label>Shift:</label>
                            <div class="form-check form-check-inline d-flex gap-1 align-items-center">
                                <input class="form-check-input radio-input" type="radio" name="shift" id="day" value="day" <?php echo ($post['shift'] == 'day') ? 'checked' : ''; ?> required>
                                <label class="form-check-label" for="day">Day</label>
                            </div>
                            <div class="form-check form-check-inline d-flex gap-1 align-items-center">
                                <input class="form-check-input radio-input" type="radio" name="shift" id="night" value="night" <?php echo ($post['shift'] == 'night') ? 'checked' : ''; ?> required>
                                <label class="form-check-label" for="night">Night</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="radio-wrapper d-flex gap-5 align-items-center">
                            <label>Employement Type:</label>
                            <?php if (defined('EMPLOYEMENT_TYPE')):
                                foreach (EMPLOYEMENT_TYPE as $key => $value): ?>
                                    <div class="form-check form-check-inline d-flex gap-1 align-items-center">
                                        <input class="form-check-input radio-input" type="radio" name="employement_type" id="<?= $key; ?>" value="<?= $key; ?>" <?php echo ($post['employement_type'] == $key) ? 'checked' : ''; ?> required>
                                        <label class="form-check-label" for="<?= $key; ?>"><?= $value; ?></label>
                                    </div>
                            <?php endforeach;
                            endif;
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-12 d-flex justify-content-center mt-3">
                        <fieldset>
                            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                            <input type="hidden" name="candidate_type" value="<?php echo $post['candidate_type']; ?>">
                            <button type="submit" id="register-submit" class="orange-button">Submit</button>
                        </fieldset>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<?php
require_once('include/admin-footer.php');
?>