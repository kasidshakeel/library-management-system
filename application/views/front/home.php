<?php
	$this->load->view('front/header');
?>

<div class="container d-flex justify-content-center align-items-center" style="height:80vh;">

    <div class="text-center">

        <h2 class="mb-4" style="font-weight:bold; color:blue">Welcome to Library System</h2>

        <div class="d-grid gap-3 col-6 mx-auto">
            <a href="<?=$this->session->userdata('Member_ID') ? 'homeController/books' : 'userController/login'?>" class="btn btn-success">Books</a>
            <a href="<?=$this->session->userdata('Member_ID') ? 'homeController/issued' : 'userController/login'?>" class="btn btn-warning">Issued Books</a>
        </div>
    </div>

</div>

</body>
</html>