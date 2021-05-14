<style type="text/css">
			
  * {
    margin:0px;
    padding:0px;
  }
  
  #header {
    margin:auto;
    width:500px;
    font-family:Arial, Helvetica, sans-serif;
  }
  
  ul, ol {
    list-style:none;
  }
  
  .nav > li {
    float:left;
  }
  
  .nav li a {
    background-color:#fff;
    color:#000;
    text-decoration:none;
    padding:10px 12px;
    display:block;
  }
  
  .nav li a:hover {
    background-color:#F8F4F3;
  }
  
  .nav li ul {
    display:none;
    position:absolute;
    min-width:140px;
  }
  
  .nav li:hover > ul {
    display:block;
  }
  
  .nav li ul li {
    position:relative;
  }
  
  .nav li ul li ul {
    right:-140px;
    top:0px;
  }
  
</style>
<div class="main_nav_container">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-right">
                <div class="logo_container">
                    <a href="#">colo<span>shop</span></a>
                </div>
                <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #fff">
                  <a class="navbar-brand" href="#">Navbar</a>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                  </button>

                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="nav">
                      @foreach($menus as $menu)
                        <li class="">
                          @if($menu->evento == 1)
                            <a class="" href="#"  onclick='ajaxPageLoad("/backend/menu/showAjax/{{$menu->id}}", "content_page");'><i class="{{$menu->claseccs}}"></i> {{$menu->nombre}} <span class="sr-only">(current)</span></a>
                          @else
                            <a class="" href="{{$menu->url}}" >{{$menu->nombre}} <span class="sr-only">(current)</span></a>
                          @endif
                          <ul>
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
                    </ul>
                   <!-- <ul class="navbar_menu">
                        <li><a href="#">home</a></li>
                        <li><a href="#">shop</a></li>
                        <li><a href="#">promotion</a></li>
                        <li><a href="#">pages</a></li>
                        <li>
                            <a href="#">blog</a>
                        </li>
                        <li><a href="contact.html">contact</a></li>
                    </ul>
                    <ul class="navbar_user">
                        <li><a href="#"><i class="fa fa-search" aria-hidden="true"></i></a></li>
                        <li><a href="#"><i class="fa fa-user" aria-hidden="true"></i></a></li>
                        <li class="checkout">
                            <a href="#">
                                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                <span id="checkout_items" class="checkout_items">2</span>
                            </a>
                        </li>
                    </ul>
                    <div class="hamburger_container">
                        <i class="fa fa-bars" aria-hidden="true"></i>
                    </div>-->
                </nav>
            </div>
        </div>
    </div>
</div>
