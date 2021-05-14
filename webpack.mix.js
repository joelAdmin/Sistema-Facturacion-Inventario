const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */
mix.scripts([
    'public/plantilla/AdminLTE-2.4.10/bower_components/jquery/dist/jquery.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/jquery-ui/jquery-ui.min.js',
    'resources/js/toastr.min.js',
    'resources/js/confirm.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/bootstrap/dist/js/bootstrap.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/select2/dist/js/select2.full.min.js',
    'public/plantilla/AdminLTE-2.4.10/plugins/pace/pace.min.js',
    /*'public/plantilla/AdminLTE-2.4.10/plugins/input-mask/jquery.inputmask.js',
    'public/plantilla/AdminLTE-2.4.10/plugins/input-mask/jquery.inputmask.date.extensions.js',
    'public/plantilla/AdminLTE-2.4.10/plugins/input-mask/jquery.inputmask.extensions.js',*/
    //'https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/jQueryMask/src/jquery.mask.js',

    'public/plantilla/AdminLTE-2.4.10/bower_components/raphael/raphael.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/morris.js/morris.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js',
    'public/plantilla/AdminLTE-2.4.10/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js',
    'public/plantilla/AdminLTE-2.4.10/plugins/jvectormap/jquery-jvectormap-world-mill-en.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/jquery-knob/dist/jquery.knob.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/moment/min/moment.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/bootstrap-daterangepicker/daterangepicker.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js',

    'public/plantilla/AdminLTE-2.4.10/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js',

    'public/plantilla/AdminLTE-2.4.10/bower_components/datatables.net/js/jquery.dataTables.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/datatables.net/js/dataTables.buttons.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/datatables.net/js/jszip.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/datatables.net/js/pdfmake.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/datatables.net/js/vfs_fonts.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/datatables.net/js/buttons.html5.min.js',

    'public/plantilla/AdminLTE-2.4.10/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js',

    'public/plantilla/AdminLTE-2.4.10/bower_components/jquery-slimscroll/jquery.slimscroll.min.js',
    'public/plantilla/AdminLTE-2.4.10/bower_components/fastclick/lib/fastclick.js',

    'public/plantilla/AdminLTE-2.4.10/dist/js/adminlte.min.js',
    //'public/plantilla/AdminLTE-2.4.10/dist/js/pages/dashboard.js',
    'public/plantilla/AdminLTE-2.4.10/dist/js/demo.js',
    'resources/js/app_ajax.js',
    'resources/js/bootstrap-notify.js',

    'resources/js/bootstrap.js',
    //'public/plantilla/AdminLTE-2.4.10/bower_components/chart.js/Chart.js',

], 'public/js/app.js');
/*
mix.scripts([
    //'public/plantilla/shop/js/jquery-3.2.1.min.js',
    'public/plantilla/shop/js/jquery-3.3.1.js',
    'public/plantilla/shop/js/jquery.dataTables.min.js',
    'public/plantilla/shop/js/dataTables.bootstrap4.min.js',

    'public/plantilla/shop/styles/bootstrap4/popper.js',
    'public/plantilla/shop/styles/bootstrap4/bootstrap.min.js',
    'public/plantilla/shop/plugins/Isotope/isotope.pkgd.min.js',
    'public/plantilla/shop/plugins/OwlCarousel2-2.2.1/owl.carousel.js',
    'public/plantilla/shop/plugins/easing/easing.js',
    'public/plantilla/shop/js/custom.js',
    'resources/js/app_ajax.js',
    'resources/js/page_ajax.js',
    //'resources/js/bbbb.js',
], 'public/js/appPage.js');*/

mix.styles([
    'public/plantilla/shop/styles/bootstrap4/bootstrap.min.css',
    'public/plantilla/shop/plugins/font-awesome-4.7.0/css/font-awesome.min.css',
    'public/plantilla/shop/plugins/OwlCarousel2-2.2.1/owl.carousel.css',
    'public/plantilla/shop/plugins/OwlCarousel2-2.2.1/owl.theme.default.css',
    'public/plantilla/shop/plugins/OwlCarousel2-2.2.1/animate.css',
    'public/plantilla/shop/styles/main_styles.css',
    'public/plantilla/shop/styles/responsive.css',

    'public/plantilla/shop/styles/dataTables.bootstrap4.min.css',
], 'public/css/appPage.css');
mix.styles([
    'public/plantilla/AdminLTE-2.4.10/bower_components/switch/switch.css',
    //'public/plantilla/AdminLTE-2.4.10/bower_components/bootstrap/dist/css/bootstrap.css',
    //'public/plantilla/AdminLTE-2.4.10/bower_components/font-awesome/css/font-awesome.css',
    'public/plantilla/AdminLTE-2.4.10/bower_components/Ionicons/css/ionicons.css',
    'public/plantilla/AdminLTE-2.4.10/dist/css/AdminLTE.css',
    'public/plantilla/AdminLTE-2.4.10/dist/css/skins/_all-skins.css',
    'public/plantilla/AdminLTE-2.4.10/bower_components/select2/dist/css/select2.css',
    'public/plantilla/AdminLTE-2.4.10/plugins/pace/pace.min.css',
    'public/plantilla/AdminLTE-2.4.10/bower_components/morris.js/morris.css',
    'public/plantilla/AdminLTE-2.4.10/bower_components/jvectormap/jquery-jvectormap.css',
    'public/plantilla/AdminLTE-2.4.10/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.css',
    'public/plantilla/AdminLTE-2.4.10/bower_components/bootstrap-daterangepicker/daterangepicker.css',
    'public/plantilla/AdminLTE-2.4.10/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.css',

    'public/plantilla/AdminLTE-2.4.10/bower_components/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css',

    'public/plantilla/AdminLTE-2.4.10/bower_components/simple_switch/all.css',
    'public/plantilla/AdminLTE-2.4.10/bower_components/datatables.net/css/buttons.dataTables.min.css',
    //'public/plantilla/AdminLTE-2.4.10/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css',
    //'resources/css/toastr.css',    
    'resources/css/confirm.css',
    'resources/css/marca_agua.css',
], 'public/css/app.css');