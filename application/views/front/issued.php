<?php
	$this->load->view('front/header');
?>
<div class="col-xl-12 col-lg-12">
        <div class="tp-cart-list table-responsive m-5">
            <table class="table">
                <thead>
                    <tr>
                        <th class="">Issue ID</th>
                        <th class="">Member</th>
                        <th class="">Book</th>
                        <th class="">Issued Date</th>
                        <th class="">Action</th>
                    </tr>
                </thead>
                <tbody>
                        
                    <?php
                        if($issuedBook){
                            foreach($issuedBook as $item){
                    ?>
                    <tr>
						<td class=""><a href="#"><?=$item->Issue_ID?></a></td>
                        <td class=""><a href="#"><?=$item->Member?></a></td>
                        <td class=""><a href="#"><?=$item->Book?></a></td>
                        <td class=""><span><?=$item->Issue_Date?></span></td>
                        <td class="tp-cart-action">
                            <a class="tp-cart-action-btn" href="homeController/returnBook/<?=$item->Issue_ID?>">
                                <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9.53033 1.53033C9.82322 1.23744 9.82322 0.762563 9.53033 0.46967C9.23744 0.176777 8.76256 0.176777 8.46967 0.46967L5 3.93934L1.53033 0.46967C1.23744 0.176777 0.762563 0.176777 0.46967 0.46967C0.176777 0.762563 0.176777 1.23744 0.46967 1.53033L3.93934 5L0.46967 8.46967C0.176777 8.76256 0.176777 9.23744 0.46967 9.53033C0.762563 9.82322 1.23744 9.82322 1.53033 9.53033L5 6.06066L8.46967 9.53033C8.76256 9.82322 9.23744 9.82322 9.53033 9.53033C9.82322 9.23744 9.82322 8.76256 9.53033 8.46967L6.06066 5L9.53033 1.53033Z" fill="currentColor"/>
                                </svg>
                                <span>Return</span>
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
                                No issued
                            </td>
                        </tr>
                    </tr>
                    <?php        
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>