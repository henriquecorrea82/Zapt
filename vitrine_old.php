<?php
/*
Plugin Name: Nome do Plugin
Plugin URI: http://Endereço_da_pagina
Description: Descrição simples e curta do plugin
Version: A versão atual do plugin, ex.: 1.0
Author: Nome do Autor do Plugin
Author URI: http://Endereço_do_site_do_autor
*/

//$url = $_GET['url'];
$url = 'http://xml.shopping.uol.com.br/todos.html?idtURL=64806';

#carrega o arquivo xml e retorna o array
$xml = simplexml_load_file($url);
//$xml = simplexml_load_file('todos.xml');

$result = '';
$catm = $xml->pc->catm;
$arr_sort = array();

/*for($vit = 0; $vit < 4; $vit++){
//foreach($xml->pc->catm as $catm){
	$sort = rand(0, count($xml->pc->catm) -1);
	$s_ = 0;
	while($s_ < count($arr_sort)){
		if($sort == $arr_sort[$s_]){
			$sort = rand(0, count($xml->pc->catm)-1);
			$s_ = 0;
		}else{
			$s_ ++;
		}
	}
	array_push($arr_sort,$sort);
	
	$result .= '<a href="'.$catm[$sort]->lnk["url"].'" target="_blank/">';
	$result .= '<div class="vitrine_produto">';			
	$result .= '<img src="'.$catm[$sort]->img->scr['url'].'" border="0"/>';
	$result .= '<span>'.utf8_decode($catm[$sort]->n).'</span>';
	$result .= '</div></a>';
}
*/
$catr = $xml->pc->catr;



$categoria = 516;
$subcategoria = 519;

$xml_cat = 0;
$achou = false;


/*function urlCategorias($xml, $categoria, $subcategoria){
	$xml_subcat = '';
	$xml_cat = '';
	for($vit = 0; $vit < count($xml->pc->catr); $vit ++){
		if($xml->pc->catr[$vit]['raiz'] == $categoria){
			for($vit2 = 0; $vit2 < count($xml->pc->catr[$vit]->fil); $vit2++){
				if($xml->pc->catr[$vit]->fil[$vit2]['id'] == $subcategoria){
					$xml_subcat = $xml->pc->catr[$vit]->fil[$vit2]->lnk['url'];
					$vit2 = count($xml->pc->catr[$vit]->fil);
				}
			}
			$xml_cat = $xml->pc->catr[$vit]->lnk['url'];
			$vit = count($xml->pc->catr);
		}
	}
	if($xml_subcat == ''){ return $xml_cat; }else{ return $xml_subcat; }
}
*/
$xml_produto = simplexml_load_file(urlCategorias($xml, $categoria, $subcategoria));
$arr_sort = array();

for($vit = 0; $vit < 4; $vit++){
	$sort = rand(0, count($xml_produto->po->ofr) -1);
	$s_ = 0;
	while($s_ < count($arr_sort)){
		if($sort == $arr_sort[$s_]){
			$sort = rand(0, count($xml_produto->po->ofr)-1);
			$s_ = 0;
		}else{
			$s_ ++;
		}
	}
	array_push($arr_sort,$sort);
	
	$result .= '<a href="'.$xml_produto->po->ofr[$sort]->prd->lnk['url'].'" target="_blank/">';
	$result .= '<div class="vitrine_produto">';			
	$result .= '<img src="'.$xml_produto->po->ofr[$sort]->prd->img->src['url'].'" border="0" title="'.utf8_decode($xml_produto->po->ofr[$sort]->prd->n).'"/>';
	$result .= '<span>'.substr(utf8_decode($xml_produto->po->ofr[$sort]->prd->n),0,75).'</span>';
	$result .= '</div></a>';
}
$result .= '<div id="vitrine_rodape">';


for($vit = 0; $vit < 5; $vit++){
	$sort = rand(0, count($xml->pc->catr) -1);
	$s_ = 0;
	while($s_ < count($arr_sort)){
		if($sort == $arr_sort[$s_]){
			$sort = rand(0, count($xml->pc->catr)-1);
			$s_ = 0;
		}else{
			$s_ ++;
		}
	}
	array_push($arr_sort,$sort);
	
	$result .= '<a href="'.$catr[$sort]->lnk['url'].'">'.utf8_decode($catr[$sort]->n).'</a>';
	if($vit != 4){$result .= ' | ';}
}

$result .= '</div>';

echo $result;
?>
