$(document).ready(function() {

    $('#add_job').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize() + '&action=add_job';
        $.ajax({
            url: BASE_URL + '/admin/admin-ajax.php',
            type: 'post',
            data: formData,
            success: function(response) {
                let res = JSON.parse(response);
                if (res.success) {
                    showMessage('success', res.message);
                    $('#add_job')[0].reset();
                } else {
                    showMessage('error', res.message);
                }
            }
        });
    });
    $('#edit_job').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize() + '&action=edit_job';
        $.ajax({
            url: BASE_URL + '/admin/admin-ajax.php',
            type: 'post',
            data: formData,
            success: function(response) {
                let res = JSON.parse(response);
                if (res.success) {
                    showMessage('success', res.message);
                    $('#add_job')[0].reset();
                } else {
                    showMessage('error', res.message);
                }
            }
        });
    });
    $(document).on('click', '.delete-job', function() {
        if (confirm('Are you really want to delete this job post?')) {
            let jobId = $(this).data('id');
            $.ajax({
                url: BASE_URL + '/admin/admin-ajax.php',
                type: 'post',
                data: { action: 'delete_job', id: jobId },
                success: function(response) {
                    let res = JSON.parse(response);
                    if (res.success) {
                        showMessage('success', res.message);
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        showMessage('error', res.message);
                    }
                }
            });
        }
    });

    $(document).on('click', '.action-btn', function() {
        let applicationId = $(this).data('id');
        let status = $(this).data('status');
        let newStatus = status === 'accept' ? 'accepted' : 'rejected';
        if (confirm('Are you sure you want to ' + status + ' this application?')) {
            $.ajax({
                url: BASE_URL + '/admin/admin-ajax.php',
                type: 'post',
                data: { action: 'update_application_status', id: applicationId, status: newStatus },
                success: function(response) {
                    let res = JSON.parse(response);
                    if (res.success) {
                        showMessage('success', res.message);
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        showMessage('error', res.message);
                    }   
                }
            });
        }
    });
     $(document).on('click', '.delete-application', function() {
        if (confirm('Are you really want to delete this Application?')) {
            let jobId = $(this).data('id');
            $.ajax({
                url: BASE_URL + '/admin/admin-ajax.php',
                type: 'post',
                data: { action: 'delete_application', id: jobId },
                success: function(response) {
                    let res = JSON.parse(response);
                    if (res.success) {
                        showMessage('success', res.message);
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        showMessage('error', res.message);
                    }
                }
            });
        }
    });
});