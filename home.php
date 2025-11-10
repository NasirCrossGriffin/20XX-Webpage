<?php
    include "./variables.php"
?>

<html>
    <head>
        <?php echo "<link rel='stylesheet' href='" . $base_url . "/home.css.php'>" ?>
    </head>
    <body>
        <div class="background">
            <?php echo "<img src=" . $base_url . "/public/Outer-Space.jpg alt=''/>" ?>
        </div>
        <div class="portrait">
            <?php echo "<img src=" . $base_url . "/public/Nasir-Griffin.png alt=''/>" ?>
        </div>
        <div class="TextBox" id="TextBox">

        </div>
        <div class="HiddenSocials" id="Socials">
            <a href="https://www.youtube.com/@nasirgriffin-20XX">
                <?php echo "<img src=" . $base_url . "/public/YouTube.png alt=''/>" ?>
            </a>

            <a href="https://x.com/Nasir20XX">
                <?php echo "<img src=" . $base_url . "/public/X.png alt=''/>" ?>
            </a>

            <a href="https://www.instagram.com/nasir_20xx/">
                <?php echo "<img src=" . $base_url . "/public/Instagram.png alt=''/>" ?>
            </a>
        </div>
        <?php echo '<script src="' . $base_url . '/home.js"></script>' ?>
    </body>
</html>