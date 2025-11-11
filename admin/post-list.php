<?php
require_once('include/admin-header.php');
require_once('../connection.php');

// Fetch all job posts from database
$userRole = isset($_SESSION['user']['role']) ? $_SESSION['user']['role'] : '';
$userId = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : '';

if ($userRole !== '' && strtolower($userRole) !== 'hr') {
    $query = "SELECT id, title, description, salary, location, candidate_type, created_by, created
              FROM job_post
              WHERE created_by = $userId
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
                    <h2>Job Post List</h2>
                    <div class="div-dec"></div>
                    <p>List of Job Posts visible on frontend</p>
                </div>
            </div>
        </div>
    </div>
</div>
<section>
    <div class="container mt-4 mb-4">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Description</th>
                                <th scope="col">Salary</th>
                                <th scope="col">Location</th>
                                <th scope="col">Job Type</th>
                                <th scope="col">Created</th>
                                <th scope="col" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $custom_id = 1;
                            // If you have a DB result set or array of jobs, place it in $jobs.
                            // Example expected format for each applicant:
                            // ['id'=>1,'name'=>'John Doe','email'=>'john@example.com','phone'=>'123','job_title'=>'Developer','status'=>'pending']
                            if (isset($jobs) && is_array($jobs) && count($jobs) > 0):
                                foreach ($jobs as $job):
                                    $id = htmlspecialchars($job['id']);
                                    $title = htmlspecialchars($job['title']);
                                    $description = htmlspecialchars($job['description']);
                                    $salary = htmlspecialchars($job['salary']);
                                    $location = htmlspecialchars($job['location']);
                                    $candidate_type = htmlspecialchars($job['candidate_type']);
                                    $created = date('d/m/Y', strtotime($job['created']));
                            ?>
                                    <tr>
                                        <td><?php echo $custom_id; ?></td>
                                        <td><?php echo $title; ?></td>
                                        <td><?php echo substr($description, 0, 50) . '...'; ?></td>
                                        <td>$<?php echo $salary; ?></td>
                                        <td><?php echo $location; ?></td>
                                        <td><?php echo $candidate_type; ?></td>
                                        <td><?php echo $created; ?></td>
                                        <td class="text-center action-btns">
                                            <a href="post-view.php?id=<?php echo $id; ?>" class="btn btn-sm btn-info">View</a>
                                            <a href="post-edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-primary">Edit</a>
                                            <a href="javascript:void(0);" data-id="<?php echo $id; ?>" class="btn btn-sm btn-danger delete-job">Delete</a>
                                        </td>
                                    </tr>
                                <?php
                                    $custom_id++;
                                endforeach;
                            else:
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center">No records available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</section>

<?php
require_once('include/admin-footer.php');
?>