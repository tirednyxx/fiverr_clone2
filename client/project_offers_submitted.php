<?php
session_start();
require_once 'classloader.php';

if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit();
}

if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['insertOfferBtn'])) {
  $user_id = $_SESSION['user_id'];
  $proposal_id = $_POST['proposal_id'] ?? null;
  $description = trim($_POST['description'] ?? '');

  if (empty($proposal_id) || empty($description)) {
    $_SESSION['message'] = "Missing proposal ID or description.";
    $_SESSION['status'] = "400";
    header("Location: index.php");
    exit();
  }

  if ($offerObj->hasDuplicateOffer($user_id, $proposal_id)) {
    $_SESSION['message'] = "You have already submitted an offer for this proposal.";
    $_SESSION['status'] = "400";
    header("Location: index.php");
    exit();
  }

  $success = $offerObj->submitOffer($user_id, $proposal_id, $description);

  if ($success) {
    $_SESSION['message'] = "Offer submitted successfully!";
    $_SESSION['status'] = "200";
  } else {
    $_SESSION['message'] = "Failed to submit offer.";
    $_SESSION['status'] = "500";
  }

  header("Location: index.php");
  exit();
} else {
  $_SESSION['message'] = "Invalid offer submission.";
  $_SESSION['status'] = "400";
  header("Location: index.php");
  exit();
}
