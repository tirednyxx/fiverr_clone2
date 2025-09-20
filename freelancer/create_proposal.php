<?php
session_start();
require_once '../classloader.php';

if (!in_array($_SESSION['role'], ['freelancer', 'fiverr_administrator'])) {
  header("Location: ../index.php");
  exit();
}

$categories = $categoryObj->getAllCategories();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submitProposalBtn'])) {
  $description = trim($_POST['description']);
  $category_id = $_POST['category_id'];
  $subcategory_id = $_POST['subcategory_id'];
  $user_id = $_SESSION['user_id'];

  $proposalObj->createProposal($description, $user_id, $category_id, $subcategory_id);
  $_SESSION['message'] = "Proposal submitted!";
  header("Location: profile.php");
  exit();
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Create Proposal</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
</head>
<body>
  <div class="container mt-5">
    <h2>Create a Proposal</h2>
    <form method="POST">
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" required></textarea>
      </div>

      <div class="form-group">
        <label>Category</label>
        <select name="category_id" class="form-control category-select" required>
          <option value="">Select Category</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['category_id']; ?>"><?php echo $cat['name']; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Subcategory</label>
        <select name="subcategory_id" class="form-control subcategory-select" required>
          <option value="">Select Subcategory</option>
        </select>
      </div>

      <input type="submit" name="submitProposalBtn" class="btn btn-primary" value="Submit Proposal">
    </form>
  </div>

  <script>
    $('.category-select').on('change', function () {
      const categoryId = $(this).val();
      $.ajax({
        url: '../core/fetch_subcategories.php',
        method: 'POST',
        data: { category_id: categoryId },
        success: function (data) {
          $('.subcategory-select').html(data);
        }
      });
    });
  </script>
</body>
</html>
