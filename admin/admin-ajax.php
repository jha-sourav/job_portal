<?php

require_once '../connection.php'; // Include your connection file

class AdminAjaxHandler
{
    private $conn;

    public function __construct($conn)
    {
        session_start();
        $this->conn = $conn; // Assuming $conn is defined in connection.php
        $this->handleRequest();
    }

    private function handleRequest()
    {
        if (isset($_POST['action'])) {
            $action = $_POST['action'];
            if (method_exists($this, $action)) {
                $this->$action();
            } else {
                echo json_encode(['message' => 'Invalid action']);
            }
        } else {
            echo json_encode(['message' => 'No action specified']);
        }
    }

    private function add_job(){
        try {
            $title = $_POST['title'];
            $vacancy = $_POST['vacancy'];
            $description = $_POST['description'];
            $salary = $_POST['salary'];
            $location = $_POST['location'];
            $skills_required = $_POST['skills_required'];
            $shift = $_POST['shift'];
            $employement_type = $_POST['employement_type'];
            $experience = $_POST['experience'];
            $candidate_type = $_POST['candidate_type'];
            $json_skills = json_encode($skills_required);
            $admin_id = $_SESSION['user']['id'];

            $stmt = $this->conn->prepare("INSERT INTO job_post (title, vacancy, description, salary, shift, location, skills_required, employement_type, experience, candidate_type, created_by, created, updated) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
            $stmt->bind_param("sissssssssi", $title, $vacancy, $description, $salary, $shift, $location, $json_skills, $employement_type, $experience, $candidate_type, $admin_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                // $_SESSION['response'] = ['status' => 'success', 'message' => 'Job added successfully.'];
                echo json_encode(['success' => true, 'message' => 'Job added successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add job']);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }    

    private function edit_job(){
        // Implement edit job functionality
        try {
            $title = $_POST['title'];
            $vacancy = $_POST['vacancy'];
            $description = $_POST['description'];
            $salary = $_POST['salary'];
            $location = $_POST['location'];
            $skills_required = $_POST['skills_required'];
            $shift = $_POST['shift'];
            $employement_type = $_POST['employement_type'];
            $experience = $_POST['experience'];
            $candidate_type = $_POST['candidate_type'];
            $json_skills = json_encode($skills_required);

            $job_id = $_POST['id']; 
            $stmt = $this->conn->prepare("UPDATE job_post SET title=?, vacancy=?, description=?, salary=?, shift=?, location=?, skills_required=?, employement_type=?, experience=?, candidate_type=?, updated=NOW() WHERE id=?");
            $stmt->bind_param("sissssssssi", $title, $vacancy, $description, $salary, $shift, $location, $json_skills, $employement_type, $experience, $candidate_type, $job_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Job updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update job']);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function delete_job(){
        try {
            $job_id = $_POST['id'];
            $stmt = $this->conn->prepare("DELETE FROM job_post WHERE id = ?");
            $stmt->bind_param("i", $job_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Job deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete job']);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function update_application_status(){
        try {
            $application_id = $_POST['id'];
            $status = $_POST['status'];

            $stmt = $this->conn->prepare("UPDATE applicant SET status = ?, updated = NOW() WHERE id = ?");
            $stmt->bind_param("si", $status, $application_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Application status updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update application status']);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function delete_application(){
        try {
            $job_id = $_POST['id'];
            // get resume filename/path from DB and delete the file from server
            $stmt_sel = $this->conn->prepare("SELECT resume FROM applicant WHERE id = ?");
            $stmt_sel->bind_param("i", $job_id);
            $stmt_sel->execute();
            $res = $stmt_sel->get_result();
            if ($res && $row = $res->fetch_assoc()) {
                $resume = $row['resume'];
                if (!empty($resume)) {
                    // Adjust this upload directory to match your project structure
                    $uploadDir = dirname(__DIR__) . '\uploads\resumes';
                    // If stored as a filename, build path; if stored as absolute path, use it (sanitize with basename when appropriate)
                    $filePath = (strpos($resume, DIRECTORY_SEPARATOR) === false) ? $uploadDir . DIRECTORY_SEPARATOR . basename($resume) : $resume;
                    // Resolve real path if possible
                    $realFilePath = realpath($filePath) ?: $filePath;
                    // Safety: ensure file is within the uploads directory when expected
                    if (file_exists($realFilePath)) {
                        @unlink($realFilePath);
                    }
                }
            }
            $stmt_sel->close();
            $stmt = $this->conn->prepare("DELETE FROM applicant WHERE id = ?");
            $stmt->bind_param("i", $job_id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Apllication deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete Apllication']);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    // Add more actions as needed
}

new AdminAjaxHandler($conn);
