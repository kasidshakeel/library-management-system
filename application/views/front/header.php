<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library</title>
    <base href="<?= base_url(); ?>">
    <?php
		  $this->load->view('front/links');
		?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active" href="homeController">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?=$this->session->userdata('Member_ID') ? 'homeController/books' : 'userController/login'?>">Books</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?=$this->session->userdata('Member_ID') ? 'homeController/issued' : 'userController/login'?>">Issued Books</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-danger" href="<?=$this->session->userdata('Member_ID') ? 'userController/logout' : 'userController/login'?>"><?=$this->session->userdata('Member_ID') ? $this->session->userdata('Name') : 'Login'?></a>
        </li>

      </ul>
    </div>

  </div>
</nav>
