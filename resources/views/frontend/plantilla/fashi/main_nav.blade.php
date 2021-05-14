<div class="nav-item">
    <div class="container">
        <div class="nav-depart">
            <div class="depart-btn">
                <i class="ti-menu"></i>
                <span>All departments</span>
                <ul class="depart-hover">
                    <li class="active"><a href="#">Women’s Clothing</a></li>
                    <li><a href="#">Men’s Clothing</a></li>
                    <li><a href="#">Underwear</a></li>
                    <li><a href="#">Kid's Clothing</a></li>
                    <li><a href="#">Brand Fashion</a></li>
                    <li><a href="#">Accessories/Shoes</a></li>
                    <li><a href="#">Luxury Brands</a></li>
                    <li><a href="#">Brand Outdoor Apparel</a></li>
                </ul>
            </div>
        </div>
        <nav class="nav-menu mobile-menu">
            <ul>
                @foreach($menus as $menu)
                    <li class="">
                        @if($menu->evento == 1)
                            <a class="" href="#"  onclick='ajaxPageLoad("/backend/menu/showAjax/{{$menu->id}}", "content_page");'><i class="{{$menu->claseccs}}"></i> {{$menu->nombre}} <span class="sr-only">(current)</span></a>
                        @else
                            <a class="" href="{{$menu->url}}" >{{$menu->nombre}} <span class="sr-only">(current)</span></a>
                        @endif
                        <ul class="dropdown">
                            @foreach($submenus as $submenu)
                              @if($submenu->menu_id == $menu->id)
                                @if($submenu->evento == 1)
                                  <li><a href="#" onclick='ajaxPageLoad("/backend/submenu/showAjax/{{$submenu->id}}", "content_page");'></i> {{$submenu->nombre}}</a></li>
                                @else
                                  <li><a href="{{$menu->url}}"><i class="{{$menu->claseccs}}"></i> {{$submenu->nombre}}</a></li>
                                @endif  
                              @endif  
                            @endforeach
                        </ul>
                    </li>
                @endforeach
              {{--  <li class="active"><a href="./index.html">Home</a></li>
                <li><a href="./shop.html">Shop</a></li>
                <li><a href="#">Collection</a>
                    <ul class="dropdown">
                        <li><a href="#">Men's</a></li>
                        <li><a href="#">Women's</a></li>
                        <li><a href="#">Kid's</a></li>
                    </ul>
                </li>
                <li><a href="./blog.html">Blog</a></li>
                <li><a href="./contact.html">Contact</a></li>
                <li><a href="#">Pages</a>
                    <ul class="dropdown">
                        <li><a href="./blog-details.html">Blog Details</a></li>
                        <li><a href="./shopping-cart.html">Shopping Cart</a></li>
                        <li><a href="./check-out.html">Checkout</a></li>
                        <li><a href="./faq.html">Faq</a></li>
                        <li><a href="./register.html">Register</a></li>
                        <li><a href="./login.html">Login</a></li>
                    </ul>
                </li>--}}
            </ul>
        </nav>
        <div id="mobile-menu-wrap"></div>
    </div>
</div>