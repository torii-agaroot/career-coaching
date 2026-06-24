<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="header-inner">

        <!-- ロゴ -->
        <div class="header-logo">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.png" alt="<?php bloginfo( 'name' ); ?>">
            </a>
        </div>

        <!-- ナビゲーション -->
        <nav class="header-nav">
            <ul class="header-nav__list">
                <li class="header-nav__item"><a href="#about">アガルートキャリアコーチングとは？</a></li>
                <li class="header-nav__item"><a href="#reason">選ばれる理由</a></li>
                <li class="header-nav__item"><a href="#rate">プログラム内容</a></li>
                <li class="header-nav__item"><a href="#coach">コーチ紹介</a></li>
                <li class="header-nav__item"><a href="#voice">利用者の声</a></li>
                <li class="header-nav__item"><a href="#rate">料金プラン</a></li>
                <li class="header-nav__item"><a href="#todo">無料相談でやること</a></li>
            </ul>
        </nav>

        <!-- CTA -->
        <div class="header-cta">
            <a href="#line">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/line-icon.svg" alt="LINE">
                無料相談
            </a>
        </div>

        <!-- ハンバーガー（SP） -->
        <button class="header-hamburger" aria-label="メニュー">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </div>
</header>
