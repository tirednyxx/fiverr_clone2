<?php
session_start();
require_once 'classloader.php';

// Ensure only freelancers can access
if (!$userObj->isLoggedIn() || $userObj->isAdmin()) {
    header("Location: ../client/login.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['insertNewProposalBtn'])) {
    $description = $_POST['description'] ?? '';
    $min_price = $_POST['min_price'] ?? '';
    $max_price = $_POST['max_price'] ?? '';
    $user_id = $_SESSION['user_id'];
    $imageName = ''; // Default to empty string

    // Handle optional image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $targetFilePath = $uploadDir . $fileName;

        if (move_uploaded_file($fileTmpPath, $targetFilePath)) {
            $imageName = $fileName;
        } else {
            $_SESSION['message'] = "Image upload failed, but proposal saved.";
            $_SESSION['status'] = "200"; // Not fatal
        }
    }

    // Save proposal with or without image
    $insertSuccess = $proposalObj->insertProposal($user_id, $description, $min_price, $max_price, $imageName);

    if ($insertSuccess) {
        $_SESSION['message'] = "Proposal submitted successfully!";
        $_SESSION['status'] = "200";
    } else {
        $_SESSION['message'] = "Failed to save proposal to database.";
        $_SESSION['status'] = "500";
    }

    header("Location: index.php");
    exit();
} else {
    $_SESSION['message'] = "Invalid form submission.";
    $_SESSION['status'] = "400";
    header("Location: index.php");
    exit();
}
