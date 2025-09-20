if (isset($_POST['assignCategoryBtn'])) {
  $proposal_id = $_POST['proposal_id'];
  $category_id = $_POST['category_id'];
  $subcategory_id = $_POST['subcategory_id'] ?? null;

  $success = $proposalObj->assignCategory($proposal_id, $category_id, $subcategory_id);

  $_SESSION['message'] = $success ? "Category assigned!" : "Failed to assign.";
  $_SESSION['status'] = $success ? "200" : "500";
  header("Location: ../index.php");
  exit();
}
