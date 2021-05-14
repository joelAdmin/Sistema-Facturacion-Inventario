<?php 
	$i=0; 
	$count = $banners->count();
	$arreglo =array();
?>

@foreach($banners as $banner)
	@if($i < $count)
	<?php
		$html = $banner->contenido;
		array_push($arreglo, array('imagen'=>asset(''.$banner->archivo->url.'/'.$banner->archivo->nombre.''), 'titulo'=>$banner->nombre, 'html'=>$html));
	?>
	@endif	
@endforeach

{!! Html::slider_banner('banner_firts', 960, 335, $arreglo) !!}
