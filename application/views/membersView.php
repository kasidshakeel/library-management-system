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
                                    <h4 class="card-Name mb-0 flex-grow-1">New Member</h4>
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
                                    <?= form_open('membersController/members')?>                                            
                                        <div class="row">
                                            
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="Name" name="Name" placeholder="Enter Name">
                                                    <label for="Name">Name</label>
                                                    <?= form_error('Name')?>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="Email" name="Email" placeholder="Enter Email">
                                                        <label for="Email">Email</label>
                                                        <?= form_error('Email')?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="Phone" name="Phone" placeholder="Enter Phone">
                                                    <label for="Phone">Phone</label>
                                                    <?= form_error('Phone')?>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="Password" name="Password" placeholder="Enter Password">
                                                    <label for="Password">Password</label>
                                                    <?= form_error('Password')?>
                                                </div>
                                            </div>

                                        </div>

                                        <div>
                                            <button type="submit" class="btn btn-primary w-md">Add Member</button>
                                        </div>
                                        
                                    <?= form_close()?>
                                </div>
                            </div> 
                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-12">
                        <div class="tp-cart-list table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="">Member ID</th>
                                        <th class="">Name</th>
                                        <th class="">Email</th>
                                        <th class="">Phone</th>
                                        <th class="">Memborship Date</th>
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
                                        elseif ($this->session->flashdata('members_upd_msg')){
                                            echo "<div class='alert alert-success'>". $this->session->flashdata('members_upd_msg') . "</div>";
                                        }
                                        elseif ($this->session->flashdata('members_err_msg')){
                                            echo "<div class='alert alert-danger'>". $this->session->flashdata('members_err_msg') . "</div>";
                                        }
                                        if($membersData){
                                            foreach($membersData as $item){
                                    ?>
                                    <tr>
                                        <!-- ID -->
                                        <td class=""><a href="#"><?=$item->Member_ID?></a></td>
                                        <!-- Name -->
                                        <td class=""><a href="#l"><?=$item->Name?></a></td>
                                        <!-- Email -->
                                        <td class=""><span><?=$item->Email?></span></td>
                                        <!-- Phone -->
                                        <td class=""><span><?=$item->Phone?></span></td>
                                        <!-- Phone -->
                                        <td class=""><span><?=$item->Membership_date?></span></td>
                                        
                                        <!-- action -->
                                        <td class="tp-cart-action">
                                            <a class="tp-cart-action-btn" onclick="editMember('<?=$item->Member_ID?>','<?=$item->Name?>','<?=$item->Email?>','<?=$item->Phone?>')">
                                                <span>Edit</span>
                                            </a><br>
                                            <a class="tp-cart-action-btn" href="membersController/removeMembers/<?=$item->Member_ID?>">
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
                                                No members
                                            </td>
                                        </tr>
                                    </tr>
                                    <?php        
                                        }
                                    ?>
                                </tbody>
                            </table>
                            <div id="editForm" style="display:none; margin-top:30px;">
                                <h4>Update Member</h4>

                                <?= form_open('membersController/updateMember') ?>

                                <input type="hidden" name="Member_ID" id="editMemberID">

                                <div class="row">

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="editName" name="Name">
                                            <label>Name</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="editEmail" name="Email">
                                            <label>Email</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="editPhone" name="Phone">
                                            <label>Phone</label>
                                        </div>
                                    </div>

                                </div>
                                <button type="submit" class="btn btn-success">Update Member</button>
                                <?= form_close() ?>

                            </div>
                        </div>
                        
                    </div>
                </div>
                <!-- container-fluid -->
            </div>
        <!-- End Page-content -->
<?php
	$this->load->view('footerView');
?>
