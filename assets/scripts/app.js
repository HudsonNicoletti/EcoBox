
$("ul.titles > [data-tab]").on("click", function(i){
  let data = $(this).attr("data-tab");


  $("ul.titles > [data-tab].active").removeClass("active");

  $(this).addClass("active");

  $("ul.contents > [data-tab]").removeClass("active");
  $("ul.contents > [data-tab='"+data+"']").addClass("active");

  console.log(data);
});
