<?php
require_once('include/admin-header.php');
require_once('../connection.php');

if ($_SESSION['user']['role'] != 'hr') {
    $_SESSION['response'] = ['status' => 'error', 'message' => 'Access denied'];
    header('Location: ' . BASE_URL . 'admin/');
    exit();
}

// Fetch all job posts from database
$query = "SELECT a.*, jp.title AS job_title
          FROM applicant a
          JOIN job_post jp ON a.job_id = jp.id
          ORDER BY a.created DESC";
$result = mysqli_query($conn, $query);

$applicants = [];
while ($row = mysqli_fetch_assoc($result)) {
    $applicants[] = $row;
}
?>

<div class="page-heading">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-text">
                    <h2>Applicants List</h2>
                    <div class="div-dec"></div>
                    <p>List of Applicant who applied for Job</p>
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
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Job title</th>
                                <th scope="col">Applied Date</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $custom_id = 1;
                            // If you have a DB result set or array of applicants, place it in $applicants.
                            // Example expected format for each applicant:
                            // ['id'=>1,'name'=>'John Doe','email'=>'john@example.com','phone'=>'123','job_title'=>'Developer','status'=>'pending']
                            if (isset($applicants) && is_array($applicants) && count($applicants) > 0):
                                foreach ($applicants as $a):
                                    $id = htmlspecialchars($a['id']);
                                    $name = htmlspecialchars($a['name']);
                                    $email = htmlspecialchars($a['email']);
                                    $phone = htmlspecialchars($a['phone']);
                                    $job = htmlspecialchars($a['job_title']);
                                    $status = strtolower(trim($a['status']));
                                    $date = htmlspecialchars(date("d M Y", strtotime($a['created'])));
                                    $badgeClass = 'badge-pending';
                                    if ($status === 'accepted') $badgeClass = 'badge-accepted';
                                    elseif ($status === 'rejected') $badgeClass = 'badge-rejected';
                            ?>
                                    <tr>
                                        <td><?php echo $id; ?></td>
                                        <td><?php echo $name; ?></td>
                                        <td><?php echo $email; ?></td>
                                        <td><?php echo $phone; ?></td>
                                        <td><?php echo $job; ?></td>
                                        <td><?php echo $date; ?></td>
                                        <td><span class="badge-status <?php echo $badgeClass; ?>"><?php echo ucfirst($status); ?></span></td>
                                        <td class="text-center action-btns">
                                            <a href="applicant-view.php?id=<?php echo $id; ?>" class="btn btn-sm btn-secondary" title="View">View</a>
                                            <?php
                                                if($status == 'pending'){
                                                    echo '<a href="javascript:void(0)" class="btn btn-sm btn-success action-btn" data-id="'.$id.'" data-status="accept">Accept</a>
                                                    <a href="javascript:void(0)" class="btn btn-sm btn-info action-btn" data-id="'.$id.'" data-status="reject">Reject</a>';
                                                }
                                            ?>
                                            <a href="javascript:void(0);" data-id="<?php echo $id; ?>" class="btn btn-sm btn-danger delete-application">Delete</a>
                                        </td>
                                    </tr>
                                <?php
                                endforeach;
                            else:
                                // Fallback sample rows when no data provided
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