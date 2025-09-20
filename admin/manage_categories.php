<?php
session_start();
require_once '../classloader.php';

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'fiverr_administrator'])) {
  header("Location: login.php");
  exit();
}


// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['addCategoryBtn'])) {
    $name = trim($_POST['category_name']);
    $categoryObj->addCategory($name);
  }

  if (isset($_POST['addSubcategoryBtn'])) {
    $name = trim($_POST['subcategory_name']);
    $category_id = $_POST['parent_category'];
    $categoryObj->addSubcategory($category_id, $name);
  }

  if (isset($_POST['deleteCategoryBtn'])) {
    $categoryObj->deleteCategory($_POST['category_id']);
  }

  if (isset($_POST['deleteSubcategoryBtn'])) {
    $categoryObj->deleteSubcategory($_POST['subcategory_id']);
  }

  header("Location: manage_categories.php");
  exit();
}

$categories = $categoryObj->getAllCategories();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage Categories</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container mt-5">
    <h1>Manage Categories & Subcategories</h1>

    <div class="row mt-4">
      <div class="col-md-6">
        <h3>Add Category</h3>
        <form method="POST">
          <div class="form-group">
            <input type="text" name="category_name" class="form-control" placeholder="Category name" required>
          </div>
          <input type="submit" name="addCategoryBtn" class="btn btn-primary" value="Add Category">
        </form>
      </div>

      <div class="col-md-6">
        <h3>Add Subcategory</h3>
        <form method="POST">
          <div class="form-group">
            <select name="parent_category" class="form-control" required>
              <option value="">Select parent category</option>
              <?php foreach ($categories as $cat) { ?>
                <option value="<?php echo $cat['category_id']; ?>"><?php echo $cat['name']; ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <input type="text" name="subcategory_name" class="form-control" placeholder="Subcategory name" required>
          </div>
          <input type="submit" name="addSubcategoryBtn" class="btn btn-success" value="Add Subcategory">
        </form>
      </div>
    </div>

    <hr class="mt-5">

    <h3>All Categories</h3>
    <?php foreach ($categories as $cat) { ?>
      <div class="card mt-3">
        <div class="card-body">
          <h4><?php echo $cat['name']; ?></h4>
          <form method="POST" class="d-inline">
            <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
            <input type="submit" name="deleteCategoryBtn" class="btn btn-danger btn-sm" value="Delete Category">
          </form>

          <ul class="mt-3">
            <?php $subs = $categoryObj->getSubcategories($cat['category_id']); ?>
            <?php foreach ($subs as $sub) { ?>
              <li>
                <?php echo $sub['name']; ?>
                <form method="POST" class="d-inline">
                  <input type="hidden" name="subcategory_id" value="<?php echo $sub['subcategory_id']; ?>">
                  <input type="submit" name="deleteSubcategoryBtn" class="btn btn-outline-danger btn-sm" value="Delete">
                </form>
              </li>
            <?php } ?>
          </ul>
        </div>
      </div>
    <?php } ?>
  </div>
</body>
</html>
