<!DOCTYPE html>
<html lang="en">
<head>
	@include('frontend.plantilla.shop.script')
	 @include('frontend.plantilla.shop.head')
</head>
<body>

<div class="super_container">

	<!-- Header -->

	<header class="header trans_300">		
        @include('frontend.plantilla.shop.top_nav')
        @include('frontend.plantilla.shop.main_nav')	
	</header>

	<!--<div class="fs_menu_overlay"></div>
	<div class="hamburger_menu">
		<div class="hamburger_close"><i class="fa fa-times" aria-hidden="true"></i></div>
		<div class="hamburger_menu_content text-right">
			<ul class="menu_top_nav">
				<li class="menu_item has-children">
					<a href="#">
						usd
						<i class="fa fa-angle-down"></i>
					</a>
					<ul class="menu_selection">
						<li><a href="#">cad</a></li>
						<li><a href="#">aud</a></li>
						<li><a href="#">eur</a></li>
						<li><a href="#">gbp</a></li>
					</ul>
				</li>
				<li class="menu_item has-children">
					<a href="#">
						English
						<i class="fa fa-angle-down"></i>
					</a>
					<ul class="menu_selection">
						<li><a href="#">French</a></li>
						<li><a href="#">Italian</a></li>
						<li><a href="#">German</a></li>
						<li><a href="#">Spanish</a></li>
					</ul>
				</li>
				<li class="menu_item has-children">
					<a href="#">
						My Account
						<i class="fa fa-angle-down"></i>
					</a>
					<ul class="menu_selection">
						<li><a href="#"><i class="fa fa-sign-in" aria-hidden="true"></i>Sign In</a></li>
						<li><a href="#"><i class="fa fa-user-plus" aria-hidden="true"></i>Register</a></li>
					</ul>
				</li>
				<li class="menu_item"><a href="#">home</a></li>
				<li class="menu_item"><a href="#">shop</a></li>
				<li class="menu_item"><a href="#">promotion</a></li>
				<li class="menu_item"><a href="#">pages</a></li>
				<li class="menu_item"><a href="#">blog</a></li>
				<li class="menu_item"><a href="#">contact</a></li>
			</ul>
		</div>
	</div>-->

	<!-- Slider -->
    @include('frontend.plantilla.shop.banner_slider')
	<!-- Banner -->
	<br/>
	<div id="content_page">
	<div id="content_table">
		grgrgrg
	</div>
	</div>
    @include('frontend.plantilla.shop.banner')

	
	<!-- New Arrivals -->

	@include('frontend.plantilla.shop.new_producto')

	<!-- Deal of the week -->

	@include('frontend.plantilla.shop.oferta')

	<!-- Best Sellers -->

	@include('frontend.plantilla.shop.favorito')

	<!-- Benefit -->

	@include('frontend.plantilla.shop.beneficio')

	<!-- Blogs -->

	@include('frontend.plantilla.shop.blogs')

	<!-- Newsletter -->

	@include('frontend.plantilla.shop.newsletter')

	<!-- Footer -->

	@include('frontend.plantilla.shop.footer')

</div>

<script>

	ajaxLoadFrontend('/frontend/noticias', 'content_table');
</script>
</body>

</html>
