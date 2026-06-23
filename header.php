<?php
/**
 * Header.
 */

use theme\FoundationNavigation;

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <!-- Set up Meta -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta charset="<?php bloginfo( 'charset' ); ?>">

  <!-- Set the viewport width to device width for mobile -->
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
  <!-- Remove Microsoft Edge's & Safari phone-email styling -->
  <meta name="format-detection" content="telephone=no,email=no,url=no">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

  <?php wp_head(); ?>
</head>

<body <?php body_class( 'no-outline fwp' ); ?>>
<?php wp_body_open(); ?>
<?php if ( $body_graphics_top = get_field( 'body_graphics_top', 'options' ) ) : ?>
  <div class="body-graphics-top">
    <?php echo wp_get_attachment_image( $body_graphics_top['ID'], 'full' ); ?>
  </div>
<?php endif; ?>
<?php if ( $body_graphics_bottom = get_field( 'body_graphics_bottom', 'options' ) ) : ?>
  <div class="body-graphics-bottom">
    <?php echo wp_get_attachment_image( $body_graphics_bottom['ID'], 'full' ); ?>
  </div>
<?php endif; ?>

<!-- <div class="preloader hide-for-medium">
    <div class="preloader__icon"></div>
</div> -->

<!-- BEGIN of header -->
<header class="header">
  <div class="grid-container menu-grid-container">
    <div class="grid-x grid-margin-x">
      <div class="medium-4 small-12 cell">
        <div class="logo text-center medium-text-left">
          <?php show_custom_logo(); ?><span class="show-for-sr"><?php echo get_bloginfo( 'name' ); ?></span>
        </div>
      </div>
      <div class="medium-8 small-12 cell">
        <div class="column-top-row">
          <div class="project-name">
            <?php echo __('monblanproject', 'monblanproject'); ?>
          </div>

          <?php if($start_on_button = get_field('start_on_button', 'options')) : ?>
            <a href="<?php echo $start_on_button['url'];?>"
               class="button"
               target="<?php echo $start_on_button['target'];?>">
              <?php echo $start_on_button['title'];?>
            </a>
          <?php endif; ?>
        </div>

        <div class="column-middle-row">
          <?php
          $count = wp_count_posts('post');?>
          <p>
            <?php echo number_format_i18n( $count->publish );?>
            <span><?php _e('posts', 'monblanproject') ?></span>
          </p>

          <?php if($followers = get_field('followers', 'options')) : ?>
            <p class="followers">
              <?php echo $followers?>
              <span><?php _e('followers', 'monblanproject') ?></span>
            </p>
          <?php endif; ?>

          <?php if($following = get_field('following', 'options')) : ?>
            <p class="following">
              <?php echo $following?>
              <span><?php _e('following', 'monblanproject') ?></span>
            </p>
          <?php endif; ?>
        </div>

        <form class="date-filter" method="GET" action="<?php echo esc_url( home_url('/') ); ?>">
          <span><?php esc_html_e( 'Date', 'monblanproject' ); ?></span>
          <div class="date-filter__field">
            <div class="date-filter__input-wrap">
              <input type="text"
                     id="date-from"
                     name="date_from"
                     placeholder="<?php esc_attr_e( 'from', 'monblanproject' ); ?>"
                     value="<?php echo esc_attr( $_GET['date_from'] ?? '' ); ?>"
                     readonly>
              <button type="button" class="date-filter__clear" data-clear="date-from">×</button>
              <span class="date-filter__icon">📅</span>
            </div>
          </div>

          <div class="date-filter__field">
            <div class="date-filter__input-wrap">
              <input type="text"
                     id="date-to"
                     name="date_to"
                     placeholder="<?php esc_attr_e( 'to', 'monblanproject' ); ?>"
                     value="<?php echo esc_attr( $_GET['date_to'] ?? '' ); ?>"
                     readonly>
              <button type="button" class="date-filter__clear" data-clear="date-to">×</button>
              <span class="date-filter__icon">📅</span>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</header>
<!-- END of header -->
