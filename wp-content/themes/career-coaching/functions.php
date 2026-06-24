<?php

// ============================================================
// テーマサポート
// ============================================================
function career_coaching_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption',
    ] );
}
add_action( 'after_setup_theme', 'career_coaching_setup' );

// ============================================================
// CSS / JS 読み込み
// ============================================================
function career_coaching_enqueue_scripts() {
    // Noto Sans JP（Google Fonts）
    wp_enqueue_style(
        'noto-sans-jp',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700;900&family=Noto+Serif+JP:wght@700;900&display=swap',
        [],
        null
    );

    // コンパイル済みCSS
    wp_enqueue_style(
        'career-coaching-style',
        get_template_directory_uri() . '/assets/css/style.css',
        [ 'noto-sans-jp' ],
        filemtime( get_template_directory() . '/assets/css/style.css' )
    );

    // jQuery（フッター読み込み）
    wp_enqueue_script( 'jquery' );
}
add_action( 'wp_enqueue_scripts', 'career_coaching_enqueue_scripts' );

// ============================================================
// WordPress が自動付与する余計な出力を削除
// ============================================================
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// pタグ自動挿入を無効化
remove_filter( 'the_content', 'wpautop' );
