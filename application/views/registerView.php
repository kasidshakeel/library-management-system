<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html class="no-js" lang="zxx">
   
    <!-- Mirrored from html.weblearnbd.net/shofy-prv/shofy/homeController by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 15 Oct 2023 08:12:47 GMT -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Dashboard - Register</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Place favicon.ico in the root directory -->
        <link rel="shortcut icon" type="image/x-icon" href="assets-front/img/logo/favicon.png">
        <base href="<?= base_url(); ?>">
        <?php
			$this->load->view('front/links');
		?>
    </head>
    <style>
        .offcanvas__lang-wrapper .offcanvas__lang-selected-lang::after {
            content: none !important;
            display: none !important;
        }
    </style>
        
<main>
       
    <!-- login area start -->
    <section class="tp-login-area pb-140 p-relative z-index-1 fix">
        <div class="tp-login-shape">
            <img class="tp-login-shape-1" src="assets/img/login/login-shape-1.png" alt="">
            <img class="tp-login-shape-2" src="assets/img/login/login-shape-2.png" alt="">
            <img class="tp-login-shape-3" src="assets/img/login/login-shape-3.png" alt="">
            <img class="tp-login-shape-4" src="assets/img/login/login-shape-4.png" alt="">
        </div>
        <div class="container mt-30">
            <div class="row justify-content-center" >
                <div class="col-xl-6 col-lg-8">
                    <div class="tp-login-wrapper " style="border-top: 1px solid green">
                        
                        <div class="text-center mb-4">
                            <h4 class="fw-bold">Sign Up</h4>
                        </div>
                        <?php
                            if ($this->session->flashdata('userNotAdded')) {
                        ?>
                            <div class="alert alert-success">
                                <?= $this->session->flashdata('userNotAdded');?>
                            </div>
                        <?php        
                            }
                        ?>
                        <?=form_open('userController/register')?>
                        <div class="tp-login-option">
                            <div class="tp-login-input-wrapper">
                                <div class="tp-login-input-box">
                                    <div class="tp-login-input">
                                        <input id="name" name="Name" type="text" placeholder="User Name">
                                        <?= form_error('Name')?>
                                    </div>
                                    <div class="tp-login-input-title">
                                        <label for="name">Your Name</label>
                                    </div>
                                </div>
                                <div class="tp-login-input-box">
                                    <div class="tp-login-input">
                                        <input id="Email" name="Email" type="Email" placeholder="Your Email">
                                        <?= form_error('Email')?>
                                    </div>
                                    <div class="tp-login-input-title">
                                        <label for="Email">Your Email</label>
                                    </div>
                                </div>
                                <div class="tp-login-input-box">
                                    <div class="tp-login-input">
                                        <input id="tp_password" name="Password" type="password" placeholder="Min. 6 character">
                                        <?= form_error('Password')?>
                                    </div>
                                    <div class="tp-login-input-title">
                                        <label for="tp_password">Password</label>
                                        
                                    </div>
                                </div>
                                <div class="tp-login-input-box">
                                    <div class="tp-login-input">
                                        <input id="tp_phone" name="Phone" type="number" placeholder="Phone Number">
                                        <?= form_error('Phone')?>
                                    </div>
                                    <div class="tp-login-input-title">
                                        <label for="tp_phone">Phone</label>
                                        
                                    </div>
                                </div>
                            </div>

                            <div class="tp-login-bottom">
                                <button type="submit" class="w-100 btn btn-success">Sign Up as Member</button>
                            </div>
                        </div>
                        <?=form_close()?>
                        <div class="tp-login-top text-center"><br>
                            <p>Already have an account? <span><a href="userController/login">Sign In Admin / Member</a></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- login area end -->
    </main>
