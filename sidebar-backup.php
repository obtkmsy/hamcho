    <div class="sidebar">
						<?php dynamic_sidebar('side'); ?>
      <?php if (wp_is_mobile()): else: ?>
      <section>
        <div class="fb-page" data-href="https://www.facebook.com/haluri" data-width="500" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true" data-show-posts="false"><div class="fb-xfbml-parse-ignore"><blockquote cite="https://www.facebook.com/haluri"><a href="https://www.facebook.com/haluri">Webのハルリ</a></blockquote></div></div>
      </section>
      <?php endif; ?>
      <section>
        <h2>Category</h2>
        <ul class="category">
          <li><a href="<?php bloginfo('url'); ?>/blog/production/">ホームページ制作</a></li>
          <li><a href="<?php bloginfo('url'); ?>/blog/seo/">SEO対策</a></li>
          <li><a href="<?php bloginfo('url'); ?>/blog/wordpress/">Wordpress</a></li>
          <li><a href="<?php bloginfo('url'); ?>/blog/marketing/">マーケティング</a></li>
          <li><a href="<?php bloginfo('url'); ?>/blog/column/">コラム</a></li>
        </ul>
      </section>
      <section>
        <?php if (wp_is_mobile()): ?>
								<?php
        wpp_get_mostpopular("
        header='Popular Post'
        &stats_comments=0
								&stats_views=0
        &limit=5
								range=weekly
        &post_type=post
								");
        ?>
        <?php else: ?>
								<?php
        wpp_get_mostpopular("
        header='Popular Post'
        &stats_comments=0
								&stats_views=0
        &limit=5
								range=weekly
        &post_type=post
								thumbnail_width=40
								&thumbnail_height=40
								");
        ?>
        <?php endif; ?>
      </section>
      <section>
						  <h2>New Post</h2>
        <ul class="new-post-side">
								  <?php
          $posts = get_posts('numberposts=5&order=DESC');
          global $post;
          if($posts): foreach($posts as $post): setup_postdata($post); ?>
          <li><?php if (wp_is_mobile()): else: ?><a href="<?php the_permalink(); ?>"><?php if(has_post_thumbnail()): ?><?php the_post_thumbnail(); ?><?php else : ?><img src="<?php bloginfo('template_url'); ?>/image/theme/thumbnail-40.png" alt="<?php the_title(); ?>"><?php endif; ?></a><?php endif; ?>
										<a class="wpp-post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
          </li>
          <?php endforeach; endif; ?>
        </ul>
      </section>
    </div>