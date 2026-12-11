<!-- Sidfot -->
<footer>
    <div class="footer-grid">
        <div>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-light.svg' ); ?>" alt="STILLA Interior Studio">
            </a>
        </div>

        <div>
            <h2>Kontakt</h2>
            <p>Skåne, Sverige</p>
            <p>info@stillainterior.com</p>
        </div>

        <div>
            <h2>Information</h2>
            <ul>
                <li><a href="#">Om oss</a></li>
                <li><a href="#">Kontakt</a></li>
                <li><a href="#">AI-användning</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© <?php echo wp_date( 'Y' ); ?> STILLA Interior Studio</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>