    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Vendor JS Files -->
    <script src="/assets/vendor/aos/aos.js"></script>
    <script src="/assets/vendor/jquery/jquery.js"></script>
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="/assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="/assets/vendor/php-email-form/validate.js"></script>


    <script src="/static/common.min.js"></script>
    <script src="/static/custom.min.js"></script>
    <script src="/static/settings.js"></script>
    <script src="/static/gleek.js"></script>
    <script src="/static/styleSwitcher.js"></script>
    <script src="/static/highlight.pack.min.js"></script>
    <script>hljs.initHighlightingOnLoad();</script>

    <script>
        (function($) {
        "use strict"

            new quixSettings({
                version: "light", //2 options "light" and "dark"
                layout: "vertical", //2 options, "vertical" and "horizontal"
                navheaderBg: "color_2", //have 10 options, "color_1" to "color_10"
                headerBg: "color_2", //have 10 options, "color_1" to "color_10"
                sidebarStyle: "overlay", //defines how sidebar should look like, options are: "full", "compact", "mini" and "overlay". If layout is "horizontal", sidebarStyle won't take "overlay" argument anymore, this will turn into "full" automatically!
                sidebarBg: "color_2", //have 10 options, "color_1" to "color_10"
                sidebarPosition: "fixed", //have two options, "static" and "fixed"
                headerPosition: "fixed", //have two options, "static" and "fixed"
                containerLayout: "wide",  //"boxed" and  "wide". If layout "vertical" and containerLayout "boxed", sidebarStyle will automatically turn into "overlay".
                direction: "ltr" //"ltr" = Left to Right; "rtl" = Right to Left
            });


        })(jQuery);
    </script>

    <!-- Template Main JS File -->
    <script src="/static/DataTables/datatables.js"></script>
    <link rel="stylesheet" href="/static/DataTables/datatables.css">
    <script src="/assets/js/editor.js"></script>
    <script src="/assets/js/main.js"></script>
    <script type="text/javascript">
      var apiClient=new APIClient({
        credServer:"/assets/po9986bgfvdsteydf4f2dd7j2tg65gas5.json",
        // base:"https://nra-api.local.test/"
        base:APIBASE
      });
    </script>