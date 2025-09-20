<?php
if (!isset($categoryObj)) {
  require_once '../classloader.php';
}
$categories = $categoryObj->getAllCategories();
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="../index.php">Fiverr Clone</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarContent">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="categoryDropdown" role="button" data-toggle="dropdown">
          Categories
        </a>
        <div class="dropdown-menu">
          <?php foreach ($categories as $cat): ?>
            <?php $subs = $categoryObj->getSubcategories($cat['category_id']); ?>
            <div class="dropdown-submenu">
              <a class="dropdown-item dropdown-toggle" href="#"><?php echo $cat['name']; ?></a>
              <ul class="dropdown-menu">
                <?php foreach ($subs as $sub): ?>
                  <li>
                    <a class="dropdown-item" href="../search.php?subcategory_id=<?php echo $sub['subcategory_id']; ?>">
                      <?php echo $sub['name']; ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <?php if (isset($_SESSION['username'])): ?>
        <li class="nav-item">
          <span class="nav-link">Welcome, <?php echo $_SESSION['username']; ?></span>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../logout.php">Logout</a>
        </li>
      <?php else: ?>
        <li class="nav-item">
          <a class="nav-link" href="../client/login.php">Login</a>
        </li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<!-- Optional CSS for nested dropdowns -->
<style>
.dropdown-submenu {
  position: relative;
}
.dropdown-submenu > .dropdown-menu {
  top: 0;
  left: 100%;
  margin-top: -1px;
}
</style>

<!-- Optional JS for nested dropdowns -->
<script>
$(document).ready(function () {
  $('.dropdown-submenu a.dropdown-toggle').on("click", function (e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).next('.dropdown-menu').toggle();
  });
});
</script>
