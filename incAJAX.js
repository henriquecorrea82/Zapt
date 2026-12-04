var req;

function abrirAjax(){
	var xajax;
	try{ 
		xajax = new XMLHttpRequest(); // XMLHttpRequest para browsers como: Firefox, Safari, dentre outros.
	}catch(ee){
		try{
			xajax = new ActiveXObject("Msxml2.XMLHTTP"); // Para o IE da MS
		}catch(e){
			try{
				xajax = new ActiveXObject("Microsoft.XMLHTTP"); // Para o IE da MS
			}catch(E){
				xajax = false;
			}
		}
	}
	return xajax;
}

var contar_aguarde = 0;
function CarregaConteudo(arquivo, destino, formulario, metodo, aguarde){
	var ajax = abrirAjax();
	contar_aguarde++;

	if(metodo == 'POST'){
		ajax.open("POST",arquivo,true);
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded")
		ajax.setRequestHeader("encoding", "ISO-8859-1"); 
	}
	ajax.onreadystatechange=function() {
		if(ajax.readyState == 1) {
			if(aguarde){	
				__loadMostra()
			}else{
				document.getElementById(destino).innerHTML = "Carregando...";
			}
		}
		if(ajax.readyState == 4) {
			contar_aguarde--;
			if(aguarde){	
				if(contar_aguarde <= 0){
					__loadEsconde();
				}
			}
			document.getElementById(destino).innerHTML = unescape(ajax.responseText);
			// Esta função executa os scripts que são criados na página gerada
			var scripts = document.getElementById(destino).getElementsByTagName("script");
			if (scripts.length > 0){
				for(kik = 0; kik < scripts.length; kik++){
					s = scripts[kik].innerHTML;
					eval(s);
				}
			}
		}
	}
	content = ''
	ecomercial = '';
	if(formulario){	
		eval('form = document.'+formulario+'')
		for(isis = 0; isis < form.elements.length; isis++){
			if(form.elements[isis].name){
				//alert(document.formulario.elements[isis].value.replace(/&/g,"%26"))
				content += ecomercial + form.elements[isis].name + '=' + escape(form.elements[isis].value) + '';
				ecomercial = '&';
			}
		}
	}else{
		metodo = null
	}
	
	if(metodo == 'POST'){
		content = content.replace(/ /g,"%20")
		content = content.replace(/'/g,"")
		content = content.replace(/"/g,"")
		content = content.replace(/\n/g,"<br>")
		content = content.replace(/~/g,"")
		content = content.replace(/\+/g,"%2b");
		ajax.send(content)
	}else{
		if(content ==''){
			ajax.open("GET",arquivo,true);
		}else{
			if( arquivo.indexOf('?') >= 0 ){
				ajax.open("GET",arquivo+'&'+content,true);
			}else{
				ajax.open("GET",arquivo+'?'+content,true);
			}
		}
		ajax.send(null);
	}
}

