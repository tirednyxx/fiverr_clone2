<?php require_once 'classloader.php'; ?>
<?php  
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit();
}

if ($userObj->isAdmin()) {
  header("Location: ../client/index.php");
  exit();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: "Arial";
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  <div class="container-fluid">
    <div class="display-4 text-center">Offers from Clients</div>

    <div class="text-center">
      <?php  
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          $color = $_SESSION['status'] == "200" ? "green" : "red";
          echo "<h1 style='color: $color;'>{$_SESSION['message']}</h1>";
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        }
      ?>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-10">
        <?php $getProposalsByUserID = $proposalObj->getProposalsByUserID($_SESSION['user_id']); ?>
        <?php foreach ($getProposalsByUserID as $proposal) { ?>
        <div class="card shadow mt-4 mb-4">
          <div class="card-body">
            <h2><?php echo $proposal['description']; ?></h2>
            <img src="<?php echo "../images/" . $proposal['image']; ?>" class="img-fluid mb-3" alt="">
            <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</i></h4>
            <hr>
            <h3>Offers Received:</h3>
            <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
            <?php if (count($getOffersByProposalID) === 0) { ?>
              <p>No offers yet.</p>
            <?php } else { ?>
              <?php foreach ($getOffersByProposalID as $offer) { ?>
              <div class="offer">
                <h4><?php echo $offer['username']; ?> <span class="text-primary">( <?php echo $offer['contact_number']; ?> )</span></h4>
                <small><i><?php echo $offer['offer_date_added']; ?></i></small>
                <p><?php echo $offer['description']; ?></p>
                <hr>
              </div>
              <?php } ?>
            <?php } ?>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</body>
</html>
