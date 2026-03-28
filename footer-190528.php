
<?php if ( is_home() || is_front_page() ) : ?>

<div class="morehamacho">
 <h3><img src="<?php bloginfo('template_url'); ?>/image/common/ttl-morehamacho.svg" width="244" height="22" alt="More HAMACHO"></h3>
 <ul class="clearfix">
  <li>
   <a href="<?php bloginfo('home'); ?>/hamap/">
   <img src="<?php bloginfo('template_url'); ?>/image/common/img-morehamacho-01.png" alt="Hamap | はまっぷ片手にぶらり街歩き">
   <h4>Hamap</h4>
   <p>浜町周辺の様々なスポットをイラストで紹介したオリジナルマップです。ぜひ、はまっぷ片手にぶらり街歩きしてみては。</p>
   </a>
  </li>
  <li>
   <a href="<?php bloginfo('home'); ?>/servicepass/">
   <img src="<?php bloginfo('template_url'); ?>/image/common/img-morehamacho-02.svg" alt="Service Pass | お得なサービス満載">
   <h4>Service Pass</h4>
   <p>加盟店舗でお得な優待サービスが受けられるサービスパス！加盟店舗とサービス内容をこちらからご確認いただけます。</p>
   </a>
  </li>
  <li>
   <a href="http://hamacho.jp/hamachomarche/" target="_blank">
   <img src="<?php bloginfo('template_url'); ?>/image/common/img-morehamacho-03.svg" alt="Hamacho Marche | 年4回開催中！">
   <h4>Hamacho Marche</h4>
   <p>トルナーレ日本橋浜町で年4回開催中の浜町マルシェの次回開催日や出店者はこちらからご確認いただけます。</p>
   </a>
  </li>
 </ul>
</div>

<div class="fbannerarea">
 <ul class="clearfix">
  <li><a href="http://hamacho.jp/hamahouse/" target="_blank"><img src="<?php bloginfo('template_url'); ?>/image/common/fbanner-01.svg" alt="Hama House"></a></li>
  <li><a href="https://hamachohotel.jp/" target="_blank"><img src="<?php bloginfo('template_url'); ?>/image/common/fbanner-02.svg" alt="Hamacho Hotel"></a></li>
  <li><a href="http://www.tornare.tokyo/" target="_blank"><img src="<?php bloginfo('template_url'); ?>/image/common/fbanner-03.svg" alt="トルナーレ 日本橋浜町"></a></li>
 </ul>
</div>

<?php endif; ?>

<div class="arrow">
  <a href="#anchortop"><img src="<?php bloginfo('template_url'); ?>/image/footer/arrow.svg" width="33" height="18" alt="PAGETOP"></a>
</div>

<footer>
  <a class="logo" href="<?php bloginfo('url'); ?>/"><img src="<?php bloginfo('template_url'); ?>/image/footer/flogo.svg" width="92" height="66" alt="HAMACHO"></a>

  <!-- <div class="fnavarea clearfix">
   <div class="firstline">
    <h3>浜町を知る！</h3>
    <ul>
     <li><a href="<?php bloginfo('url'); ?>/newsandtopics/">News and Topics</a></li>
     <li><a href="<?php bloginfo('url'); ?>/story/">Story</a></li>
     <li><a href="<?php bloginfo('url'); ?>/people/">People</a></li>
    </ul>
   </div>
   <div class="secondline">
    <h3>浜町を楽しむ！</h3>
    <ul>
     <li><a href="<?php bloginfo('url'); ?>/strollin/">Strollin</a></li>
     <li><a href="<?php bloginfo('url'); ?>/servicepass/">Service Pass</a></li>
     <li><a href="<?php bloginfo('url'); ?>/hamap/">Hamap</a></li>
     <li><a href="http://hamacho.jp/hamachomarche/">Hamacho Marche</a></li>
    </ul>
   </div>
   <div class="thirdline">
    <ul>
     <li><a href="<?php bloginfo('url'); ?>/about/">About</a></li>
     <li><a href="<?php bloginfo('url'); ?>/contact/">Contact</a></li>
     <li><a href="<?php bloginfo('url'); ?>/privacy/">Privacy Policy</a></li>
    </ul>
    <ul class="sns">
     <li><a href="https://www.facebook.com/hamacho.jp/" target="_blank"><img src="<?php bloginfo('template_url'); ?>/image/footer/facebook.png" alt="HAMACHO FACEBOOK"></a></li>
     <li><a href="https://www.instagram.com/hamacho.jp/" target="_blank"><img src="<?php bloginfo('template_url'); ?>/image/footer/instagram.png" alt="HAMACHO INSTAGRAM"></a></li>
    </ul>
   </div>
  </div> -->
  <!-- /.fnavarea -->

  <ul class="sns">
   <li><a href="https://www.facebook.com/hamacho.jp/" target="_blank"><img src="<?php bloginfo('template_url'); ?>/image/footer/facebook.svg" width="85" height="14" alt="HAMACHO FACEBOOK"></a></li>
   <li><a href="https://www.instagram.com/hamacho.jp/" target="_blank"><img src="<?php bloginfo('template_url'); ?>/image/footer/instagram.svg" width="92" height="14" alt="HAMACHO INSTAGRAM"></a></li>
  </ul>
  <small>Copyright © HAMACHO.JP. All Rights Reserved.</small>
</footer>

<?php do_action('wp_footer', ''); ?>
</body>
</html>
