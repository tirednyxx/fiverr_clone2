<?php
session_start();
require_once 'classloader.php';
include '../includes/navbar.php';

if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
  exit();
}

if (!$userObj->isAdmin()) {
  header("Location: ../freelancer/index.php");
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
    <div class="display-4 text-center">
      Hello there and welcome! <span class="text-success"><?php echo $_SESSION['username']; ?></span>. Double click to edit your offers and then press enter to save!
    </div>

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
      <div class="col-md-12">
        <?php $getProposals = $proposalObj->getProposals(); ?>
        <?php foreach ($getProposals as $proposal) { ?>
        <div class="card shadow mt-4 mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <h2><a href="other_profile_view.php?user_id=<?php echo $proposal['user_id']; ?>"><?php echo $proposal['username']; ?></a></h2>
                <img src="<?php echo '../images/' . $proposal['image']; ?>" class="img-fluid" alt="">
                <p class="mt-4 mb-4"><?php echo $proposal['description']; ?></p>
                <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</i></h4>

                <?php
                $assigned = $proposalObj->getAssignedCategories($proposal['proposal_id']);
                foreach ($assigned as $item) {
                  echo "<span class='badge badge-info'>{$item['category_name']} > {$item['subcategory_name']}</span> ";
                }
                ?>
              </div>
              <div class="col-md-6">
                <div class="card" style="height: 600px;">
                  <div class="card-header"><h2>All Offers</h2></div>
                  <div class="card-body overflow-auto">
                    <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
                    <?php foreach ($getOffersByProposalID as $offer) { ?>
                    <div class="offer">
                      <h4><?php echo $offer['username']; ?> <span class="text-primary">( <?php echo $offer['contact_number']; ?> )</span></h4>
                      <small><i><?php echo $offer['offer_date_added']; ?></i></small>
                      <p><?php echo $offer['description']; ?></p>

                      <?php if ($offer['user_id'] == $_SESSION['user_id']) { ?>
                      <form action="core/handleForms.php" method="POST">
                        <input type="hidden" name="offer_id" value="<?php echo $offer['offer_id']; ?>">
                        <input type="submit" class="btn btn-danger" name="deleteOfferBtn" value="Delete">
                      </form>

                      <form action="core/handleForms.php" method="POST" class="updateOfferForm d-none">
                        <div class="form-group">
                          <label>Description</label>
                          <input type="text" class="form-control" name="description" value="<?php echo $offer['description']; ?>">
                          <input type="hidden" name="offer_id" value="<?php echo $offer['offer_id']; ?>">
                          <input type="submit" class="btn btn-primary form-control" name="updateOfferBtn" value="Update">
                        </div>
                      </form>
                      <?php } ?>
                      <hr>
                    </div>
                    <?php } ?>
                  </div>

                  <div class="card-footer">
                    <form action="project_offers_submitted.php" method="POST">
                      <div class="form-group">
                        <label>Description</label>
                        <input type="text" class="form-control" name="description" required>
                        <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                        <input type="submit" class="btn btn-primary float-right mt-4" name="insertOfferBtn" value="Submit Offer">
                      </div>
                    </form>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <script>
    $('.offer').on('dblclick', function () {
      $(this).find('.updateOfferForm').toggleClass('d-none');
    });
  </script>
</body>
</html>
