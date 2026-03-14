		$(document).ready(function(){
			load(1);
		});

		function load(page){
		
			var cant= $("#cant").val();
			var ready=$("#ready").val();
		//	var picktienda=$("#picktienda").val();
		//	if (sacado !== null) {var ready=$("#ready").val();}	 		
			var q=[];
			var n=[];

			for (var i=1; i<=cant; i++) {
				q[i]= $("#q"+i).val();
				n[i]= $("#n"+i).val();
			}

			if (q1 == null){  var q1= "";	}

			if (ready == null) {
				var parametros={'action':'ajax','page':page,'cant':cant,'q':q,'n':n};
				
			}else{
				var parametros={'action':'ajax','page':page,'cant':cant,'q':q,'n':n,'ready':ready};
			}
			
		

			$("#loader").fadeIn('slow');
			$.ajax({
				data: parametros,
            	type: 'POST',
				url:'./ajax/picking_final.php',
				 beforeSend: function(objeto){
				 $('#loader').html('<img src="./img/ajax-loader.gif"> Cargando...');
			  },
				success:function(data){
					$(".outer_div").html(data).fadeIn('slow');
					$('#loader').html('');
					
				}
			})
		}

	
		
			function eliminar (id)
		{
			var q= $("#q").val();
		if (confirm("Realmente deseas eliminar el producto")){	
		$.ajax({
        type: "GET",
        url: "./ajax/picking_final.php",
        data: "id="+id,"q":q,
		 beforeSend: function(objeto){
			$("#resultados").html("Mensaje: Cargando...");
		  },
        success: function(datos){
		$("#resultados").html(datos);
		load(1);
		}
			});
		}
		}
		
		
		
		
		
		
		

