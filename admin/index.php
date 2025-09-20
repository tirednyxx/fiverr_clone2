
<?php
session_start();
require_once '../classloader.php';
include '../includes/navbar.php';

// Access control: only admin can view this page
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'fiverr_administrator'])) {
  header("Location: login.php");
  exit();
}



$proposals = $proposalObj->getProposals();
$categories = $categoryObj->getAllCategories();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Panel - Assign Categories</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
</head>
<body>
  <div class="container mt-5">
    <h1>Assign Categories to Proposals</h1>
        <a href="logout.php" class="btn btn-outline-danger float-right">Logout</a>

    <?php if (empty($proposals)): ?>
      <div class="alert alert-info">No proposals available.</div>
    <?php else: ?>
      <?php foreach ($proposals as $proposal): ?>
        <div class="card mt-4">
          <div class="card-body">
            <h4><?php echo htmlspecialchars($proposal['description']); ?></h4>
            <p><strong>Freelancer:</strong> <?php echo htmlspecialchars($proposal['username']); ?></p>

            <form action="core/handleForms.php" method="POST">
              <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">

              <div class="form-group">
                <label>Category</label>
                <select name="category_id" class="form-control category-select" data-proposal="<?php echo $proposal['proposal_id']; ?>">
                  <option value="">Select Category</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group subcategory-group" id="subcat-<?php echo $proposal['proposal_id']; ?>" style="display:none;">
                <label>Subcategory</label>
                <select name="subcategory_id" class="form-control">
                  <option value="">Select Subcategory</option>
                </select>
              </div>

              <input type="submit" name="assignCategoryBtn" class="btn btn-primary" value="Assign">
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <script>
    $(document).ready(function () {
      $('.category-select').on('change', function () {
        const categoryId = $(this).val();
        const proposalId = $(this).data('proposal');
        const subcatGroup = $('#subcat-' + proposalId);
        const subcatSelect = subcatGroup.find('select');

        if (categoryId) {
          $.ajax({
            url: 'core/fetch_subcategories.php',
            method: 'POST',
            data: { category_id: categoryId },
            success: function (data) {
              subcatSelect.html(data);
              subcatGroup.show();
            },
            error: function () {
              subcatSelect.html('<option value="">Error loading subcategories</option>');
              subcatGroup.show();
            }
          });
        } else {
          subcatGroup.hide();
          subcatSelect.html('<option value="">Select Subcategory</option>');
        }
      });
    });
  </script>
</body>
</html>
