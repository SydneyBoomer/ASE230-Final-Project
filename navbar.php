<?php

require_once "helper.php";
require_once __DIR__ . '/profileLogic/auth.php';

?>

<nav class="navbar">

    <div class="navbar-inner">

        <!-- LEFT SIDE -->
        <div class="navbar-left">

            <img
                src="images/logo.png"
                alt="Bogr logo"
                class="navbar-logo-image"
            >

            <span class="navbar-logo-text">
                Bogr
            </span>

            
            <?php
            $currentPage = basename($_SERVER['PHP_SELF']);
            ?>

                    <ul class="navbar-links">
                        <?php
                        $feedPage = isLoggedIn() ? 'feed.php' : 'index.php';
                        ?>

                        <li>
                            <a href="<?= $feedPage ?>"
                            class="<?= $currentPage === $feedPage ? 'active' : '' ?>">
                                Bog Feed
                            </a>
                        </li>

                        <li>
                            <a href="createPost.php"
                            class="<?= $currentPage === 'createPost.php' ? 'active' : '' ?>">
                                Bog Submission
                            </a>
                        </li>

                        <li>
                            <a href="profile.php"
                            class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>">
                                Your Bog
                            </a>
                        </li>

                        <li>
                            <a href="friends.php"
                            class="<?= $currentPage === 'friends.php' ? 'active' : '' ?>">
                                Grow Bog
                            </a>
                        </li>
                    </ul>


        </div>


        <!-- RIGHT SIDE -->
        <div class="navbar-actions">

            <button id="theme-toggle" class="btn btn-outline">
                <span id="theme-icon">☾</span>
                <span id="theme-text">Dark Mode</span>
            </button>

            <?php if (isLoggedIn()): ?>

                <a href="logout.php" class="btn btn-accent">
                    <span class="login-icon">⇥</span>
                    <span class="login-text">Bog-Out</span>
                </a>

            <?php else: ?>

                <a href="login.php" class="btn btn-accent">
                    <span class="login-icon">⇥</span>
                    <span class="login-text">Bog-In</span>
                </a>

            <?php endif; ?>

        </div>

    </div>

</nav>