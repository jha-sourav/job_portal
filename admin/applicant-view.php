<?php
require_once('include/admin-header.php');
require_once('../connection.php');

$userRole = isset($_SESSION['user']['role']) ? $_SESSION['user']['role'] : '';
if ($userRole != 'hr') {
    $_SESSION['response'] = ['status' => 'error', 'message' => 'Access denied'];
    header('Location: ' . BASE_URL . '/admin');
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['response'] = ['status' => 'error', 'message' => 'No job post specified.'];
    header('Location: ' . BASE_URL . '/admin');
    exit;
}

$sql = "SELECT a.*, jp.title AS job_title
          FROM applicant a
          JOIN job_post jp ON a.job_id = jp.id
           WhERE a.id = ?
          ORDER BY a.created DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$application = $result->fetch_assoc();
$stmt->close();

if (!$application) {
    $_SESSION['response'] = ['status' => 'error', 'message' => 'Application not found.'];
    header('Location: ' . BASE_URL . '/admin');
    exit;
}

?>

<div class="page-heading">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-text">
                    <h2>View Applicants</h2>
                    <div class="div-dec"></div>
                    <p>Detail of Applicant: <?= htmlspecialchars($application['name']); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mt-4 mb-4">
    <div class="row mb-3">
        <div class="col-12">
            <a href="applicants-list.php" class="btn btn-secondary">Back to Applicants List</a>
            <?php
                if($application['status'] == 'pending'){
                    echo '<a href="javascript:void(0)" class="btn btn-success action-btn" data-id="'.htmlspecialchars($application['id']).'" data-status="accept">Accept</a>
                    <a href="javascript:void(0)" class="btn btn-danger action-btn" data-id="'.htmlspecialchars($application['id']).'" data-status="reject">Reject</a>';
                }
            ?>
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
                            <td>Name</td>
                            <td><?= htmlspecialchars($application['name']); ?></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td><?= htmlspecialchars($application['email']); ?></td>
                        </tr>
                        <tr>
                            <td>Phone</td>
                            <td><?= htmlspecialchars($application['phone']); ?></td>
                        </tr>
                        <tr>
                            <td>Job Title</td>
                            <td><?= htmlspecialchars($application['job_title']); ?></td>
                        </tr>
                        <tr>
                            <td>Applied Date</td>
                            <td><?= htmlspecialchars(date("d M Y", strtotime($application['created']))); ?></td>
                        </tr>
                        <tr>
                            <td>Status</td>
                            <td><span class="badge-status badge-<?= htmlspecialchars($application['status']); ?>"><?= ucfirst(htmlspecialchars($application['status'])); ?></span></td>
                        </tr>
                        <tr>
                            <td>Resume</td>
                            <td><a href="<?= BASE_URL.htmlspecialchars($application['resume']); ?>" target="_blank">Download Resume</a></td>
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