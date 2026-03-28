<?php if ( is_home() || is_front_page() ) : ?>

<div class="morehamacho">
 <h3><img src="<?= get_template_directory_uri(); ?>/image/common/ttl-morehamacho.svg" width="244" height="22" alt="More HAMACHO"></h3>
 <ul class="clearfix">
  <li>
  <a href="<?php bloginfo('home'); ?>/hamap/">
   <img src="<?= get_template_directory_uri(); ?>/image/common/img-morehamacho-01.png" alt="Hamachomap | 浜町まっぷ片手にぶらり街歩き">
   <h4>Hamacho map</h4>
   <p>浜町周辺の様々なスポットをイラストで紹介したオリジナルマップです。ぜひ、浜町まっぷ片手にぶらり街歩きしてみては。</p>
   </a>
  </li>
  <li>
   <a href="<?php bloginfo('home'); ?>/servicepass/">
   <img src="<?= get_template_directory_uri(); ?>/image/common/img-morehamacho-02.svg" alt="Service Pass | お得なサービス満載">
   <h4>Service Pass</h4>
   <p>加盟店舗でお得な優待サービスが受けられるサービスパス！加盟店舗とサービス内容をこちらからご確認いただけます。</p>
   </a>
  </li>
  <li>
   <a href="http://hamacho.jp/hamachomarche/" target="_blank">
   <img src="<?= get_template_directory_uri(); ?>/image/common/img-morehamacho-03.svg" alt="Hamacho Marche | 年4回開催中！">
   <h4>Hamacho Marche</h4>
   <p>トルナーレ日本橋浜町で年4回開催中の浜町マルシェの次回開催日や出店者はこちらからご確認いただけます。</p>
   </a>
  </li>
<li>
   <a href="<?php bloginfo('home'); ?>/areaguide/bridge/">
   <img src="<?= get_template_directory_uri(); ?>/image/common/img-morehamacho-04.svg" alt="BRIDGE">
   <h4>BRIDGE</h4>
   <p>日本橋浜町の魅力や変化を、街の中や外の人々に発信していく地域情報誌BRIDGEはこちらからご覧いただけます。</p>
   </a>
  </li>
  <li>
   <a href="https://hamacho-midori.jp/" target="_blank" rel="noopener noreferrer">
   <img src="<?= get_template_directory_uri(); ?>/image/common/img-morehamacho-05.png" alt="浜町みどりプロジェクト">
   <h4>浜町みどりプロジェクト</h4>
   <p>みどりをとおし、世代や価値観の壁をこえ、未来の幸福度を高めようとする実験的な取り組み。WEBサイトはこちらから。</p>
   </a>
  </li>
 </ul>
</div>

<div class="fbannerarea">
 <ul class="clearfix">
  <li><a href="http://hamacho.jp/hamahouse/" target="_blank"><img src="<?= get_template_directory_uri(); ?>/image/common/fbanner-01.svg" alt="Hama House"></a></li>
  <li><a href="https://hamachohotel.jp/" target="_blank"><img src="<?= get_template_directory_uri(); ?>/image/common/fbanner-02.svg" alt="Hamacho Hotel"></a></li>
  <li><a href="http://www.tornare.tokyo/" target="_blank"><img src="<?= get_template_directory_uri(); ?>/image/common/fbanner-03.svg" alt="トルナーレ 日本橋浜町"></a></li>
 </ul>
</div>

<?php endif; ?>

<div class="arrow">
  <a href="#anchortop"><img src="<?= get_template_directory_uri(); ?>/image/footer/arrow.svg" width="33" height="18" alt="PAGETOP"></a>
</div>

<footer class="p-footer">
  <a href="<?= get_permalink(get_page_by_path('contact')); ?>">
    <div class="contact-link">
        <div class="contact-link-inner">
          <div class="contact-link-image">
            <p class="contact-link-image-inner">お問い合わせ</p>
          </div>
          <div class="contact-link-description">
            <p class="contact-link-description-content">サイト掲載希望の方もこちらよりご連絡ください<br />
  スタッフが順に対応いたします</p>
          </div>
        </div>
    </div>
  </a>
  <style>
      .youtube{
        padding: 0 3%;
        box-sizing: border-box;
      }

    .youtube .inner{
        padding-top: 55%;
        position: relative;
        margin:0 auto;
        margin-bottom: 15vw;

      }
      .youtube .inner iframe{
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
      }
    @media screen and (min-width: 968px) {
      .youtube .inner{
        max-width: 1200px;margin: 0 auto;position: relative;padding-top: 35%;margin-bottom: 3vw;
      }
      .youtube .inner iframe{
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
      }
      .youtube{
        padding: initial;
        box-sizing: initial;
      }
    }
  </style>
  <div class="youtube">
    <div class="inner" style="">
        <iframe loading="lazy" width="100%" height="315" src="https://www.youtube.com/embed/ds2ZeLoeqYM" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>
    </div>
  </div>
  <a class="logo" href="<?php bloginfo('url'); ?>/"><img src="<?= get_template_directory_uri(); ?>/image/footer/flogo.svg" width="92" height="66" alt="HAMACHO"></a>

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
     <li><a href="https://www.facebook.com/hamacho.jp/" target="_blank"><img src="<?= get_template_directory_uri(); ?>/image/footer/facebook.png" alt="HAMACHO FACEBOOK"></a></li>
     <li><a href="https://www.instagram.com/hamacho.jp/" target="_blank"><img src="<?= get_template_directory_uri(); ?>/image/footer/instagram.png" alt="HAMACHO INSTAGRAM"></a></li>
    </ul>
   </div>
  </div> -->
  <!-- /.fnavarea -->

  <ul class="sns">
   <li><a href="https://www.facebook.com/hamacho.jp/" target="_blank"><img src="<?= get_template_directory_uri(); ?>/image/footer/facebook.svg" width="85" height="14" alt="HAMACHO FACEBOOK"></a></li>
   <li><a href="https://www.instagram.com/hamacho.jp/" target="_blank"><img src="<?= get_template_directory_uri(); ?>/image/footer/instagram.svg" width="92" height="14" alt="HAMACHO INSTAGRAM"></a></li>
  </ul>
  <small>Copyright © HAMACHO.JP. All Rights Reserved.</small>
</footer>

<?php do_action('wp_footer', ''); ?>
</body>
</html>
