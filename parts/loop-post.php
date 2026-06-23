<?php
/**
 * Post item — list view.
 */

$post_id     = get_the_ID();
// Замінити отримання дат на початку файлу
$date_from = isset( $_POST['date_from'] ) ? sanitize_text_field( $_POST['date_from'] ) :
  ( isset( $_GET['date_from'] ) ? sanitize_text_field( $_GET['date_from'] ) : '' );

$date_to   = isset( $_POST['date_to'] ) ? sanitize_text_field( $_POST['date_to'] ) :
  ( isset( $_GET['date_to'] ) ? sanitize_text_field( $_GET['date_to'] ) : '' );

// Column "from"
$from_label    = $date_from ? date( 'd-m-Y', strtotime( $date_from ) ) : __( 'Today', 'monblanproject' );
$from_likes    = (int) get_field( 'likes_from', $post_id ) ?: 0;
$from_comments = (int) get_field( 'comments_from', $post_id ) ?: 0;

// Column "to"
$to_label      = $date_to ? date( 'd-m-Y', strtotime( $date_to ) ) : get_the_date( 'd-m-Y' );
$to_likes      = (int) get_field( 'likes_to', $post_id ) ?: 0;
$to_comments   = (int) get_field( 'comments_to', $post_id ) ?: 0;

// Image upload date
$thumbnail_id      = get_post_thumbnail_id( $post_id );
$image_upload_date = $thumbnail_id ? get_the_date( 'd-m-Y', $thumbnail_id ) : '—';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-item post-item--list' ); ?>>

  <!-- Thumbnail -->
  <div class="post-item__thumbnail">
    <?php if ( has_post_thumbnail() ) : ?>
      <a href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail( 'full' ); ?>
      </a>
    <?php else : ?>
      <div class="post-item__thumbnail-placeholder"></div>
    <?php endif; ?>
  </div>

 <div class="post-stats-container">
   <!-- From column -->
   <div class="post-item__col post-item__col--from">
     <span class="post-item__date-label"><?php echo esc_html( $from_label ); ?></span>
     <div class="post-item__stats">
      <span class="post-item__stat post-item__stat--likes">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
        <?php echo esc_html( $from_likes ); ?>
      </span>
       <span class="post-item__stat post-item__stat--comments">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/>
        </svg>
        <?php echo esc_html( $from_comments ); ?>
      </span>
     </div>
   </div>

   <!-- To column -->
   <div class="post-item__col post-item__col--to">
     <span class="post-item__date-label"><?php echo esc_html( $to_label ); ?></span>
     <div class="post-item__stats">
      <span class="post-item__stat post-item__stat--likes">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
        <?php echo esc_html( $to_likes ); ?>
      </span>
       <span class="post-item__stat post-item__stat--comments">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/>
        </svg>
        <?php echo esc_html( $to_comments ); ?>
      </span>
     </div>
   </div>

   <!-- Image upload date -->
   <div class="post-item__col post-item__col--upload">
     <span class="post-item__upload-label"><?php esc_html_e( 'Image upload', 'monblanproject' ); ?></span>
     <span class="post-item__upload-date"><?php echo esc_html( $image_upload_date ); ?></span>
   </div>
 </div>

</article>