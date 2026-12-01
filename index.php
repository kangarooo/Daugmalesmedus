<?php get_header(); ?>


<?php if ( have_posts() ) : ?>
<?php while ( have_posts() ) : the_post(); ?>
  <div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="post-header">
        <div class="date">
        
        
        
        
        		<strong>
		<?php if (is_page()) {
		}
		else { ?> <?php if( date('Yz') == get_the_time('Yz') ) { echo 'Šodien'; } else {
		the_date();;
		}; ?> <?php } ?>
		
		<!--		--></strong>
	</div>

        <!--<h2>-->
        		<?php if (is_page()) {
		}
else { ?> <a href="<?php the_permalink(); ?>" rel="bookmark" title="Permanent Link to <?php the_title_attribute(); ?>"><strong><?php the_title(); ?></strong></a><br /> <?php } ?>
        
        <!--</h2>-->
        <!--  <div class="author"><strong><?php the_author(); ?></strong></div>  -->
    </div><!--end post header-->
    
    <div class="entry clear">
        <?php if ( function_exists( 'add_theme_support' ) ) the_post_thumbnail(); ?>
    <div class="Saturs">        <?php the_content(); ?>  </div>
        <?php edit_post_link(); ?>
        <?php wp_link_pages(); ?>
    </div><!--end entry-->
    <div class="post-footer">
       <!-- <div class="comments"><?php comments_popup_link( 'Leave a Comment', '1 Comment', '% Comments' ); ?></div>-->
    </div><!--end post footer-->
  </div><!--end post-->
  <br /><br />
<?php endwhile; /* rewind or continue if all posts have been fetched */ ?>
  <div class="navigation index">
    <div class="alignleft"><?php next_posts_link(); ?></div>
    <div class="alignright"><?php previous_posts_link(); ?></div>
  </div><!--end navigation-->
<?php else : ?>
<?php endif; ?>


<?php get_sidebar(); ?>
<?php get_footer(); ?>
