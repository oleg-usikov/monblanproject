/* global ajax_object */

// Import everything from autoload folder
import './autoload/**/*'; // eslint-disable-line
import flatpickr from 'flatpickr';

// Import local dependencies
import './plugins/lazyload';
import './plugins/modernizr.min';
import 'slick-carousel';
import 'jquery-match-height';
import objectFitImages from 'object-fit-images';
// import '@fancyapps/fancybox/dist/jquery.fancybox.min';
// import { jarallax, jarallaxElement } from 'jarallax';
// import ScrollOut from 'scroll-out';

/**
 * Import scripts from Custom Divi blocks
 */
// eslint-disable-next-line import/no-unresolved
// import '../blocks/divi/**/index.js';

/**
 * Import scripts from Custom Elementor widgets
 */
// eslint-disable-next-line import/no-unresolved
// import '../blocks/elementor/**/index.js';

/**
 * Import scripts from Custom ACF Gutenberg blocks
 */
// eslint-disable-next-line import/no-unresolved
// import '../blocks/gutenberg/**/index.js';

/**
 * Init foundation
 */
$(document).foundation();

/**
 * Fit slide video background to video holder
 */
function resizeVideo() {
  let $holder = $('.videoHolder');
  $holder.each(function () {
    let $that = $(this);
    let ratio = $that.data('ratio') ? $that.data('ratio') : '16:9';
    let width = parseFloat(ratio.split(':')[0]);
    let height = parseFloat(ratio.split(':')[1]);
    $that.find('.video').each(function () {
      if ($that.width() / width > $that.height() / height) {
        $(this).css({
          width: '100%',
          height: 'auto',
        });
      } else {
        $(this).css({
          width: ($that.height() * width) / height,
          height: '100%',
        });
      }
    });
  });
}

/**
 * Scripts which runs after DOM load
 */
$(document).on('ready', function () {
  /**
   * Make elements equal height
   */
  $('.matchHeight').matchHeight();

  /**
   * IE Object-fit cover polyfill
   */
  if ($('.of-cover').length) {
    objectFitImages('.of-cover');
  }

  /**
   * Add fancybox to images
   */
  // $('.gallery-item')
  //   .find('a[href$="jpg"], a[href$="png"], a[href$="gif"]')
  //   .attr('rel', 'gallery')
  //   .attr('data-fancybox', 'gallery');
  // $(
  //   '.fancybox, a[rel*="album"], a[href$="jpg"], a[href$="png"], a[href$="gif"]'
  // ).fancybox({
  //   minHeight: 0,
  //   helpers: {
  //     overlay: {
  //       locked: false,
  //     },
  //   },
  // });

  /**
   * Init parallax
   */
  // jarallaxElement();
  // jarallax(document.querySelectorAll('.jarallax'), {
  //   speed: 0.5,
  // });

  /**
   * Detect element appearance in viewport
   */
  // ScrollOut({
  //   offset: function() {
  //     return window.innerHeight - 200;
  //   },
  //   once: true,
  //   onShown: function(element) {
  //     if ($(element).is('.ease-order')) {
  //       $(element)
  //         .find('.ease-order__item')
  //         .each(function(i) {
  //           let $this = $(this);
  //           $(this).attr('data-scroll', '');
  //           window.setTimeout(function() {
  //             $this.attr('data-scroll', 'in');
  //           }, 300 * i);
  //         });
  //     }
  //   },
  // });

  /**
   * Remove placeholder on click
   */
  const removeFieldPlaceholder = () => {
    $('input, textarea').each((i, el) => {
      $(el)
        .data('holder', $(el).attr('placeholder'))
        .on('focusin', () => {
          $(el).attr('placeholder', '');
        })
        .on('focusout', () => {
          $(el).attr('placeholder', $(el).data('holder'));
        });
    });
  };

  removeFieldPlaceholder();

  $(document).on('gform_post_render', () => {
    removeFieldPlaceholder();
  });

  /**
   * Scroll to Gravity Form confirmation message after form submit
   */
  $(document).on('gform_confirmation_loaded', function (event, formId) {
    let $target = $('#gform_confirmation_wrapper_' + formId);
    if ($target.length) {
      $('html, body').animate({ scrollTop: $target.offset().top - 50 }, 500);
      return false;
    }
  });

  /**
   * Hide gravity forms required field message on data input
   */
  $('body').on(
    'change keyup',
    '.gfield input, .gfield textarea, .gfield select',
    function () {
      let $field = $(this).closest('.gfield');
      if ($field.hasClass('gfield_error') && $(this).val().length) {
        $field.find('.validation_message').hide();
      } else if ($field.hasClass('gfield_error') && !$(this).val().length) {
        $field.find('.validation_message').show();
      }
    }
  );

  /**
   * Add `is-active` class to menu-icon button on Responsive menu toggle
   * And remove it on breakpoint change
   */
  $(window)
    .on('toggled.zf.responsiveToggle', function () {
      $('.menu-icon').toggleClass('is-active');
    })
    .on('changed.zf.mediaquery', function () {
      $('.menu-icon').removeClass('is-active');
    });

  /**
   * Close responsive menu on orientation change
   */
  $(window).on('orientationchange', function () {
    setTimeout(function () {
      if ($('.menu-icon').hasClass('is-active') && window.innerWidth < 641) {
        $('[data-responsive-toggle="main-menu"]').foundation('toggleMenu');
      }
    }, 200);
  });

  resizeVideo();
});

/**
 * Scripts which runs after all elements load
 */
$(window).on('load', function () {
  // jQuery code goes here

  let $preloader = $('.preloader');
  if ($preloader.length) {
    $preloader.addClass('preloader--hidden');
  }
});

/**
 * Scripts which runs at window resize
 */
$(window).on('resize', function () {
  // jQuery code goes here

  resizeVideo();
});

/**
 * Scripts which runs on scrolling
 */
$(window).on('scroll', function () {
  // jQuery code goes here
});

const initPostSwitcher = () => {
  const btns = document.querySelectorAll('.posts-switcher__btn');
  const container = document.getElementById('posts-container');

  if ( ! btns.length || ! container ) return;

  // Persist preference
  const savedView = localStorage.getItem('posts-view') || 'grid';
  setView( savedView );

  btns.forEach( btn => {
    btn.addEventListener( 'click', () => {
      const view = btn.dataset.view;
      setView( view );
      localStorage.setItem( 'posts-view', view );
    } );
  } );

  function setView( view ) {
    btns.forEach( btn => btn.classList.toggle( 'is-active', btn.dataset.view === view ) );
    container.className = `cell posts-container posts-container--${view}`;
  }
};

document.addEventListener( 'DOMContentLoaded', initPostSwitcher );

const initDateFilter = () => {
  const fromInput = document.getElementById('date-from');
  const toInput   = document.getElementById('date-to');

  if ( ! fromInput || ! toInput ) return;

  const commonConfig = {
    dateFormat: 'd-m-Y',
    disableMobile: true,
  };

  const fpTo = flatpickr( toInput, {
    ...commonConfig,
  });

  const fpFrom = flatpickr( fromInput, {
    ...commonConfig,
    onChange: ( selectedDates ) => {
      // "from" не може бути пізніше ніж "to"
      fpTo.set( 'minDate', selectedDates[0] || null );
    },
  });

  // Кнопки очистити
  document.querySelectorAll('.date-filter__clear').forEach( btn => {
    btn.addEventListener('click', () => {
      const targetId = btn.dataset.clear;
      if ( targetId === 'date-from' ) {
        fpFrom.clear();
        fpTo.set('minDate', null);
      } else {
        fpTo.clear();
      }
    });
  });
};

document.addEventListener('DOMContentLoaded', initDateFilter);

const initPostsFilter = () => {
  const container  = document.getElementById( 'posts-container' );
  const loadMoreBtn = document.getElementById( 'posts-load-more' );
  const dateFrom   = document.getElementById( 'date-from' );
  const dateTo     = document.getElementById( 'date-to' );

  if ( ! container ) return;

  let currentPage = 1;
  let isLoading   = false;

  const getDateValues = () => ({
    date_from: dateFrom ? dateFrom.value : '',
    date_to:   dateTo   ? dateTo.value   : '',
  });

  const fetchPosts = ( paged = 1, append = false ) => {
    if ( isLoading ) return;
    isLoading = true;

    if ( ! append ) {
      container.classList.add( 'is-loading' );
    }

    if ( loadMoreBtn ) {
      loadMoreBtn.classList.add( 'is-loading' );
    }

    const { date_from, date_to } = getDateValues();

    const formData = new FormData();
    formData.append( 'action', 'filter_posts' );
    formData.append( 'nonce',  ajax_object.nonce );
    formData.append( 'date_from', date_from );
    formData.append( 'date_to',   date_to );
    formData.append( 'paged',     paged );

    fetch( ajax_object.ajax_url, {
      method: 'POST',
      body:   formData,
    } )
      .then( res => res.json() )
      .then( res => {
        if ( ! res.success ) return;

        const { html, have_more } = res.data;

        if ( append ) {
          container.insertAdjacentHTML( 'beforeend', html );
        } else {
          container.innerHTML = html;
          container.classList.remove( 'is-loading' );
        }

        currentPage = paged;

        // Load more button
        if ( loadMoreBtn ) {
          loadMoreBtn.style.display = have_more ? '' : 'none';
          loadMoreBtn.classList.remove( 'is-loading' );
        }
      } )
      .finally( () => {
        isLoading = false;
      } );
  };

  // Date change → reset to page 1
  const onDateChange = () => {
    currentPage = 1;
    fetchPosts( 1, false );
  };

  if ( dateFrom ) dateFrom.addEventListener( 'change', onDateChange );
  if ( dateTo )   dateTo.addEventListener( 'change', onDateChange );

  // Clear buttons
  document.querySelectorAll( '.date-filter__clear' ).forEach( btn => {
    btn.addEventListener( 'click', () => {
      const targetId = btn.dataset.clear;
      const input    = document.getElementById( targetId );
      if ( input && input._flatpickr ) {
        input._flatpickr.clear();
      }
      onDateChange();
    } );
  } );

  // Load more
  if ( loadMoreBtn ) {
    loadMoreBtn.addEventListener( 'click', () => {
      fetchPosts( currentPage + 1, true );
    } );
  }
};

document.addEventListener( 'DOMContentLoaded', initPostsFilter );