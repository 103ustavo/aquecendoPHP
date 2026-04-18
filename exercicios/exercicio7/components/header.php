<?php

$loggedOn_navbar = '<ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <button class="btn btn-dark" data-bs-toggle="dropdown" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                </svg>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark">
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                                <li><a id="myAccountButton" class="dropdown-item" href="#myAccount">My account</a></li>
                            </ul>
                        </li>
                    </ul>
';
$loggedOff_navbar = '<a href="login.php" class="btn btn-dark btn-outline-light me-2">Login</a>
<a href="signin.php" class="btn btn-primary me-2">Sign-up</a>';
?>
<header class="p-3 text-bg-dark">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between border-bottom py-3">
                <p class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none fs-3">Exercicio 07</p>
                <div class="text-end">
                    <?php echo checkSession() ? $loggedOn_navbar : $loggedOff_navbar; ?>
                </div>
            </div>
        </div>
    </header>