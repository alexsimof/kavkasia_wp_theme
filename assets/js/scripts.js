// ..анимация поиска

let popupToggle = jQuery(".btn");
popupToggle.on("click", function (event) {
  event.preventDefault();
  jQuery(".popup").slideToggle(200);
});

// ...карта грузии

jQuery(document).ready(function ($) {
  var sector = 0;
  $("area").hover(
    function () {
      sector = $(this).data("sector");
      $("#sector" + sector).css("display", "block");
    },
    function () {
      $("#sector" + sector).css("display", "none");
    }
  );
});

// мобильное меню

let menuToggle = $(".header-menu-toggle");
menuToggle.on("click", function (event) {
  event.preventDefault();
  $(".header-nav").slideToggle(200);
});
