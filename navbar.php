<?php

require_once __DIR__ . '/authorization/helper.php';
require_once __DIR__ . '/authorization/auth.php';

?>

<nav class="navbar">

    <div class="navbar-inner">

        <!-- LEFT SIDE -->
        <div class="navbar-left">

            <img
                src="../../images/logo.png"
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
                        $feedPage = isLoggedIn() ? '../feed/feed.php' : '../home/index.php';
                        $supportPage = isLoggedIn() && currentUser()['role'] === 'admin' ? '../admin/admin.php' : '../support/support.php';
                        $supportLabel = $supportPage === '../admin/admin.php' ? 'Support Inbox' : 'Support';
                        ?>

                        <li>
                            <a href="<?= $feedPage ?>"
                            class="<?= $currentPage === basename($feedPage) ? 'active' : '' ?>">
                                Bog Feed
                            </a>
                        </li>

                        <li>
                            <a href="../createPost/createPost.php"
                            class="<?= $currentPage === 'createPost.php' ? 'active' : '' ?>">
                                Bog Submission
                            </a>
                        </li>

                        <li>
                            <a href="../profile/profile.php"
                            class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>">
                                Your Bog
                            </a>
                        </li>

                        <li>
                            <a href="../friends/friends.php"
                            class="<?= $currentPage === 'friends.php' ? 'active' : '' ?>">
                                Grow Bog
                            </a>
                        </li>

                        <li>
                            <a href="<?= $supportPage ?>"
                            class="<?= $currentPage === basename($supportPage) ? 'active' : '' ?>">
                                ⚠ <?= $supportLabel ?>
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

                <a href="../logout/logout.php" class="btn btn-accent">
                    <span class="login-icon">⇥</span>
                    <span class="login-text">Bog-Out</span>
                </a>

            <?php else: ?>

                <a href="../login/login.php" class="btn btn-accent">
                    <span class="login-icon">⇥</span>
                    <span class="login-text">Bog-In</span>
                </a>

            <?php endif; ?>

        </div>

    </div>

</nav>