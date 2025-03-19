<?php
if ($_SESSION['aid'] == "" && $_SESSION['c_id'] == "") {
    ?>
    <script type="text/javascript">
        document.location.href = '.';
    </script>
    <?php
}
?>
<div class="page-header">
    <div class="header-wrapper row m-0">
        <div class="header-logo-wrapper col-auto p-0">
            <div class="logo-wrapper"><a href="dashboard"> <img class="img-fluid for-light" src="assets/images/logo/logo.svg" alt="">
                    <img class="img-fluid for-dark" src="assets/images/logo/logo.svg" alt=""></a></div>
            <div class="toggle-sidebar">

                <svg class="sidebar-toggle animate-icon" viewBox="0 0 50 50">
                    <rect id="bar1" x="5" y="10" width="40" height="5" fill="#333" />
                    <rect id="bar2" x="5" y="20" width="40" height="5" fill="#333" />
                    <rect id="bar3" x="5" y="30" width="40" height="5" fill="#333" />
                </svg>
            </div>
        </div>
        <form class="col-sm-4 form-inline search-full d-none d-xl-block" action="" method="get">
        </form>
        <div class="nav-right col-xl-8 col-lg-12 col-auto pull-right right-header p-0">
            <ul class="nav-menus">
                <li class="serchinput">
                    <div class="serchbox">
                    </div>
                </li>
                <li>
                    <div class="mode">
                        <i class="fa-solid fa-moon  for-dark"></i>
                        <i class="fa-solid fa-sun for-light"></i>
                    </div>
                </li>
                <li class="profile-nav onhover-dropdown pe-0 py-0">
                    <div class="d-flex align-items-center profile-media"><img class="b-r-25" src="assets/images/dashboard/profile.png" alt="">
                        <div class="flex-grow-1 user"><span>
                                <?php
                                if ($_SESSION['login_type'] == 'ADMIN') {
                                    echo $_SESSION['username'];
                                } elseif ($_SESSION['login_type'] == 'company') {
                                    echo $_SESSION['c_compny'];
                                } elseif ($_SESSION['login_type'] == 'employee') {
                                    echo $_SESSION['em_name'];
                                } else {
                                    echo "Guest";
                                }
                                ?></span>
                            <p class="mb-0 font-nunito">
                                <?php
                                if ($_SESSION['login_type'] == 'ADMIN') {
                                    echo $_SESSION['email'];
                                } elseif ($_SESSION['login_type'] == 'company') {
                                    echo $_SESSION['c_email'];
                                } elseif ($_SESSION['login_type'] == 'employee') {
                                    echo $_SESSION['em_email'];
                                } else {
                                    echo "Guest";
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                    <ul class="profile-dropdown onhover-show-div">
                        <li><a href="profile"><i data-feather="user"></i><span>Profile </span></a></li>
                        <li><a href="bank.php"><i class="fa fa-bank text-black"></i><span class='ms-2'>Add Bank</span></a></li>
                        <!-- <li><a href="letter-box.html"><i data-feather="mail"></i><span>Inbox</span></a></li>
                        <li><a href="task.html"><i data-feather="file-text"></i><span>Taskboard</span></a></li>
                        <li><a href="edit-profile.html"><i data-feather="settings"></i><span>Settings</span></a></li> -->
                        <li><a href="logout"> <i data-feather="log-in"></i><span>Log Out</span></a><a href="prerack_publicity_black" class="pl-2 ocean_locked"><i class="fa fa-lock mr-3"></i></a></li>
                        <li></li>

                    </ul>
                </li>
            </ul>
        </div>
        <script class="result-template" type="text/x-handlebars-template">
            <div class="ProfileCard u-cf">              
            <div class="ProfileCard-avatar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-airplay m-0"><path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1"></path><polygon points="12 15 17 21 7 21 12 15"></polygon></svg></div>
            <div class="ProfileCard-details">
            <div class="ProfileCard-realName">{{name}}</div>
            </div>
            </div>
          </script>
        <script class="empty-template" type="text/x-handlebars-template"><div class="EmptyMessage">Your search turned up 0 results. This most likely means the backend is down, yikes!</div></script>
    </div>
</div>