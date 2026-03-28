<?php get_header(); ?>

<article class="contact">
 <h1><img src="<?php bloginfo('template_url'); ?>/image/page/contact/contact.svg" width="125" height="56" alt="Contact"></h1>
 <?php echo do_shortcode( '[contact-form-7 id="60" title="Contact"]' ); ?>
</article>
<script>
  var select = document.querySelector("select");
  var placeHolderColor = "#666666";
  var selectColor = "black";
  select.onchange = handleChange;
  function styleColorChange(length) {
    if (length > 0) {
      select.style.color = selectColor;
    } else {
      select.style.color = placeHolderColor;
    }
  }
  function handleChange(e) {
    styleColorChange(e.target.value.length);
  }
  window.onload = function() {
    styleColorChange(select.value.length);
  }
</script>
<?php get_footer(); ?>
