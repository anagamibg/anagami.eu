<?php

function theme_enqueue_styles() {
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', [] );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles', 20 );

function avada_lang_setup() {
	$lang = get_stylesheet_directory() . '/languages';
	load_child_theme_textdomain( 'Avada', $lang );
}
add_action( 'after_setup_theme', 'avada_lang_setup' );

function my_custom_upload_mime_types( $mimes ) {
 
    // Add new allowed MIME types here.
    $mimes['svg'] = 'image/svg+xml';
 
    // Return the array back to the function with our added MIME type.
    return $mimes;
}
add_filter( 'upload_mimes', 'my_custom_upload_mime_types' );

function my_correct_filetypes( $data, $file, $filename, $mimes, $real_mime ) {

    if ( ! empty( $data['ext'] ) && ! empty( $data['type'] ) ) {
      return $data;
    }

    $wp_file_type = wp_check_filetype( $filename, $mimes );

  	// Check for the file type you want to enable, e.g. 'svg'.
    if ( 'svg' === $wp_file_type['ext'] ) {
      $data['ext']  = 'svg';
      $data['type'] = 'image/svg+xml';
    }

    return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'my_correct_filetypes', 10, 5 );