<?php
	$this->load->view('front/header');
?>

<div class="container mt-4">
  <div class="row">

    <?php
        if($booksData){
            foreach($booksData as $item){
    ?>
		<div class="col-md-4 mb-4">
			<div class="card">
				<div class="card-body">
					<h5 class="card-title"><?=$item->Title?></h5>
					<p class="card-text"><?=$item->Author?></p>
					<a href="homeController/bookDetail/<?= $item->Book_ID?>"><u>Read More</u></a>
				</div>
			</div>
		</div>
	<?php
			}
		}
	?>
    
  </div>
</div>