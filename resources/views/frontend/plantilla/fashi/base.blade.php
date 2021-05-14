<!DOCTYPE html>
<html lang="zxx">

<head>
    @include('frontend.plantilla.fashi.head')
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <header class="header-section">
        @include('frontend.plantilla.fashi.top_nav')
        @include('frontend.plantilla.fashi.main_nav')
    </header>
    <!-- Header End -->

    <!-- Hero Section Begin -->
    @include('frontend.plantilla.fashi.banner')
    <!-- Hero Section End -->

    <!-- Banner Section Begin -->
    @include('frontend.plantilla.fashi.banner_section')
    <!-- Banner Section End -->

    <!-- Women Banner Section Begin -->
    @include('frontend.plantilla.fashi.banner_section_izquierda')
    <!-- Women Banner Section End -->

    <!-- Deal Of The Week Section Begin-->
    @include('frontend.plantilla.fashi.oferta_time')
    <!-- Deal Of The Week Section End -->

    <!-- Man Banner Section Begin -->
    @include('frontend.plantilla.fashi.banner_section_derecha')
    <!-- Man Banner Section End -->

    <!-- Instagram Section Begin -->
    @include('frontend.plantilla.fashi.foto_instagram')
    <!-- Instagram Section End -->

    <!-- Latest Blog Section Begin -->
    @include('frontend.plantilla.fashi.blog')
    <!-- Latest Blog Section End -->

    <!-- Partner Logo Section Begin -->
    @include('frontend.plantilla.fashi.partner')
    <!-- Partner Logo Section End -->

    <!-- Footer Section Begin -->
    @include('frontend.plantilla.fashi.footer')
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    @include('frontend.plantilla.fashi.script')
</body>

</html>