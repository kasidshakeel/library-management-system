<?php
	$this->load->view('headerView');
?>
        <div class="main-content">

            <div class="page-content m-3">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header border-0 align-items-center d-flex pb-3">
                                    <h4 class="card-title mb-0 flex-grow-1">Add New Books</h4>
                                </div>
                                <div class="card-body">

                                    <?php
                                    if ($this->session->flashdata('successMsg')) {
                                    ?>
                                    <div class="alert alert-success">
                                        <?= $this->session->flashdata('successMsg');?>
                                    </div>

                                    <?php        
                                    }
                                    ?>
                                    <?= form_open('booksController/books')?>                                            
                                        <div class="row">
                                            
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="Title" name="Title" placeholder="Enter Title">
                                                    <label for="Title">Title</label>
                                                    <?= form_error('Title')?>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="Author" name="Author" placeholder="Enter Author">
                                                        <label for="Author">Author</label>
                                                        <?= form_error('Author')?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="Publisher" name="Publisher" placeholder="Enter Publisher">
                                                    <label for="Publisher">Publisher</label>
                                                    <?= form_error('Publisher')?>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="number" class="form-control" id="Quantity" name="Quantity" placeholder="Enter Quantity">
                                                    <label for="Quantity">Quantity</label>
                                                    <?= form_error('Quantity')?>
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <button type="submit" class="btn btn-primary w-md">Add Book</button>
                                        </div>
                                        
                                    <?= form_close()?>
                                </div>
                                <!-- end card body -->
                            </div> 
                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-12">
                        <div class="tp-cart-list table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="">Book ID</th>
                                        <th class="">Title</th>
                                        <th class="">Author</th>
                                        <th class="">Publisher</th>
                                        <th class="">Quantity</th>
                                        <th class="">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        
                                        if ($this->session->flashdata('avl_msg')) {
                                            echo "<div class='alert alert-danger'>". $this->session->flashdata('avl_msg') . "</div>";
                                        }
                                        elseif ($this->session->flashdata('add_msg')){
                                            echo "<div class='alert alert-success'>". $this->session->flashdata('add_msg') . "</div>";
                                        }
                                        elseif ($this->session->flashdata('books_upd_msg')){
                                            echo "<div class='alert alert-success'>". $this->session->flashdata('books_upd_msg') . "</div>";
                                        }
                                        elseif ($this->session->flashdata('books_err_msg')){
                                            echo "<div class='alert alert-danger'>". $this->session->flashdata('books_err_msg') . "</div>";
                                        }
                                        if($booksData){
                                            foreach($booksData as $item){
                                    ?>
                                    <tr>
                                        <!-- ID -->
                                        <td class=""><a href="#"><?=$item->Book_ID?></a></td>
                                        <!-- title -->
                                        <td class=""><a href="#l"><?=$item->Title?></a></td>
                                            
                                        <!-- Author -->
                                        <td class=""><span><?=$item->Author?></span></td>
                                        <!-- Publisher -->
                                        <td class=""><span><?=$item->Publisher?></span></td>
                                        <!-- quantity -->
                                        <td class=""><span><?=$item->Quantity?></span></td>
                                        <!-- action -->
                                        <td class="tp-cart-action">
                                            <a class="tp-cart-action-btn" onclick="editBook('<?=$item->Book_ID?>','<?=$item->Title?>','<?=$item->Author?>','<?=$item->Publisher?>','<?=$item->Quantity?>')">
                                                <span>Edit</span>
                                            </a><br>
                                            <a class="tp-cart-action-btn" href="booksController/removeBooks/<?=$item->Book_ID?>">
                                                <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9.53033 1.53033C9.82322 1.23744 9.82322 0.762563 9.53033 0.46967C9.23744 0.176777 8.76256 0.176777 8.46967 0.46967L5 3.93934L1.53033 0.46967C1.23744 0.176777 0.762563 0.176777 0.46967 0.46967C0.176777 0.762563 0.176777 1.23744 0.46967 1.53033L3.93934 5L0.46967 8.46967C0.176777 8.76256 0.176777 9.23744 0.46967 9.53033C0.762563 9.82322 1.23744 9.82322 1.53033 9.53033L5 6.06066L8.46967 9.53033C8.76256 9.82322 9.23744 9.82322 9.53033 9.53033C9.82322 9.23744 9.82322 8.76256 9.53033 8.46967L6.06066 5L9.53033 1.53033Z" fill="currentColor"/>
                                                </svg>
                                                <span>Remove</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                            }
                                        }
                                        else {?>
                                    <tr>
                                        <tr style="height:150px;">
                                            <td colspan="4" class="text-center align-middle py-4 fw-semibold text-muted">
                                                No Books
                                            </td>
                                        </tr>
                                    </tr>
                                    <?php        
                                        }
                                    ?>
                                </tbody>
                            </table>

                            <div id="editForm" style="display:none; margin-top:30px;">
                                <h4>Update Book</h4>

                                <?= form_open('booksController/updateBook') ?>

                                <input type="hidden" name="Book_ID" id="editBookID">

                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="editTitle" name="Title">
                                            <label>Title</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="editAuthor" name="Author">
                                            <label>Author</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="editPublisher" name="Publisher">
                                            <label>Publisher</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="editQuantity" name="Quantity">
                                            <label>Quantity</label>
                                        </div>
                                    </div>

                                </div>
                                <button type="submit" class="btn btn-success">Update Book</button>
                                <?= form_close() ?>

                            </div>

                        </div>
                        
                    </div>
                </div>
                
            </div>

<?php
	$this->load->view('footerView');
?>