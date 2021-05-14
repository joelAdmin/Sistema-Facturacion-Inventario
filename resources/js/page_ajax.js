function ejemplo(){
    alert('entro');
}

function ajaxLoadFrontend(filename, cont_table) 
{
	cont_table = typeof cont_table !== 'undefined' ? cont_table : 'cont_table';
	$.ajax({
		type: "GET",
		url: filename,
		contentType: false,
		success: function (data) {
			$("#" + cont_table).html(data);
		},
		error: function (xhr, status, error) {
			alert(xhr.responseText);
		}
	});
}

function ajaxLoadFronModal(filename, cont_table, id_modal) 
{
	cont_table = typeof cont_table !== 'undefined' ? cont_table : 'cont_table';
	$.ajax({
		type: "GET",
		url: filename,
		contentType: false,
		success: function (data) {
            $("#" + cont_table).html(data);
            $('#'+id_modal).modal({backdrop: 'static', keyboard: false, show:true});
		},
		error: function (xhr, status, error) {
			alert(xhr.responseText);
		}
	});
}
