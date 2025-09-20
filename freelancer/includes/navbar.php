<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.php">Freelancer Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="your_proposals.php">Your Proposals</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="offer_from_clients.php">Offers from Clients</a>
      </li>
    </ul>
    <span class="navbar-text text-white mr-3">
      Logged in as <strong><?php echo $_SESSION['username']; ?></strong>
    </span>
    <a href="../core/handleForms.php?logoutUserBtn=true" class="btn btn-outline-light">Logout</a>
  </div>
</nav>
