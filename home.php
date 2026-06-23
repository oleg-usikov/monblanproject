<?php
/**
 * Home.
 */
get_header(); ?>

  <main class="main-content">
    <div class="grid-container">
      <div class="grid-x posts-list">

        <!-- View Switcher -->
        <div class="cell posts-switcher">
          <button class="posts-switcher__btn is-active" data-view="grid" aria-label="<?php esc_attr_e( 'Grid view', 'monblanproject' ); ?>">
            <?php echo display_svg( asset_path( 'images/gallery_icon.svg' ) ); ?>
          </button>
          <button class="posts-switcher__btn" data-view="list" aria-label="<?php esc_attr_e( 'List view', 'monblanproject' ); ?>">
            <?php echo display_svg( asset_path( 'images/list_icon.svg' ) ); ?>
          </button>
        </div>

        <!-- Posts -->
        <div class="cell posts-container posts-container--grid" id="posts-container">
          <?php
          $args = array(
            'post_type'      => 'post',
            'order'          => 'ASC',
            'orderby'        => 'date',
            'posts_per_page' => 8,
            'paged'          => 1,
          );

          $the_query = new WP_Query( $args );

          if ( $the_query->have_posts() ) :
            while ( $the_query->have_posts() ) :
              $the_query->the_post();
              get_template_part( 'parts/loop', 'post' );
            endwhile;
            wp_reset_postdata();
          endif;
          ?>
        </div>

        <!-- Load More -->
        <?php if ( $the_query->max_num_pages > 1 ) : ?>
          <div class="cell posts-load-more-wrap">
            <button class="posts-load-more" id="posts-load-more">
              <?php esc_html_e( 'Load more', 'monblanproject' ); ?>
            </button>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </main>

<?php get_footer(); ?>