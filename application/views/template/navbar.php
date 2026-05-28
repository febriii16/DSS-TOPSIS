<?php
$foto = $this->session->userdata('foto');
$foto_url = $foto
    ? base_url('uploads/foto_admin/' . $foto)
    : base_url('asset/images/icon/avatar-01.jpg'); // default
?>

<style>
    .form-header {
        width: 250px;
        /* sesuaikan lebarnya */
    }
</style>


<!-- PAGE CONTAINER-->
<div class="page-container">
    <!-- HEADER DESKTOP-->
    <header class="header-desktop">
        <div class="section__content section__content--p30">
            <div class="container-fluid">
                <div class="header-wrap">


                    <form class="form-header"></form>



                    <div class="header-button">
                        <div class="noti-wrap">
                            <div class="noti__item js-item-menu">
                                <i class="zmdi zmdi-comment-more"></i>
                                <span class="quantity">1</span>
                                <div class="mess-dropdown js-dropdown">
                                    <div class="mess__title">
                                        <p>You have 2 news message</p>
                                    </div>
                                    <div class="mess__item">
                                        <div class="image img-cir img-40">
                                            <img src="<?= $foto_url; ?>" alt="Admin" />

                                        </div>
                                        <div class="content">
                                            <h6>Michelle Moreno</h6>
                                            <p>Have sent a photo</p>
                                            <span class="time">3 min ago</span>
                                        </div>
                                    </div>

                                    <div class="mess__item">
                                        <div class="image img-cir img-40">
                                            <img src="<?= $foto_url; ?>" alt="Admin" />

                                        </div>
                                        <div class="content">
                                            <h6>Diane Myers</h6>
                                            <p>You are now connected on message</p>
                                            <span class="time">Yesterday</span>
                                        </div>
                                    </div>
                                    <div class="mess__footer">
                                        <a href="#">View all messages</a>
                                    </div>
                                </div>
                            </div>
                            <div class="noti__item js-item-menu">
                                <i class="zmdi zmdi-email"></i>
                                <span class="quantity">1</span>
                                <div class="email-dropdown js-dropdown">
                                    <div class="email__title">
                                        <p>You have 3 New Emails</p>
                                    </div>
                                    <div class="email__item">
                                        <div class="image img-cir img-40">
                                            <img src="<?= base_url('asset/images/icon/avatar-06.jpg'); ?>"
                                                alt="Cynthia Harvey" />
                                        </div>
                                        <div class="content">
                                            <p>Meeting about new dashboard...</p>
                                            <span>Cynthia Harvey, 3 min ago</span>
                                        </div>
                                    </div>
                                    <div class="email__item">
                                        <div class="image img-cir img-40">
                                            <img src="<?= base_url('asset/images/icon/avatar-05.jpg'); ?>"
                                                alt="Cynthia Harvey" />
                                        </div>
                                        <div class="content">
                                            <p>Meeting about new dashboard...</p>
                                            <span>Cynthia Harvey, Yesterday</span>
                                        </div>
                                    </div>
                                    <div class="email__item">
                                        <div class="image img-cir img-40">
                                            <img src="<?= base_url('asset/images/icon/avatar-04.jpg'); ?>"
                                                alt="Cynthia Harvey" />
                                        </div>
                                        <div class="content">
                                            <p>Meeting about new dashboard...</p>
                                            <span>Cynthia Harvey, January 15, 2025</span>
                                        </div>
                                    </div>
                                    <div class="email__footer">
                                        <a href="#">See all emails</a>
                                    </div>
                                </div>
                            </div>
                            <div class="noti__item js-item-menu">
                                <i class="zmdi zmdi-notifications"></i>
                                <span class="quantity">3</span>
                                <div class="notifi-dropdown js-dropdown">
                                    <div class="notifi__title">
                                        <p>You have 3 Notifications</p>
                                    </div>
                                    <div class="notifi__item">
                                        <div class="bg-c1 img-cir img-40">
                                            <i class="zmdi zmdi-email-open"></i>
                                        </div>
                                        <div class="content">
                                            <p>You got a email notification</p>
                                            <span class="date">January 15, 2025 14:30</span>
                                        </div>
                                    </div>
                                    <div class="notifi__item">
                                        <div class="bg-c2 img-cir img-40">
                                            <i class="zmdi zmdi-account-box"></i>
                                        </div>
                                        <div class="content">
                                            <p>Your account has been blocked</p>
                                            <span class="date">January 15, 2025 14:30</span>
                                        </div>
                                    </div>
                                    <div class="notifi__item">
                                        <div class="bg-c3 img-cir img-40">
                                            <i class="zmdi zmdi-file-text"></i>
                                        </div>
                                        <div class="content">
                                            <p>You got a new file</p>
                                            <span class="date">January 15, 2025 14:30</span>
                                        </div>
                                    </div>
                                    <div class="notifi__footer">
                                        <a href="#">All notifications</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ACCOUNT DROPDOWN YANG SUDAH DISESUAIKAN -->
                        <div class="account-wrap">
                            <div class="account-item clearfix js-item-menu">
                                <div class="image">
                                    <img src="<?= $foto_url; ?>" alt="Admin" />

                                </div>
                                <div class="content">
                                    <a class="js-acc-btn" href="#">
                                        <?= $this->session->userdata('nama_admin'); ?>
                                    </a>
                                </div>
                                <div class="account-dropdown js-dropdown">
                                    <div class="info clearfix">
                                        <div class="image">
                                            <a href="#">
                                                <img src="<?= $foto_url; ?>" alt="Admin" />

                                            </a>
                                        </div>
                                        <div class="content">
                                            <h5 class="name">
                                                <a href="#"><?= $this->session->userdata('nama_admin'); ?></a>
                                            </h5>
                                            <span class="email"><?= $this->session->userdata('email'); ?></span>
                                        </div>
                                    </div>
                                    <div class="account-dropdown__body">
                                        <div class="account-dropdown__item">
                                            <a href="<?= base_url('index.php/account/profil'); ?>">
                                                <i class="zmdi zmdi-account"></i>Profil
                                            </a>
                                        </div>
                                        <div class="account-dropdown__item">
                                            <a href="<?= base_url('index.php/account/ubah_password'); ?>">
                                                <i class="zmdi zmdi-lock"></i>Ubah Password
                                            </a>
                                        </div>
                                    </div>
                                    <div class="account-dropdown__footer">
                                        <a href="<?= base_url('index.php/auth/logout'); ?>" id="btn-logout">
                                            <i class="zmdi zmdi-power"></i> Logout
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- END ACCOUNT DROPDOWN -->

                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- HEADER DESKTOP-->

    <!-- JAVASCRIPT DROPDOWN FUNCTIONAL (PASTE SEBELUM </body>) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle semua dropdown
    const menuItems = document.querySelectorAll('.js-item-menu');
    
    menuItems.forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = this.querySelector('.js-dropdown');
            
            // Tutup dropdown lain
            document.querySelectorAll('.js-dropdown').forEach(function(dd) {
                if (dd !== dropdown) {
                    dd.classList.remove('active');
                }
            });
            
            // Toggle dropdown ini
            dropdown.classList.toggle('active');
        });
    });
    
    // Tutup dropdown saat klik luar
    document.addEventListener('click', function() {
        document.querySelectorAll('.js-dropdown').forEach(function(dd) {
            dd.classList.remove('active');
        });
    });
});
</script>

<style>
/* DROPDOWN VISIBILITY FIX */
.js-dropdown {
    display: none !important;
    position: absolute !important;
    top: 100% !important;
    right: 0 !important;
    z-index: 9999 !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transform: translateY(-10px) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

/* ACTIVE STATE */
.js-dropdown.active {
    display: block !important;
    opacity: 1 !important;
    visibility: visible !important;
    transform: translateY(0) !important;
}

/* POSITIONING FIX */
.noti__item {
    position: relative !important;
    display: inline-block !important;
}

.account-item {
    position: relative !important;
}

/* CLICKABLE AREA */
.js-item-menu {
    cursor: pointer !important;
}

.noti__item i, .account-item .content {
    pointer-events: none; /* Biar icon ga block click */
}
</style>
