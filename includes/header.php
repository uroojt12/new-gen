<!-- header -->
<header class="ease">
    <div class="contain">
        <div class="logo">
            <a href="index.php">
                <img src="images/new_gen.png" alt="">
            </a>
        </div>
        <div class="toggle"><span></span></div>
        <nav class="ease" nav="">
            <ul id="nav">
                <li class="">
                    <a href="index.php" class="<?= ($page == 'index' || $page == '') ? 'active' : '' ?>">Home</a>
                </li>
                <li class="">
                    <a href="about.php" class="<?= ($page == 'about') ? 'active' : '' ?>">About Us</a>
                </li>
                <li class="">
                    <a href="" class="<?= ($page == 'services') ? 'active' : '' ?>">Services</a>
                </li>

                <li class="">
                    <a href="" class="webBtn colorBtn">Contact Us</a>
                </li>
            </ul>

        </nav>
        <div class="clearfix"></div>
    </div>
</header>