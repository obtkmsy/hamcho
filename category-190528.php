<?php get_header(); ?>

<style>
.category-newsandtopics h1 img,
.category-hamahouse h1 img,
.category-hamachohotel h1 img,
.category-3-17pj h1 img,
.category-hamachomarche h1 img,
.category-report h1 img,
.category-townnews h1 img,
.category-other h1 img {
 width: 239px;
 height: 50px;
}
.category-story h1 img {
 width: 71px;
 height: 47px;
}
.category-areaguide h1 img,
.category-strollin h1 img,
.category-hamachoguidebook h1 img {
 width: 165px;
 height: 50px;
}
.category-people h1 img {
 width: 90px;
 height: 50px;
}
.sidebar h1 img {
 width: inherit;
 height: inherit;
}
</style>

<?php
  $category = get_the_category();
  $cat_id   = $category[0]->cat_ID;
  $cat_name = $category[0]->cat_name;
  $cat_slug = $category[0]->category_nicename;
  ?>

<article class="archive clearfix">

  <?php if ( is_category(array('newsandtopics','hamahouse2','hamachohotel','wavesnihonbashihamacho','hamachomarche2','report','townnews','other')) ) : ?>
    <h1><img src="<?php bloginfo('template_url'); ?>/image/title/newsandtopics.svg" alt="News and Topics"></h1>
    <p class="archiveleadtxt_newsandtopics">お祭りや運動会、マルシェなど、浜町で催されるイベント毎のお知らせやレポート</p>
   <?php elseif ( is_category('people') ) : ?>
    <h1><img src="<?php bloginfo('template_url'); ?>/image/title/people.svg" alt="People"></h1>
    <p class="archiveleadtxt_people">古くから続く江戸の街。日本橋浜町の魅力を、歴史と伝統を受け継ぎながら働き暮らしを営む人々の言葉を通して紐解きながらお届けします。</p>
   <?php elseif ( is_category('story') ) : ?>
    <h1><img src="<?php bloginfo('template_url'); ?>/image/title/story.svg" alt="Story"></h1>
    <p class="archiveleadtxt_story">浜町の歴史と歩み、今にも伝わる歴史の史跡を辿ります。</p>
   <?php elseif ( is_category(array('areaguide','strollin')) ) : ?>
    <h1><img src="<?php bloginfo('template_url'); ?>/image/title/areaguide.svg" alt="Area Guide"></h1>
    <p class="archiveleadtxt_areaguide">浜町から日本橋界隈のおすすめお散歩コースやお得なサービスパスの情報はこちらから。</p>
   <?php else: ?>

  <?php endif; ?>


  <div class="post-list clearfix">
    <?php if (have_posts()) : while ( have_posts()) : the_post(); ?>

     <div class="hamachonews">
       <a href="<?php the_permalink(); ?>" class="bwWrapper"><img data-original="<?php echo post_custom('display_image'); ?>" src="<?php echo post_custom('display_image'); ?>" alt="<?php echo post_custom('display_title'); ?>" class="lazy"></a>

       <div class="txtarea">
        <a href="<?php the_permalink(); ?>">
        <ul class="clearfix">
         <li><?php echo post_custom('display_number'); ?></li>
         <li><?php echo get_the_time('Y/m/d'); ?></li>
        </ul>
        <h3><?php echo post_custom('display_title'); ?></h3>
        <!-- <a href="<?php the_permalink(); ?>"><?php echo post_custom('display_text'); ?></a> -->
       </a>
      </div>
     </div>


     <?php if(is_category('areaguide')) :　// カテゴリースラッグ"areaguide"の記事一覧が表示されているときの処理を書く ?>

     <div class="hamachonews">
       <a href="<?php bloginfo('url'); ?>/hamap/"><img data-original="<?php bloginfo('template_url'); ?>/image/page/hamap/img-hamap-sample.png" src="<?php bloginfo('template_url'); ?>/image/page/hamap/img-hamap-sample.png" class="lazy"></a>
       <div class="txtarea">
        <a href="<?php bloginfo('url'); ?>/hamap/">
        <ul class="clearfix">
         <li>Hamap</li>
         <li></li>
        </ul>
        <h3>はまっぷPDFダウンロード</h3>
       </a>
      </div>
     </div>

     <div class="hamachonews">
       <a href="<?php bloginfo('url'); ?>/servicepass/"><img data-original="<?php bloginfo('template_url'); ?>/image/page/servicepass/img-servicepass-sample.png" src="<?php bloginfo('template_url'); ?>/image/page/servicepass/img-servicepass-sample.png" class="lazy"></a>
         <div class="txtarea">
          <a href="<?php bloginfo('url'); ?>/servicepass/">
        <ul class="clearfix">
         <li>Service Pass</li>
         <li></li>
        </ul>
        <h3>サービスパス加盟店舗リスト</h3>
       </a>
      </div>
     </div>

     <!-- Strollinの投稿ができたら消す -->
     <style>
      .category-areaguide .post-list p {
       display: none;
      }
      .category-areaguide .hamachonews > a {
       border: 1px solid #cccccc;
       display: block;
      }
      .category-areaguide .hamachonews:first-child > a {
       border: none;
      }
      .category-areaguide .hamachonews > a img {
       vertical-align: middle;
      }
     </style>
     <!-- /Strollinの投稿ができたら消す -->

     <?php endif; ?>

    <?php endwhile; else: ?>

     <?php if(is_category('areaguide')) :　// カテゴリースラッグ"areaguide"の記事一覧が表示されているときの処理を書く ?>

     <div class="hamachonews">
       <a href="<?php bloginfo('url'); ?>/hamap/"><img data-original="<?php bloginfo('template_url'); ?>/image/page/hamap/img-hamap-sample.png" src="<?php bloginfo('template_url'); ?>/image/page/hamap/img-hamap-sample.png" class="lazy"></a>
       <div class="txtarea">
        <a href="<?php bloginfo('url'); ?>/hamap/">
        <ul class="clearfix">
         <li>Hamap</li>
         <li></li>
        </ul>
        <h3>はまっぷPDFダウンロード</h3>
       </a>
      </div>
     </div>

     <div class="hamachonews">
       <a href="<?php bloginfo('url'); ?>/servicepass/"><img data-original="<?php bloginfo('template_url'); ?>/image/page/servicepass/img-servicepass-sample.png" src="<?php bloginfo('template_url'); ?>/image/page/servicepass/img-servicepass-sample.png" class="lazy"></a>
         <div class="txtarea">
          <a href="<?php bloginfo('url'); ?>/servicepass/">
        <ul class="clearfix">
         <li>Service Pass</li>
         <li></li>
        </ul>
        <h3>サービスパス加盟店舗リスト</h3>
       </a>
      </div>
     </div>

     <!-- Strollinの投稿ができたら消す -->
     <style>
      .category-areaguide .post-list p {
       display: none;
      }
      .category-areaguide .hamachonews > a {
       border: 1px solid #cccccc;
       display: block;
      }
      .category-areaguide .hamachonews > a img {
       vertical-align: middle;
      }
     </style>
     <!-- /Strollinの投稿ができたら消す -->

     <?php endif; ?>

     <p>記事がありません。</p>

    <?php endif; ?>

    <p id="btnClick" style="text-align:center;"><img src="/wp-content/themes/hamacho/image/common/icon-more.svg" alt="MORE" /></p>
    <!-- ここをコメントアウト外せばデモがみれる（全部で何件や終わったら「おしまい」とでる） 参考: http://jsdo.it/szdi/h8GC
    <p class="total"></p>
    <p class="message"></p> -->

  </div>

  <?php get_sidebar(); ?>


</article>


<!-- JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.js"></script>
<script>
$(function() {
	$('img.lazy').lazyload({
  threshold: 400,
  failure_limit: 10,
 });
});
</script>
<script>

<?php if(is_category('people','story')) : // PeopleとStoryの時は8件表示 ?>


$(document).ready(function(){
   // リストの総数を取得
   var n = $(".hamachonews").length;
   $("p.total").text("全部で" + n + "個");

   // リストの3つめ以降非表示
   $(".hamachonews:gt(7)").hide();

    if(n <= 8){
        $("#btnClick").hide();
    }


   var Num = 8;
   $("#btnClick").click(function(){
       // クリックするごとに+6
       Num +=8;
       // Num+6つ目以前を表示
  	$(".hamachonews:lt("+Num+")").show();

       // 「これ以上ありません」を表示
       if(n <= Num){
           $("p.message").text("おしまい");
           $("#btnClick").hide();
       }
   })
});

<?php else: // その他は6件表示 ?>

$(document).ready(function(){
   // リストの総数を取得
   var n = $(".hamachonews").length;
   $("p.total").text("全部で" + n + "個");

   // リストの3つめ以降非表示
   $(".hamachonews:gt(5)").hide();

    if(n <= 6){
        $("#btnClick").hide();
    }


   var Num = 6;
   $("#btnClick").click(function(){
       // クリックするごとに+6
       Num +=6;
       // Num+6つ目以前を表示
  	$(".hamachonews:lt("+Num+")").show();

       // 「これ以上ありません」を表示
       if(n <= Num){
           $("p.message").text("おしまい");
           $("#btnClick").hide();
       }
   })
});

<?php endif; ?>

</script>



<style>
.hamachonews a img {
 top: 0 !important;
 vertical-align: inherit;
}
#btnClick {
    width: 26px;
    height: auto;
    margin: 0 auto;
    cursor: pointer;
}

@media screen and (max-width: 967px) {
#btnClick {
    width: 14px;
    height: auto;
    margin: 0 auto 30px;
    cursor: pointer;
}
}
</style>


<?php get_footer(); ?>
