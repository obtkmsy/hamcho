<!DOCTYPE html>
<html lang="ja" id="anchortop">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1,maximum-scale=1">
<link rel="shortcut icon" href="<?= get_template_directory_uri(); ?>/image/common/favicon.ico">
<?php if (is_front_page()) { ?><title><?php bloginfo('name'); ?></title>
<?php } elseif (is_category()) { ?><title><?php single_cat_title(); ?><?php if(get_query_var('paged')) echo ' ページ'.get_query_var('paged'); ?>｜<?php bloginfo('name'); ?></title>
<?php } elseif (is_tag()) { ?><title><?php single_tag_title(); ?><?php if(get_query_var('paged')) echo ' ページ'.get_query_var('paged'); ?>｜<?php bloginfo('name'); ?></title>
<?php } elseif (is_post_type_archive()) { ?><title><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?><?php if(get_query_var('paged')) echo ' ページ'.get_query_var('paged'); ?>｜<?php bloginfo('name'); ?></title>
<?php } elseif (is_day()) { ?><title><?php the_time('F jS, Y'); ?><?php if(get_query_var('paged')) echo ' ページ'.get_query_var('paged'); ?>｜<?php bloginfo('name'); ?></title>
<?php } elseif (is_month()) { ?><title><?php the_time('F, Y'); ?><?php if(get_query_var('paged')) echo ' ページ'.get_query_var('paged'); ?>｜<?php bloginfo('name'); ?></title>
<?php } elseif (is_year()) { ?><title><?php the_time('Y'); ?><?php if(get_query_var('paged')) echo ' ページ'.get_query_var('paged'); ?>｜<?php bloginfo('name'); ?></title>
<?php } elseif (is_author()) { ?><title><?php the_author(); ?><?php if(get_query_var('paged')) echo ' ページ'.get_query_var('paged'); ?>｜<?php bloginfo('name'); ?></title>
<?php } else { ?><title><?php the_title(''); ?>｜<?php bloginfo('name'); ?></title>
<?php } ?>
<?php if(is_front_page()): ?><meta name="description" content="<?php bloginfo('description'); ?>"><?php endif; ?>
<?php if (is_page(20)) : ?>
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="cache-control" content="no-cache" />
<meta http-equiv="expires" content="0" />
<?php endif; ?>
<link href="<?php bloginfo('stylesheet_url'); ?>?v=1.0" rel="stylesheet">
<link href="<?= get_template_directory_uri(); ?>/css/colorbox.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/drawer/3.1.0/css/drawer.min.css">
<?php //wp_deregister_script('jquery'); ?>
<!-- <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script> -->
<script
  src="https://code.jquery.com/jquery-1.12.4.js"
  integrity="sha256-Qw82+bXyGq6MydymqBxNPYTaUXXq7c8v3CwiYwLLNXU="
  crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/iScroll/5.1.3/iscroll.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/drawer/3.1.0/js/drawer.min.js"></script>
<script src="<?= get_template_directory_uri(); ?>/js/jquery.colorbox-min.js"></script>
<!-- <script src="<?= get_template_directory_uri(); ?>/BlackAndWhite/jquery.BlackAndWhite.js"></script> -->
<?php if (wp_is_mobile()): else: ?>
<script src="<?= get_template_directory_uri(); ?>/scroll/scroll.js"></script>
<script src="<?= get_template_directory_uri(); ?>/font-size/change.js"></script>
<?php endif; ?>
<!-- <script>
$(function () {
	$('.bwWrapper').BlackAndWhite();
});
</script> -->
<?php if (wp_is_mobile()): ?>
<script>
	$(document).ready(function() {
	 $(".drawer").drawer();
	});
</script>
<?php endif; ?>
<script type="text/javascript">
$(function(){
	$('a[href^="#anchortop"]').click(function(){
		var speed = 500;
		var href= $(this).attr("href");
		var target = $(href == "#" || href == "" ? 'html' : href);
		var position = target.offset().top;
		$("html, body").animate({scrollTop:position}, speed, "swing");
		return false;
	});
});
</script>



<link rel="icon" href="<?= get_template_directory_uri(); ?>/favicon.ico" type="image/x-icon">
<link rel="alternate" type="application/rss+xml" title="<?php bloginfo('name'); ?> RSS Feed" href="<?php bloginfo('rss2_url'); ?>">
<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
<!--[if lt IE 9]>
<script src="<?= get_template_directory_uri(); ?>/css3-mediaqueries.js"></script>
<script src=<"<?= get_template_directory_uri(); ?>/html5shiv-printshiv.js"></script>
<![endif]-->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-YQFSBQFS2Z"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-YQFSBQFS2Z');
</script>

<?php wp_head(); ?>
</head>

<?php if (wp_is_mobile()): //ここから以下はSPの場合 ?>
<body <?php body_class('drawer drawer--right'); ?>>
		<button type="button" class="drawer-toggle drawer-hamburger">
			<span class="sr-only">toggle navigation</span>
			<span class="drawer-hamburger-icon"></span>
		</button>

		<nav class="drawer-nav" role="navigation">
      <div class="drawer-inner">
        <ul class="drawer-menu">
          <li><a href="<?php bloginfo('url'); ?>/newsandtopics/"><img src="<?= get_template_directory_uri(); ?>/image/drawer-nav/nav-newsandtopics.png" width="201" height="41" alt="NEWS AND TOPICS"></a></li>
          <li><a href="<?php bloginfo('url'); ?>/people/"><img src="<?= get_template_directory_uri(); ?>/image/drawer-nav/nav-people.png" width="76" height="40" alt="PEOPLE"></a></li>
          <li><a href="<?php bloginfo('url'); ?>/areaguide/"><img src="<?= get_template_directory_uri(); ?>/image/drawer-nav/nav-areaguide.png" width="138" height="40" alt="Area Guide"></a></li>
          <li><a href="http://areamanagement.hamacho.jp/" target="_blank"><img src="<?= get_template_directory_uri(); ?>/image/drawer-nav/nav-story.png" width="214" height="38" alt="STORY"></a></li>
          
        </ul>
        <ul class="info">
          <li><a href="<?php bloginfo('url'); ?>/about/"><img src="<?= get_template_directory_uri(); ?>/image/drawer-nav/about.png" width="40" height="14" alt="about"></a></li>
				      <li><a href="<?php bloginfo('url'); ?>/contact/"><img src="<?= get_template_directory_uri(); ?>/image/drawer-nav/contact.png" width="50" height="13" alt="contact"></a></li>
				      <li><a href="<?php bloginfo('url'); ?>/privacy/"><img src="<?= get_template_directory_uri(); ?>/image/drawer-nav/privacy-policy.png" width="90" height="15" alt="privacy policy"></a></li>
        </ul>
      </div>
		</nav>

		<header id="pagetop" class="pagetop">
		  <a class="hamacho-city-guide" href="<?php bloginfo('url'); ?>/"><img src="<?= get_template_directory_uri(); ?>/image/header/ttl-logo.svg" alt="<?php bloginfo('name'); ?>" width="106" height="12"></a>
		  <?php if(is_front_page()): ?>
				<div class="mainvisual">
		  <h1><a href="<?php bloginfo('url'); ?>/"><img src="<?= get_template_directory_uri(); ?>/image/top/logo.svg" alt="HAMACHO"></a></h1>
		  <!-- <h2>日本橋浜町。かつては、広大な武家屋敷が広がっていた古くから続く江戸の街。<br>
		  いま、その街で起こっているモノ、コト、ヒトをレポートします。</h2> -->
				</div>
				<!-- /.mainvisual -->
		  <?php endif; ?>
				<nav class="sp">
		    <ul class="clearfix">
		      <li><a href="<?php bloginfo('url'); ?>/newsandtopics/"><img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-01-sp.jpg" alt="NEWS and Topics"></a></li>
		      <li><a href="<?php bloginfo('url'); ?>/people/"><img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-02-sp.jpg" alt="People"></a></li>
		      <li><a href="<?php bloginfo('url'); ?>/areaguide/"><img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-04-sp.jpg" alt="Area Guide"></a></li>
		      <li><a href="http://areamanagement.hamacho.jp/" target="_blank"><img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-03-sp.jpg" alt="Story"></a></li>
		    </ul>
		  </nav>
		</header>

<?php else: //ここから以下はPCの場合 ?>

<body <?php body_class(); ?>>
<header id="pagetop" class="pagetop pc-header">
  <div class="info">
    <div class="info-inner clearfix">
      <a class="hamacho-city-guide" href="<?php bloginfo('url'); ?>/"><img src="<?= get_template_directory_uri(); ?>/image/header/ttl-logo.svg" alt="<?php bloginfo('name'); ?>" width="106" height="12"></a>
      <ul>
        <li><a href="<?php bloginfo('url'); ?>/about/"><img src="<?= get_template_directory_uri(); ?>/image/header/ttl-about.svg" alt="about" width="43" height="13"></a></li>
        <li><a href="<?php bloginfo('url'); ?>/contact/"><img src="<?= get_template_directory_uri(); ?>/image/header/ttl-contact.svg" alt="contact" width="52" height="12"></a></li>
        <li style="margin-top: 4px;"><a href="<?php bloginfo('url'); ?>/privacy/"><img src="<?= get_template_directory_uri(); ?>/image/header/ttl-privacy.svg" alt="privacy policy" width="96" height="17"></a></li>
      </ul>
    </div>

				<!-- subnav clone -->
				<nav class="pcclone" id="pcclone">
						<ul class="clearfix">
								<li class="nat">
									<a href="<?php bloginfo('url'); ?>/newsandtopics/">
										<div class="txtarea">
										<h3><img src="<?= get_template_directory_uri(); ?>/image/nav/ttl-nav-newsandtopics.svg" width="139" height="39" alt="NEWS and Topics"></h3>
										<!-- <p>お祭りや運動会、マルシェなど、浜町で催されるイベント毎のお知らせやレポート</p> -->
											<div class="arrow"><img src="<?= get_template_directory_uri(); ?>/image/common/icon-arrow-white.svg"></div>
										</div>
										<img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-01.jpg" alt="NEWS and Topics">
									</a>
								</li>
								<li class="people">
									<a href="<?php bloginfo('url'); ?>/people/">
										<div class="txtarea">
										<h3><img src="<?= get_template_directory_uri(); ?>/image/nav/ttl-nav-people.svg" width="54" height="38" alt="People"></h3>
										<!-- <p>古くから続く江戸の街。歴史と伝統を受け継ぎながら、働き暮らしを営む人々の言葉を通して魅力を紐解きながらお届けします。</p> -->
											<div class="arrow"><img src="<?= get_template_directory_uri(); ?>/image/common/icon-arrow-white.svg"></div>
										</div>
										<img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-02.jpg" alt="People">
									</a>
								</li>
								<li class="areaguide">
									<a href="<?php bloginfo('url'); ?>/areaguide/">
										<div class="txtarea">
										<h3><img src="<?= get_template_directory_uri(); ?>/image/nav/ttl-nav-areaguide.svg" width="101" height="39" alt="Area guide"></h3>
										<!-- <p>浜町から日本橋界隈のおすすめお散歩コースやお得なサービスパスの情報はこちらから。</p> -->
											<div class="arrow"><img src="<?= get_template_directory_uri(); ?>/image/common/icon-arrow-white.svg"></div>
										</div>
										<img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-04.jpg" alt="Area Guide">
									</a>
								</li>
								<li class="story">
									<a href="http://areamanagement.hamacho.jp/" target="_blank" rel="noopener">
										<div class="txtarea">
										<h3><img src="<?= get_template_directory_uri(); ?>/image/nav/ttl-nav-story.svg" width="101" height="39" alt="Area guide"></h3>
										<!-- <p>浜町から日本橋界隈のおすすめお散歩コースやお得なサービスパスの情報はこちらから。</p> -->
											<div class="arrow"><img src="<?= get_template_directory_uri(); ?>/image/common/icon-arrow-white.svg"></div>
										</div>
										<img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-03.jpg" alt="Area Management">
									</a>
								</li>
						</ul>
				</nav>
				<!-- /subnav clone -->

  </div>
  <?php if(is_front_page()): //TOPページのみ ?>
		<div class="mainvisual">
	  <h1><a href="<?php bloginfo('url'); ?>/"><img src="<?= get_template_directory_uri(); ?>/image/top/logo.svg" alt="HAMACHO"></a></h1>
	  <!-- <h2>日本橋浜町。かつては、広大な武家屋敷が広がっていた古くから続く江戸の街。<br>
	  いま、その街で起こっているモノ、コト、ヒトをレポートします。</h2> -->
		</div>
		<!-- /.mainvisual -->
  <?php endif; ?>

  <nav class="pc">
			<ul class="clearfix">
					<li class="nat">
						<a href="<?php bloginfo('url'); ?>/newsandtopics/">
							<div class="txtarea">
							<h3><img src="<?= get_template_directory_uri(); ?>/image/nav/ttl-nav-newsandtopics.svg" width="139" height="39" alt="NEWS and Topics"></h3>
							<!-- <p>お祭りや運動会、マルシェなど、浜町で催されるイベント毎のお知らせやレポート</p> -->
								<div class="arrow"><img src="<?= get_template_directory_uri(); ?>/image/common/icon-arrow-white.svg"></div>
							</div>
							<img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-01.jpg" alt="NEWS and Topics">
						</a>
					</li>
					<li class="people">
						<a href="<?php bloginfo('url'); ?>/people/">
							<div class="txtarea">
							<h3><img src="<?= get_template_directory_uri(); ?>/image/nav/ttl-nav-people.svg" width="54" height="38" alt="People"></h3>
							<!-- <p>古くから続く江戸の街。歴史と伝統を受け継ぎながら、働き暮らしを営む人々の言葉を通して魅力を紐解きながらお届けします。</p> -->
								<div class="arrow"><img src="<?= get_template_directory_uri(); ?>/image/common/icon-arrow-white.svg"></div>
							</div>
							<img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-02.jpg" alt="People">
						</a>
					</li>
					<li class="areaguide">
						<a href="<?php bloginfo('url'); ?>/areaguide/">
							<div class="txtarea">
							<h3><img src="<?= get_template_directory_uri(); ?>/image/nav/ttl-nav-areaguide.svg" width="101" height="39" alt="Area guide"></h3>
							<!-- <p>浜町から日本橋界隈のおすすめお散歩コースやお得なサービスパスの情報はこちらから。</p> -->
								<div class="arrow"><img src="<?= get_template_directory_uri(); ?>/image/common/icon-arrow-white.svg"></div>
							</div>
							<img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-04.jpg" alt="Area Guide">
						</a>
					</li>
					<li class="story">
						<a href="http://areamanagement.hamacho.jp/" target="_blank">
							<div class="txtarea">
							<h3><img src="<?= get_template_directory_uri(); ?>/image/nav/ttl-nav-story.svg" width="101" height="39" alt="Area guide"></h3>
							<!-- <p>浜町から日本橋界隈のおすすめお散歩コースやお得なサービスパスの情報はこちらから。</p> -->
								<div class="arrow"><img src="<?= get_template_directory_uri(); ?>/image/common/icon-arrow-white.svg"></div>
							</div>
							<img src="<?= get_template_directory_uri(); ?>/image/nav/nav-img-03.jpg" alt="story">
						</a>
					</li>
			</ul>
  </nav>

  <?php if (wp_is_mobile()): else: ?>
  <div class="font-size<?php if(is_front_page()): ?> font-size-top<?php endif; ?>">
    <img class="font-big-button" src="<?= get_template_directory_uri(); ?>/image/font-size/big.svg" width="36" height="15" alt="大">
    <img class="font-small-button" src="<?= get_template_directory_uri(); ?>/image/font-size/small.svg" width="34" height="13" alt="小">
  </div>
  <?php endif; ?>

</header>
<?php endif; ?>
