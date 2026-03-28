$(function(){
 var header = $('.pc-header');
 var headermainvisual = $('.mainvisual')

 header_offset = header.offset();
 header_height = header.height();
 mainvisual_height = headermainvisual.height();
 header_otherheight = header_height - mainvisual_height;

  $(window).on('load scroll', function () {
   if($(window).scrollTop() > header_offset.top + header_height) {
    header.addClass('scroll');
    $("article.toppage").css("margin-top", (header_otherheight) + "px");
    $(".category article,.single-post article,article.about,article.contact,article.privacy,article.strollin,article.hamap,article.servicepass").css("margin-top", (header_height + 35) + "px");
   }else {
    header.removeClass('scroll');
    $("article.toppage").css("margin-top", 0 + "px");
    $(".category article,.single-post article,article.about,article.contact,article.privacy,article.strollin,article.hamap,article.servicepass").css("margin-top", 43 + "px");
   }
  });


});
