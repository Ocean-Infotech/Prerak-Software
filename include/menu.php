 <!-- // if ($_SESSION['aid'] == "" && $_SESSION['c_id'] == "") {

 <script type="text/javascript">
     document.location.href = '.';
 </script>

 // } -->


 <?php
    if (isset($_SESSION['aid'])) {
    ?>
     <div class="sidebar-wrapper" data-layout="stroke-svg">
         <div>
             <div class="logo-wrapper"><a href="dashboard"> <img class="img-fluid for-light"
                         src="assets/images/logo/logo.svg" alt="">
                     <img class="img-fluid for-dark" src="assets/images/logo/logo.svg" alt=""></a>
                 <div class="toggle-sidebar">
                     <svg class="sidebar-toggle animate-icon" viewBox="0 0 50 50">
                         <rect id="bar1" x="5" y="10" width="40" height="5" fill="#333" />
                         <rect id="bar2" x="5" y="20" width="40" height="5" fill="#333" />
                         <rect id="bar3" x="5" y="30" width="40" height="5" fill="#333" />
                     </svg>
                 </div>
             </div>
             <div class="logo-icon-wrapper"><a href="dashboard"><img class="img-fluid" src="assets/images/favicon.png"
                         width="30px" alt=""></a></div>
             <nav class="sidebar-main">
                 <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                 <div id="sidebar-menu">
                     <ul class="sidebar-links" id="simple-bar">
                         <li class="back-btn"><a href="dashbord"><img class="img-fluid" src="assets/images/favicon.png"
                                     width="30px" alt=""></a>
                             <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                                     aria-hidden="true"></i></div>
                         </li>
                         <li class="pin-title sidebar-main-title">
                             <div>
                                 <h6>Pinned</h6>
                             </div>
                         </li>
                         <li class="sidebar-main-title">
                             <div>
                                 <h6 class="lan-1">General</h6>
                             </div>
                         </li>
                         <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                                 href="#">
                                 <i class="fa-solid fa-house" style="color: #727271;"></i>
                                 <span class="">Dashboard</span></a>
                             <ul class="sidebar-submenu">
                                 <li><a class=" " href="dashboard">Dashboard</a></li>
                             </ul>
                         </li>
                         <li class="sidebar-list">
                             <i class="fa fa-thumb-tack"></i>
                             <a class="sidebar-link" href="company">
                                 <i class="fa-solid fa-briefcase" style="color: #727271;"></i>
                                 <span class="">Company</span>
                             </a>
                         </li>
                         <li class="sidebar-list">
                             <i class="fa fa-thumb-tack"></i>
                             <a class="sidebar-link" href="clients">
                                 <i class="fa-solid fa-user" style="color: #727271;"></i>
                                 <span class="">Clients</span>
                             </a>
                         </li>
                         <li class="sidebar-list">
                             <i class="fa fa-thumb-tack"></i>
                             <a class="sidebar-link" href="product">
                                 <img src="assets/svg/product.svg" width="20px" alt="">
                                 <span class="">Product</span>
                             </a>
                         </li>
                         <li class="sidebar-list">
                             <a class="sidebar-link sidebar-title" href="#">
                                 <i class="fa fa-bars"></i>
                                 <!--<img src="assets\svg\receipt.png" width="20px" alt="">-->
                                 <span class="">Master</span></a>
                             <ul class="sidebar-submenu">
                                 <li><a class="" href="personname">person name</a></li>
                                 <li><a class="" href="vendor">Vendor</a></li>
                             </ul>
                         </li>
                         <li class="sidebar-main-title">
                             <div>
                                 <h6 class="">Billng</h6>
                             </div>
                         </li>

                         <li class="sidebar-list">
                             <a class="sidebar-link sidebar-title" href="#">
                                 <i class="fa-solid fa-cart-shopping" style="color: #727271;"></i>
                                 <span class="">Purchase Mgnt</span></a>
                             <ul class="sidebar-submenu">
                                 <li><a class="" href="purchase_quotation">Quotation</a></li>
                                 <li><a class="" href="purchaseorder">Order</a></li>
                                 <li><a class="" href="purchaseinvoce">Invoice</a></li>
                             </ul>
                         </li>
                         <li class="sidebar-list">
                             <a class="sidebar-link sidebar-title" href="#">
                                 <i class="fa-solid fa-cart-shopping" style="color: #727271;"></i>
                                 <span class="">Sales Mgnt</span></a>
                             <ul class="sidebar-submenu">
                                 <li><a class="" href="sales_quotation">Quotation</a></li>
                                 <li><a class="" href="salesorder">Order</a></li>
                                 <li><a class="" href="salesinvoce">Invoice</a></li>
                             </ul>
                         </li>
                         
                         <!--<li class="sidebar-list">-->
                         <!--    <a class="sidebar-link sidebar-title" href="#">-->
                         <!--        <i class="fa-solid fa-cart-shopping" style="color: #727271;"></i>-->
                         <!--        <span class="">Inward/Outward</span></a>-->
                         <!--    <ul class="sidebar-submenu">-->
                         <!--        <li><a class="" href="inward">Inward</a></li>-->
                         <!--        <li><a class="" href="outward">Outward</a></li>-->
                         <!--    </ul>-->
                         <!--</li>-->

                         <li class="sidebar-list">
                             <i class="fa fa-thumb-tack"></i>
                             <a class="sidebar-link" href="manage_ladger">
                                 <i class="fas fa-receipt" style="color: #727271;"></i>
                                 <span class="">Create Ledger</span>
                             </a>
                         </li>
                         <li class="sidebar-list">
                             <i class="fa fa-thumb-tack"></i>
                             <a class="sidebar-link" href="manage_purchase_debit_amount">
                                 <i class="fas fa-receipt" style="color: #727271;"></i>
                                 <span class="">Cash Voucher</span>
                             </a>
                         </li>
                         <li class="sidebar-main-title">
                             <div>
                                 <h6 class="">Roles</h6>
                             </div>
                         </li>
                         <li class="sidebar-list">
                             <i class="fa fa-thumb-tack"></i>
                             <a class="sidebar-link" href="view_user_role">
                                 <i class="fas fa-receipt" style="color: #727271;"></i>
                                 <span class="">User Roles</span>
                             </a>
                         </li>
                         <!--<li class="sidebar-main-title">-->
                         <!--    <div>-->
                         <!--        <h6 class="">Report</h6>-->
                         <!--    </div>-->
                         <!--</li>-->
                         <!--<li class="sidebar-list">-->
                         <!--    <i class="fa fa-thumb-tack"></i>-->
                         <!--    <a class="sidebar-link" href="report">-->
                         <!--        <i class="fas fa-receipt" style="color: #727271;"></i>-->
                         <!--        <span class="">Report</span>-->
                         <!--    </a>-->
                         <!--</li>-->

                     </ul>

                 </div>
                 <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
             </nav>
         </div>
     </div>
 <?php } elseif (isset($_SESSION['c_id'])) {
        $cid = $_SESSION['c_id'];
        $companyimg = "select image from tbl_company where id='" . $cid . "'";
        $companyimgresult = $ai_db->aiGetQueryObj($companyimg);
        // print_r($companyimgresult); die;
    ?>
     <div class="sidebar-wrapper" data-layout="stroke-svg">
         <div>
             <div class="logo-wrapper"><a href="dashboard">
                     <div class="d-flex justify-content-center">
                         <img class="img-fluid for-light"
                             src="<?php echo 'assets/company_logo/' . $companyimgresult[0]->image; ?>"
                             alt="Company Logo"
                             style="height: 100px; width: 100px;">
                     </div>
                     <img class="img-fluid for-dark" src="<?php echo '../assets/company_logo/' . $companyimgresult[0]->image; ?>" alt="Company Logo">
                     <div class="toggle-sidebar">
                         <svg class="sidebar-toggle animate-icon" viewBox="0 0 50 50">
                             <rect id="bar1" x="5" y="10" width="40" height="5" fill="#333" />
                             <rect id="bar2" x="5" y="20" width="40" height="5" fill="#333" />
                             <rect id="bar3" x="5" y="30" width="40" height="5" fill="#333" />
                         </svg>
                     </div>
             </div>
             <div class="logo-icon-wrapper"><a href="dashboard"><img class="img-fluid" src="assets/images/favicon.png"
                         width="30px" alt=""></a></div>
             <nav class="sidebar-main">
                 <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
                 <div id="sidebar-menu">
                     <ul class="sidebar-links" id="simple-bar">
                         <li class="back-btn"><a href="dashbord"><img class="img-fluid" src="assets/images/favicon.png"
                                     width="30px" alt=""></a>
                             <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                                     aria-hidden="true"></i></div>
                         </li>
                         <li class="pin-title sidebar-main-title">
                             <div>
                                 <h6>Pinned</h6>
                             </div>
                         </li>
                         <li class="sidebar-main-title">
                             <div>
                                 <h6 class="lan-1">General</h6>
                             </div>
                         </li>
                         <?php
                            $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='dashboard'";
                            $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


                            if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
                                if ($menuresultreu1[0]->can_read == "1") {
                            ?>
                                 <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title"
                                         href="#">
                                         <i class="fa-solid fa-house" style="color: #727271;"></i>
                                         <span class="">Dashboard </span></a>
                                     <ul class="sidebar-submenu">
                                         <li><a class="" href="dashboard">Dashboard</a></li>
                                     </ul>
                                 </li>
                         <?php
                                }
                            }
                            ?>

                         <?php
                            $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='clients'";
                            $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


                            if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
                                if ($menuresultreu1[0]->can_read == "1") {
                            ?>
                                 <li class="sidebar-list">
                                     <i class="fa fa-thumb-tack"></i>
                                     <a class="sidebar-link" href="clients">
                                         <i class="fa-solid fa-user" style="color: #727271;"></i>
                                         <span class="">Clients</span>
                                     </a>
                                 </li>
                         <?php
                                }
                            }
                            ?>

                         <?php
                            $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='product'";
                            $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


                            if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
                                if ($menuresultreu1[0]->can_read == "1") {
                            ?>
                                 <li class="sidebar-list">
                                     <i class="fa fa-thumb-tack"></i>
                                     <a class="sidebar-link" href="product">
                                         <img src="assets/svg/product.svg" width="20px" alt="">
                                         <span class="">Product</span>
                                     </a>
                                 </li>
                         <?php
                                }
                            }
                            ?>


                         <?php
                            $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='master'";
                            $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


                            if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
                                if ($menuresultreu1[0]->can_read == "1") {
                            ?>
                                 <li class="sidebar-list">
                                     <a class="sidebar-link sidebar-title" href="#">
                                         <!--<img src="assets\svg\receipt.png" width="20px" alt="">-->
                                         <i class="fa fa-bars"></i>
                                         <span class="">Master</span></a>
                                     <ul class="sidebar-submenu">
                                         <li><a class="" href="personname">person name</a></li>
                                         <li><a class="" href="vendor">Vendor</a></li>
                                     </ul>
                                 </li>
                         <?php
                                }
                            }
                            ?>

                         <li class="sidebar-main-title">
                             <div>
                                 <h6 class="">Billng</h6>
                             </div>
                         </li>


                         <?php
                            $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='purchase_mngt'";
                            $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


                            if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
                                if ($menuresultreu1[0]->can_read == "1") {
                            ?>
                                 <li class="sidebar-list">
                                     <a class="sidebar-link sidebar-title" href="#">
                                         <i class="fa-solid fa-cart-shopping" style="color: #727271;"></i>
                                         <span class="">Purchase Mgnt</span></a>
                                     <ul class="sidebar-submenu">
                                         <li><a class="" href="purchase_quotation">Quotation</a></li>
                                         <li><a class="" href="purchaseorder">Order</a></li>
                                         <li><a class="" href="purchaseinvoce">Invoice</a></li>
                                     </ul>
                                 </li>
                         <?php
                                }
                            }
                            ?>



                         <?php
                            $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='sales_mngt'";
                            $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


                            if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
                                if ($menuresultreu1[0]->can_read == "1") {
                            ?>
                                 <li class="sidebar-list">
                                     <a class="sidebar-link sidebar-title" href="#">
                                         <i class="fa-solid fa-cart-shopping" style="color: #727271;"></i>
                                         <span class="">Sales Mgnt</span></a>
                                     <ul class="sidebar-submenu">
                                         <li><a class="" href="sales_quotation">Quotation</a></li>
                                         <li><a class="" href="salesorder">Order</a></li>
                                         <li><a class="" href="salesinvoce">Invoice</a></li>
                                     </ul>
                                 </li>
                         <?php
                                }
                            }
                            ?>



                         <?php
                            $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='manage_ladger'";
                            $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


                            if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
                                if ($menuresultreu1[0]->can_read == "1") {
                            ?>
                                 <li class="sidebar-list">
                                     <i class="fa fa-thumb-tack"></i>
                                     <a class="sidebar-link" href="manage_ladger">
                                         <i class="fas fa-receipt" style="color: #727271;"></i>
                                         <span class="">Create Ledger</span>
                                     </a>
                                 </li>
                         <?php
                                }
                            }
                            ?>



                         <?php
                            $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='manage_purchase_debit_amount'";
                            $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


                            if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
                                if ($menuresultreu1[0]->can_read == "1") {
                            ?>
                                 <li class="sidebar-list">
                                     <i class="fa fa-thumb-tack"></i>
                                     <a class="sidebar-link" href="manage_purchase_debit_amount">
                                         <i class="fas fa-receipt" style="color: #727271;"></i>
                                         <span class="">Cash Voucher</span>
                                     </a>
                                 </li>
                         <?php
                                }
                            }
                            ?>








                     </ul>

                 </div>
                 <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
             </nav>
         </div>
     </div>
 <?php
    }
    ?>