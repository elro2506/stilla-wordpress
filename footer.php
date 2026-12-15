<!-- Sidfot -->
<footer>
    <div class="footer-grid">
        <div>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo-light.svg'); ?>" alt="STILLA Interior Studio">
            </a>
        </div>

        <div>
            <h2>Kontakt</h2>
            <p>Skåne, Sverige</p>
            <p>info@stillainterior.com</p>
        </div>

        <div>
            <h2>Information</h2>
            <?php
            //Hämtar sidfotsmenyn från Wordpress.
            wp_nav_menu(
                array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'depth'          => 1,
                )
            );
            ?>
        </div>
    </div>

    <div class="footer-bottom">
        <!--Hämtar aktuellt år utefter tidsinställningarna i Wordpress och uppdateras automatiskt därefter-->
        <p>© <?php echo wp_date('Y'); ?> STILLA Interior Studio</p>
    </div>
</footer>
<!--Låter Wordpress och tilläggen lägga till exempelvis Javascript innan body-elementet stängs-->
<?php wp_footer(); ?>
</body>

</html>