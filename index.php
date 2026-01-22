<?php 
$path_prefix ='';
include 'includes/header.php';?>
<!-- reserved for includes header -->
<body>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-9 col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h3 class="text-center mb-4">Connexion / Inscription</h3>
          <a href="pages/usersList.php">Liste</a>
          <form class="row g-3" method='POST' action='controller/controllerUsers.php'>
            <div class="col-md-6">
              <label for="inputNom" class="form-label">Nom</label>
              <input type="text" class="form-control" id="inputNom" name="nom" required>
            </div>
            <div class="col-md-6">
              <label for="inputPrenom" class="form-label">Prénom</label>
              <input type="text" class="form-control" id="inputPrenom" name="prenom" required>
            </div>
            <div class="col-md-6">
              <label for="inputPseudo" class="form-label">Pseudo</label>
              <input type="text" class="form-control" id="inputPseudo" name="pseudo" required>
            </div>
            <div class="col-md-6">
              <label for="inputPoste" class="form-label">Poste</label>
              <input type="text" class="form-control" id="inputPoste" name="poste">
            </div>
            <div class="col-md-6">
              <label for="inputMinistere" class="form-label">Ministère</label>
              <input type="text" class="form-control" id="inputMinistere" name="ministere">
            </div>
            <div class="col-md-6">
              <label for="inputEtat" class="form-label">Etat</label>
              <input type="text" class="form-control" id="inputEtat" name="etat">
            </div>
            <div class="col-12">
              <label for="inputPassword" class="form-label">Mot de passe</label>
              <input type="password" class="form-control" id="inputPassword" name="password" required>
            </div>
            <div class="d-grid gap-2 col-12">
              <button type="submit" class="btn btn-primary">Soumettre</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
<!-- reserved for future footer -->
</html>





