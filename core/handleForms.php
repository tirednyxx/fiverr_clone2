<?php
require_once '../classes/User.php';
require_once '../classes/Proposal.php';
require_once '../classes/Offer.php';

$userObj = new User();
$proposalObj = new Proposal();
$offerObj = new Offer();

$userObj->startSession();

// LOGOUT
if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    header("Location: ../freelancer/login.php");
    exit();
}

// LOGIN
if (isset($_POST['loginUserBtn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($userObj->loginUser($email, $password)) {
        if ($userObj->isAdmin()) {
            header("Location: ../client/index.php");
        } else {
            header("Location: ../freelancer/index.php");
        }
    } else {
        $_SESSION['message'] = "Invalid credentials.";
        $_SESSION['status'] = "400";
        header("Location: ../freelancer/login.php");
    }
    exit();
}

// REGISTER
if (isset($_POST['insertNewUserBtn'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $contact_number = $_POST['contact_number'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $is_client = strpos($_SERVER['HTTP_REFERER'], 'client') !== false ? 1 : 0;

    if ($password !== $confirm_password) {
        $_SESSION['message'] = "Passwords do not match.";
        $_SESSION['status'] = "400";
        header("Location: ../freelancer/register.php");
        exit();
    }

    if ($userObj->usernameExists($username)) {
        $_SESSION['message'] = "Username already exists.";
        $_SESSION['status'] = "400";
        header("Location: ../freelancer/register.php");
        exit();
    }

    if ($userObj->registerUser($username, $email, $password, $contact_number, $is_client)) {
        $_SESSION['message'] = "Registration successful!";
        $_SESSION['status'] = "200";
        header("Location: ../freelancer/login.php");
    } else {
        $_SESSION['message'] = "Registration failed.";
        $_SESSION['status'] = "400";
        header("Location: ../freelancer/register.php");
    }
    exit();
}

// UPDATE PROFILE
if (isset($_POST['updateUserBtn'])) {
    $contact_number = $_POST['contact_number'];
    $bio_description = $_POST['bio_description'];
    $user_id = $_SESSION['user_id'];
    $display_picture = $_FILES['display_picture']['name'] ?? "";

    if (!empty($display_picture)) {
        $target_dir = "../images/";
        $target_file = $target_dir . basename($display_picture);
        move_uploaded_file($_FILES["display_picture"]["tmp_name"], $target_file);
    }

    $userObj->updateUser($contact_number, $bio_description, $user_id, $display_picture);
    $_SESSION['message'] = "Profile updated successfully!";
    $_SESSION['status'] = "200";

    if ($userObj->isAdmin()) {
        header("Location: ../client/profile.php");
    } else {
        header("Location: ../freelancer/profile.php");
    }
    exit();
}

// SUBMIT PROPOSAL
if (isset($_POST['insertNewProposalBtn'])) {
    $user_id = $_SESSION['user_id'];
    $description = $_POST['description'];
    $min_price = $_POST['min_price'];
    $max_price = $_POST['max_price'];
    $image = $_FILES['image']['name'];

    $target_dir = "../images/";
    $target_file = $target_dir . basename($image);
    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

    $proposalObj->insertProposal($user_id, $description, $min_price, $max_price, $image);
    $_SESSION['message'] = "Proposal submitted successfully!";
    $_SESSION['status'] = "200";
    header("Location: ../freelancer/index.php");
    exit();
}

// SUBMIT OFFER
if (isset($_POST['submitOfferBtn']) && in_array($_SESSION['role'], ['client', 'fiverr_administrator'])) {

    $user_id = $_SESSION['user_id'];
    $proposal_id = $_POST['proposal_id'];
    $description = $_POST['description'];

    if ($offerObj->hasDuplicateOffer($user_id, $proposal_id)) {
        $_SESSION['message'] = "You have already sent an offer for this proposal.";
        $_SESSION['status'] = "400";
        header("Location: ../client/index.php");
        exit();
    }

    $offerObj->submitOffer($user_id, $proposal_id, $description);
    $_SESSION['message'] = "Offer submitted successfully!";
    $_SESSION['status'] = "200";
    header("Location: ../client/index.php");
    exit();
}
?>
