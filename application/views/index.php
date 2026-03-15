<?php
	$this->load->view('headerView');
?>

            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">
                        <div class="card text-center">
                            <div class="card-header">
                                Books
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Check & Update Books</h5>
                                    <p class="card-text"></p>
                                    <a href="booksController/books" class="btn btn-primary">Click here to see list</a>
                            </div>
                        </div>

                        <div class="card text-center">
                            <div class="card-header">
                                Members
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Check & Update Members</h5>
                                <p class="card-text"></p>
                                <a href="membersController/members" class="btn btn-primary">Click here to see list</a>
                            </div>
                            <div class="card-footer text-muted">
                                    
                            </div>
                        </div>

                        <div class="card text-center">
                            <div class="card-header">
                                Issued Books
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Check & Update Issued Books</h5>
                                <p class="card-text"></p>
                                <a href="issuedController/issued" class="btn btn-primary">Click here to see list</a>
                            </div>
                            <div class="card-footer text-muted">
                                
                            </div>
                        </div>
                    </div>
                </div>
<?php
	$this->load->view('footerView');
?>