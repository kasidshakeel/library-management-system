<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html class="no-js" lang="zxx">
   
    <!-- Mirrored from html.weblearnbd.net/shofy-prv/shofy/homeController by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 15 Oct 2023 08:12:47 GMT -->
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Dashboard - Login</title>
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
    <section class="tp-login-area pb-140 p-relative z-index-1 fix" >
        <div class="tp-login-shape">
            <img class="tp-login-shape-1" src="assets/img/login/login-shape-1.png" alt="">
            <img class="tp-login-shape-2" src="assets/img/login/login-shape-2.png" alt="">
            <img class="tp-login-shape-3" src="assets/img/login/login-shape-3.png" alt="">
            <img class="tp-login-shape-4" src="assets/img/login/login-shape-4.png" alt="">
        </div>
        <div class="container mt-30">
            <div class="row justify-content-center" >
                <div class="col-xl-6 col-lg-8">
                    <div class="tp-login-wrapper" style="border-top: 1px solid green">
                    
                        <div class="text-center mb-4">
                            <h4 class="fw-bold">Login</h4>
                            <p class="text-muted small">Welcome back! Please enter your details to Check Dashboard.</p>
                        </div>
                        <?php
                            if ($this->session->flashdata('userAdded')) {
                        ?>
                            <div class="alert alert-success">
                                <?= $this->session->flashdata('userAdded');?>
                            </div>
                        <?php        
                            }
                        ?>
                        <?=form_open('userController/login')?>
                        <div class="tp-login-option">
                            <div class="tp-login-input-wrapper">
                                <div class="tp-login-input-box">
                                    <div class="tp-login-input">
                                        <input id="email" name="Email" type="email" placeholder="Your Email">
                                        <?= form_error('Email')?>
                                    </div>
                                    <div class="tp-login-input-title">
                                        <label for="email">Your Email</label>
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
                            </div>

                            <div class="tp-login-bottom">
                                <button type="submit" class="btn btn-success w-100">Login</button>
                            </div>
                            
                        </div>
                        <?=form_close()?>
                        <div class="tp-login-top text-center">
                            <br>
                            <p>Don’t have an account? <span><a href="userController/register">Create a member account</a></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   <!-- login area end -->
</main>
