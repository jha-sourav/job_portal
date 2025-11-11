<?php

require_once 'connection.php'; // Include your connection file

class AjaxHandler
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

    private function login()
    {
        try {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $hashed_password = md5($password);
            if (isset($_POST['role'])) {
                $role = $_POST['role'];
            } else {
                $role = 'hr';
            }

            $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ? AND password = ? AND role = ?");
            $stmt->bind_param("sss", $email, $hashed_password, $role);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $_SESSION['user'] = $result->fetch_assoc();
                $_SESSION['response'] = ['status' => 'success', 'message' => 'Login Successful.'];

                echo json_encode(['success' => true, 'message' => 'Login successful']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    private function register()
    {
        try {
            $firstname = $_POST['firstname'];
            $lastname = $_POST['lastname'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $role = $_POST['role'];
            $password = $_POST['password'];
            $confpassword = $_POST['confpassword'];
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['success' => false, 'message' => 'Invalid email format']);
                return;
            }
            if ($password !== $confpassword) {
                echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
                return;
            }
            $hashed_password = md5($password);

            $stmt = $this->conn->prepare("INSERT INTO users (firstname, lastname, email, phone, password, role, created, updated) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
            $stmt->bind_param("ssssss", $firstname, $lastname, $email, $phone, $hashed_password, $role);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $_SESSION['response'] = ['status' => 'success', 'message' => 'Registration successful. Please login to continue.'];
                echo json_encode(['success' => true, 'message' => 'Registration successful']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Registration failed']);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    private function apply_job()
    {
        try {
            $job_id = $_POST['job_id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            // handle resume file upload
            if (!isset($_FILES['resume']) || $_FILES['resume']['error'] === UPLOAD_ERR_NO_FILE) {
                echo json_encode(['success' => false, 'message' => 'Resume file is required']);
                return;
            }

            $file = $_FILES['resume'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                echo json_encode(['success' => false, 'message' => 'File upload error']);
                return;
            }

            $allowed = ['pdf', 'doc', 'docx'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $maxSize = 2 * 1024 * 1024; // 2MB

            if (!in_array($ext, $allowed)) {
                echo json_encode(['success' => false, 'message' => 'Invalid file type. Allowed: pdf, doc, docx']);
                return;
            }
            if ($file['size'] > $maxSize) {
                echo json_encode(['success' => false, 'message' => 'File too large. Max 2MB']);
                return;
            }

            $uploadDir = __DIR__ . '/uploads/resumes/';
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                    echo json_encode(['success' => false, 'message' => 'Failed to create upload directory']);
                    return;
                }
            }

            $filename = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $destination = $uploadDir . $filename;

            if (!move_uploaded_file($file['tmp_name'], $destination)) {
                echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file']);
                return;
            }

            // store relative path to DB
            $resume = 'uploads/resumes/' . $filename;

            $stmt = $this->conn->prepare("INSERT INTO applicant (job_id, name, email, phone, resume, created) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("issss", $job_id, $name, $email, $phone, $resume);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $_SESSION['response'] = ['status' => 'success', 'message' => 'Application submitted successfully.'];
                echo json_encode(['success' => true, 'message' => 'Application submitted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to submit application']);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    private function send_mail($to, $subject, $message, $from = null)
    {
        // Implement email sending functionality
        try {
            // Use provided parameters if given, otherwise fall back to POST values
            $to = is_string($to) ? trim($to) : (isset($_POST['to']) ? trim($_POST['to']) : '');
            $subject = is_string($subject) ? trim($subject) : (isset($_POST['subject']) ? trim($_POST['subject']) : '');
            $message = is_string($message) ? trim($message) : (isset($_POST['message']) ? trim($_POST['message']) : '');

            // If we don't have required params from arguments or POST, return error
            if ($to === '' || $subject === '' || $message === '') {
                $response = ['success' => false, 'message' => 'Missing required parameters (to, subject, message)'];
                return $response;
            }

            // Prevent header injection
            $prevent_injection = function ($str) {
                return (strpos($str, "\r") === false && strpos($str, "\n") === false);
            };

            if (!$prevent_injection($subject) || ($from !== null && $from !== '' && !$prevent_injection($from))) {
                $response = ['success' => false, 'message' => 'Invalid input (header injection detected)'];
                return $response;
            }

            // Build headers
            $headers = [];
            $hostname = isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : 'localhost';
            $headers[] = 'From: no-reply@' . $hostname;
            
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-Type: text/html; charset=UTF-8';

            // Prepare body (allow HTML but escape to avoid unexpected tags; preserve line breaks)
            $body = nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));

            // Use PHP mail() to send
            $sent = mail($to, $subject, $body, implode("\r\n", $headers));

            if ($sent) {
                $response = ['success' => true, 'message' => 'Email sent successfully'];
            } else {
                $response = ['success' => false, 'message' => 'Failed to send email'];
            }

            return $response;
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
            return $response;
        }
    }

    private function logout()
    {
        session_destroy();
        $_SESSION['response'] = ['status' => 'success', 'message' => 'Logged out successfully.'];
        echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
    }

    // Add more actions as needed
}

new AjaxHandler($conn);
