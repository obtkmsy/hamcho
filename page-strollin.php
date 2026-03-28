<?php get_header(); ?>

<article class="strollin">
 <h1><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/ttl-strollin.svg" width="98" height="50" alt="Strollin" /></h1>
 <p>東京の歴史や文化、自然、グルメなど、さまざまな魅力をゆるーくレポート。おさんぽで出会ったヒト、モノを紹介します。出不精なあなたも、好奇心旺盛なあなたも、ぜひ自分の足で歩いて、街の新たな魅力を見つけてみてはいかがでしょうか。</p>
 <h2>今回のStrollin'ルート</h2>
 <div class="rute">
  <ul class="clearfix">
   <li>清洲橋</li>
   <li class="arrow"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/arrow.svg" alt=">>" /></li>
   <li>東京駅八重洲口</li>
  </ul>
  </div>
 <p>今回は、清州橋から東京駅まで歩いておさんぽ。実は、清州橋の近く、日本橋浜町から東京駅までは歩いて行けちゃう距離なんです。都会のど真ん中でありながら自然を感じられる日本橋浜町から、下町情緒あふれる人形町を通って、東京の窓口である東京駅まで。歩いていると、景色がどんどん変わっていく面白いルートをご紹介いたします。</p>
 <div class="ruteimg"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-route.png" alt="" /></div>
 <ul class="clearfix">
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-01.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-01.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-02.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-02.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-03.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-03.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-04.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-04.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-05.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-05.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-06.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-06.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-07.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-07.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-08.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-08.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-09.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-09.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-10.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-10.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-11.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-11.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-12.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-12.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-13.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-13.png" alt=""></a></li>
  <li><a href="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-14.png" class="strollinroot"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/strl-001-14.png" alt=""></a></li>
 </ul>


</article>

<div class="googlemap">
 <div class="strollinmapicon"><img src="<?php bloginfo('template_url'); ?>/image/page/strollin/icon-strollinmap.png" alt="Strollin’ Map" /></div>
 <iframe src="https://www.google.com/maps/d/u/2/embed?mid=1Yud-ILrAXV-WP9rkwW4lUeXknWRKL_WT" width="100%" height="660"></iframe>
</div>


<script>

$(document).ready(function(){

    $(".strollinroot").colorbox({
     current: false,
     transition:"fade",
     rel:"slideshow",
     maxWidth:"80%",
     maxHeight:"80%"
    });

});

$('.googlemap').click(function(){
  $('.googlemap iframe').css("pointer-events","auto");
});
</script>

<?php get_footer(); ?>
