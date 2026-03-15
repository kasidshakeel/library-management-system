<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="en">
    <head>
        
        <meta charset="utf-8" />
        <title>Dashboard | Library Management System</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesdesign" name="author" />
		<base href="<?= base_url(); ?>">
		<?php
			$this->load->view('links');
		?>

    </head>
    <body data-sidebar="colored">
    

        <div id="layout-wrapper">

            <header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex">
                        <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect vertical-menu-btn" id="vertical-menu-btn">
                            <i class="ri-menu-2-line align-middle"></i>
                        </button>
            
                        <div class="page-title-box align-self-center d-none d-md-block">
                            <h4 class="page-title mb-0">Dashboard</h4>
                        </div>
                    </div>

                </div>
            </header>

            <div class="vertical-menu">

                <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect vertical-menu-btn" id="vertical-menu-btn">
                    <i class="ri-menu-2-line align-middle"></i>
                </button>

                <div data-simplebar class="vertical-scroll">

                    <div id="sidebar-menu">

                        <ul class="metismenu list-unstyled" id="side-menu">
                            <li class="menu-title">Menu</li>

                            <li>
                                <a href="dashboardController" class="waves-effect">
                                    <i class="uim uim-airplay"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="booksController/books" class="waves-effect">
                                    <i class="uim uim-airplay"></i>
                                    <span>Total Books</span>
                                </a>
                            </li>

                            <li>
                                <a href="membersController/members" class="waves-effect">
                                    <i class="uim uim-airplay"></i>
                                    <span>Total Members</span>
                                </a>
                            </li>

                            <li>
                                <a href="issuedController/issued" class="waves-effect">
                                    <i class="uim uim-airplay"></i>
                                    <span>Books Issued</span>
                                </a>
                            </li>  
                            
                        </ul>

                    </div>
                </div>

                <div class="dropdown px-3 sidebar-user sidebar-user-info">
                        <span class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                    <img src="uploads/" class="img-fluid header-profile-user rounded-circle" alt="">
                            </div>

                            <div class="flex-grow-1 ms-2 text-start">
                                <a class="ms-1 fw-medium user-name-text" href="userController/logout"><i class="mdi text-muted font-size-16 align-middle me-1"></i> <span class="align-middle"><?=$this->session->userdata('Name')?></span></a>
                            </div>

                        </span>
                    
                    
                </div>

            </div>
