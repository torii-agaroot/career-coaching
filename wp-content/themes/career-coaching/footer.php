<footer class="site-footer">
    <div class="footer-inner">

        <!-- ロゴ -->
        <div class="footer-logo">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.png" alt="<?php bloginfo( 'name' ); ?>">
            </a>
        </div>

        <!-- ナビ -->
        <nav class="footer-nav">
            <ul class="footer-nav__list">
                <li class="footer-nav__item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">TOP</a></li>
                <li class="footer-nav__item"><a href="#rate">料金プラン</a></li>
                <li class="footer-nav__item"><a href="#voice">利用者の声</a></li>
                <li class="footer-nav__item"><a href="#">会社概要</a></li>
                <li class="footer-nav__item"><a href="#">コラム</a></li>
            </ul>
        </nav>

    </div><!-- /.footer-inner -->

    <div class="footer-copyright">
        <p>Copyright アガルートキャリアコーチング</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
