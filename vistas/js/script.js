var totalPaginas = Number($(".pagination").attr("totalPaginas"));
var paginaActual = Number($(".pagination").attr("paginaActual"));
var rutaActual = $("#rutaActual").val();
var rutaPagina = $(".pagination").attr("rutaPagina");
if ($(".pagination").length != 0) {
	
	$(".pagination").twbsPagination({
		totalPages: totalPaginas,
		startPage: paginaActual,
		visiblePages: 5,
		first: "First",
		last: "Last",
		prev: '<i class="fas fa-angle-left"></i>',
		next: '<i class="fas fa-angle-right"></i>'

	}).on("page", function(evt, page){

		if (rutaPagina != "") {

			window.location = rutaActual+"?"+page;

		}else{
			window.location = rutaActual+"?"+page;

		}

	})

}