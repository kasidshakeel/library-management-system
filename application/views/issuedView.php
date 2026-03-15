<?php
	$this->load->view('headerView');
?>

        <div class="main-content">

            <div class="page-content m-3">
                <div class="container-fluid">
                    
                    <div class="col-xl-12 col-lg-12">
                        <div class="tp-cart-list table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="">Issue ID</th>
                                        <th class="">Member</th>
                                        <th class="">Book</th>
                                        <th class="">Issued Date</th>
                                        <th class="">Return Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        
                                    <?php
                                        if($issuedData){
                                            foreach($issuedData as $item){
                                    ?>
                                    <tr>
                                        <td class=""><?=$item->Issue_ID?></td>
                                        <td class=""><?=$item->Member?></td>
                                        <td class=""><?=$item->Book?></td>
                                        <td class=""><span><?=$item->Issue_Date?></span></td>
                                        <td class=""><span><?=$item->Return_Date?></span></td>
                                    </tr>
                                    <?php
                                            }
                                        }
                                        else {?>
                                    <tr>
                                        <tr style="height:150px;">
                                            <td colspan="5" class="text-center align-middle py-4 fw-semibold text-muted">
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
                </div>
            </div>
<?php
	$this->load->view('footerView');
?>
