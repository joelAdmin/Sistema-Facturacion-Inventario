{{--<section class="hero-section">
<div class="hero-items owl-carousel">
    <div class="single-hero-items set-bg" data-setbg="{{asset('plantilla/fashi/img/hero-1.jpg')}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <span>Bag,kids</span>
                    <h1>Black friday</h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                        incididunt ut labore et dolore</p>
                    <a href="#" class="primary-btn">Shop Now</a>
                </div>
            </div>
            <div class="off-card">
                <h2>Sale <span>50%</span></h2>
            </div>
        </div>
    </div>
    <div class="single-hero-items set-bg" data-setbg="{{asset('plantilla/fashi/img/hero-2.jpg')}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <span>Bag,kids</span>
                    <h1>Black friday</h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                        incididunt ut labore et dolore</p>
                    <a href="#" class="primary-btn">Shop Now</a>
                </div>
            </div>
            <div class="off-card">
                <h2>Sale <span>50%</span></h2>
            </div>
        </div>
    </div>
</div>
</section>--}}

<?php 
	$i=0; 
	$count = $banners->count();
	$arreglo =array();
?>
<section class="hero-section">
    <div class="hero-items owl-carousel">
        @foreach($banners as $banner)
            @if($i < $count)
                <div class="single-hero-items set-bg" data-setbg="{{asset(''.$banner->archivo->url.'/'.$banner->archivo->nombre.'')}}">
                    <div class="container">
                        {!! $banner->contenido !!}
                        <!--
                        <div class="row">
                            <div class="col-lg-5">
                                <span>Bag,kids</span>
                                <h1>Black friday</h1>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                                    incididunt ut labore et dolore</p>
                                <a href="#" class="primary-btn">Shop Now</a>
                            </div>
                        </div>
                        <div class="off-card">
                            <h2>Sale <span>50%</span></h2>
                        </div>-->
                    </div>
                </div>
            @endif	
        @endforeach
    </div>
</section>
