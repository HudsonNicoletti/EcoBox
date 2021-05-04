$("#nature").on("change", function(data){

  $("[data-ocupacao]").hide();

  switch ($("#nature").val()) {

    case "aposentado-pensionista":
      $("[data-ocupacao='1']").show();
    break;
    case "assalariado":
      $("[data-ocupacao='2']").show();
    break;
    case "liberal":
      $("[data-ocupacao='2']").show();
    break;
    case "autonomo":
      $("[data-ocupacao='2']").show();
    break;
    case "funcionario-publico":
      $("[data-ocupacao='2']").show();
    break;
    case "empresario":
      $("[data-ocupacao='3']").show();
    break;
    default:

  }

});

$("[data-addr]").on("change", function(data){

  switch ($(this).val())
  {
    case "same":
      $("[data-other]").hide();
    break;
    case "other":
      $("[data-other]").attr("style","display: flex;");
    break;


  }

});
