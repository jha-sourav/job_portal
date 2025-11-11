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
$sql = "SELECT jp.*, CONCAT(u.firstname, ' ', u.lastname) AS author_name
                FROM job_post jp
                LEFT JOIN users u ON u.id = jp.created_by
                WHERE jp.id = ?";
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
                    <h2>View Job Post</h2>
                    <div class="div-dec"></div>
                    <p>Detail of Job Post: <?php echo e($post['title'] ?? '—'); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-4 mb-4">
    <div class="row mb-3">
        <div class="col-12">
            <a href="post-list.php" class="btn btn-secondary">Back to Posts List</a>
            <a href="post-edit.php?id=<?php echo (int)$post['id']; ?>" class="btn btn-primary">Edit Post</a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
                <table class="table table-custom table-hover">
                    <thead>
                        <tr>
                            <th scope="col">Field</th>
                            <th scope="col">Information</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Title</td>
                            <td><?php echo e($post['title'] ?? '—'); ?></td>
                        </tr>
                        <tr>
                            <td>Description</td>
                            <td style="white-space:pre-wrap;"><?php echo e($post['description'] ?? '—'); ?></td>
                        </tr>
                        <tr>
                            <td>Location</td>
                            <td><?php echo e($post['location'] ?? '—'); ?></td>
                        </tr>
                        <tr>
                            <td>Employement Type</td>
                            <td><?php echo e(EMPLOYEMENT_TYPE[$post['employement_type']] ?? '—'); ?></td>
                        </tr>
                        <tr>
                            <td>Salary</td>
                            <td><?php echo e($post['salary'] ?? '—'); ?></td>
                        </tr>
                        <tr>
                            <td>Vacancy</td>
                            <td><?php echo e($post['vacancy'] ?? '—'); ?></td>
                        </tr>
                        <tr>
                            <td>Posted By</td>
                            <td><?php echo e($post['author_name'] ?? '—'); ?></td>
                        </tr>
                        <tr>
                            <td>Shift</td>
                            <td><?php echo e($post['shift'] ?? '—'); ?></td>
                        </tr>
                        <tr>
                            <td>Experience</td>
                            <td><?php echo EXPERIENCE_LEVELS[$post['experience']]; ?></td>
                        </tr>
                        <tr>
                            <td>Skills Required</td>
                            <td><?php $skills_required = json_decode($post['skills_required'],1); echo ucwords(implode(', ',$skills_required)); ?></td>
                        </tr>
                        <tr>
                            <td>Candidate Type</td>
                            <td><?php echo ucfirst(e($post['candidate_type'] ?? '—')); ?></td>
                        </tr>
                        <tr>
                            <td>Posted Date</td>
                            <td><?php echo e(!empty($post['created']) ? date('d/m/Y', strtotime($post['created'])) : '—'); ?></td>
                        </tr>
                        
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<?php
require_once('include/admin-footer.php');
?>