<?php
	$this->load->view('front/header');
?>
<div class="container mt-5">
    <div class="card mb-3 w-100">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="..." class="img-fluid rounded-start" alt="Book Cover">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <?php
                        if($bookData){
                            foreach($bookData as $item){
                    ?>
                    <p class="card-text"><strong>Book ID:</strong> <?=$item->Book_ID?></p>
                    <p class="card-text"><strong>Title:</strong> <?=$item->Title?></p>
                    <p class="card-text"><strong>Author:</strong> <?=$item->Author?></p>
                    <p class="card-text"><strong>Publisher:</strong> <?=$item->Publisher?></p>
                    <p class="card-text"><strong>Quantity:</strong> <?=$item->Quantity?></p>
                    <?=form_open('homeController/issueBook')?>
                        <input type="hidden" name="Book_ID" value="<?=$item->Book_ID?>">
                        <button type="submit" class="btn btn-success">Issue Book</button>
                    <?=form_open()?>
                    <?php
                            }
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>