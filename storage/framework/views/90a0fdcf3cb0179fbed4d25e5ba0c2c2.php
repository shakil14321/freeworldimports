<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="<?php echo e($storefrontMeta->description ?? 'FreeWorldImports - The Liquidity Services Marketplace'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="author" content="<?php echo e($storefrontMeta->author ?? config('app.name')); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="https://www.info/uploads/rU.jpeg">
    <meta property="fb:pages" content="https://www.facebook.com/">

    <?php echo $__env->yieldPushContent('meta'); ?>

    <title>FreeWorldImports - The Liquidity Services Marketplace</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(image_url($storefrontSettings->favicon ?? null, 'thumbnail')); ?>">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer">


    <?php echo $__env->yieldContent('stylesheet'); ?>
    <!-- Facebook Pixel Code -->
    
    <link rel="stylesheet" href="<?php echo e(asset('front_end/assets/css/starability-minified/starability-all.min.css')); ?>" >



    <!-- Template CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('front_end/assets/css/plugins/slick.css')); ?>" >
    <link rel="stylesheet" href="<?php echo e(asset('front_end/assets/css/vendors/bootstrap.min.css')); ?>" >
    <link rel="stylesheet" href="<?php echo e(asset('front_end/assets/css/main.css')); ?>" > 
    <link rel="stylesheet" href="<?php echo e(asset('front_end/assets/css/customized.css')); ?>?v=<?php echo e(filemtime(public_path('front_end/assets/css/customized.css'))); ?>" >



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" >

    <!-- Google tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-NRGW79VQ55"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-NRGW79VQ55');
    </script>

    <?php echo $__env->yieldPushContent('css'); ?>
    <style>
        .whatsapp-button {
            border: none;
            outline: none;
            cursor: pointer;
            position: fixed;
            bottom: 80px;
            right: 30px;
        }
    </style>
<script type="module">
    const bootEmbeddedChat = () => import('https://unpkg.com/embeddedaichatux@latest/EmbeddedChat.js')
        .then(({ initEmbeddedChat }) => {
            initEmbeddedChat(null, 'ab330505-dfb9-4e35-bdf6-b8a1b573ea90', {
                serverUrl: 'https://app.bizdriver.ai/',
            });
        })
        .catch(() => undefined);

    if ('requestIdleCallback' in window) {
        requestIdleCallback(bootEmbeddedChat, { timeout: 4000 });
    } else {
        window.addEventListener('load', bootEmbeddedChat, { once: true });
    }
</script>
</head>

<body style="margin:0 auto;">
    <!--Preloader Start -->
    <!--    <div id="preloader-active">-->
    <!--        <div class="preloader d-flex align-items-center justify-content-center">-->
    <!--            <div class="preloader-inner position-relative">-->
    <!--                <div class="text-center">-->
    <!--                    <img src="<?php echo e(asset('front_end/assets/imgs/theme/logo.png')); ?>" style="text-align: center;" alt="" >-->
    <!--                    <div class="loader">-->
    <!--                        <div class="bar bar1"></div>-->
    <!--                        <div class="bar bar2"></div>-->
    <!--                        <div class="bar bar3"></div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!-- Modal -->
    <!---->

    <!--header sercion start-->
    <?php echo $__env->make('front_end.layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!--header sercion End-->

     <?php echo $__env->make('front_end.layouts.mobile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>   <?php echo $__env->yieldContent('content'); ?>
    <!--<a href="https://wa.me/+16098411514" target="_blank" class="whatsapp-button">-->
    <!--    <img src="<?php echo e(asset('images/WhatsApp.svg.webp')); ?>" alt="whatsapp" width="80px">-->
    <!--</a>-->
     <?php if(Session::has('success')): ?>
        <div class="alert alert-success" style="text-align: center;">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <?php echo e(Session::get('success')); ?>

        </div>
        <?php endif; ?> <?php if(Session::has('error')): ?>
            <div class="alert alert-danger" style="text-align: center;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <?php echo e(Session::get('error')); ?>

            </div>
        <?php endif; ?>  <?php echo $__env->make('front_end.layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> 

         <script>
        //     function add_chatinline() {
        //         var hccid = 23118430;
        //       var nt = document.createElement("script");
        //         nt.async = true;
        //         nt.src = "https://mylivechat.com/chatinline.aspx?hccid=" + hccid;
        //          var ct = document.getElementsByTagName("script")[0];
        //         ct.parentNode.insertBefore(nt, ct);
        //     }
        //  add_chatinline();
        </script>

         

        <!-- Vendor JS-->
        <script src="<?php echo e(asset('front_end/assets/js/vendor/jquery-3.6.0.min.js')); ?>"></script>

        <script src="<?php echo e(asset('front_end/assets/js/vendor/jquery-migrate-3.3.0.min.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/vendor/bootstrap.bundle.min.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/slick.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/vendor/modernizr-3.6.0.min.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/jquery.syotimer.min.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/wow.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/jquery-ui.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/perfect-scrollbar.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/magnific-popup.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/select2.min.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/waypoints.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/counterup.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/jquery.countdown.min.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/images-loaded.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/isotope.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/scrollup.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/jquery.vticker-min.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/jquery.theia.sticky.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins/jquery.elevatezoom.js')); ?>"></script>
        <!-- Template  JS -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.1.1/pdfobject.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script src="<?php echo e(asset('front_end/assets/js/app.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/plugins.js')); ?>"></script>


        <script src="<?php echo e(asset('front_end/assets/js/ajax.js')); ?>"></script>

        <script src="<?php echo e(asset('front_end/assets/js/shop.js')); ?>"></script>
        <script src="<?php echo e(asset('front_end/assets/js/main.js')); ?>"></script>


        <script>
            !(function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = "2.0";
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s);
            })(window, document, "script", "https://connect.facebook.net/en_US/fbevents.js");
            fbq("init", "261367245501279");
            fbq("track", "PageView");
        </script>
        <noscript><img height="1" width="1" alt="Facebook" style="display: none;"
                src="https://www.facebook.com/tr?id=261367245501279&ev=PageView&noscript=1" ></noscript>

        <script src="https://www.google.com/recaptcha/api.js" async defer></script>

        <script>
            <?php if(Session::has('message')): ?>
                var type = "<?php echo e(Session::get('alert_type', 'info')); ?>"
                switch (type) {
                    case 'info':
                        toastr.info("<?php echo e(Session::get('message')); ?>");
                        break;
                    case 'success':
                        toastr.success("<?php echo e(Session::get('message')); ?>");
                        break;
                    case 'warning':
                        toastr.warning("<?php echo e(Session::get('message')); ?>");
                        break;
                    case 'error':
                        toastr.error("<?php echo e(Session::get('message')); ?>");
                        break;
                }
            <?php endif; ?>
        </script>

        <script>
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
            });
        </script>

        <?php echo $__env->yieldPushContent('js'); ?>

        <script>
            (function(d, s, id) {
                var js,
                    fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s);
                js.id = id;
                js.src =
                    "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.2&appId=1392248567542584&autoLogAppEvents=1";
                fjs.parentNode.insertBefore(js, fjs);
            })(document, "script", "facebook-jssdk");
        </script>
        <?php echo $__env->yieldContent('scripts'); ?>

        <script>
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
            });
        </script>
        <script>
            $(document).ready(function() {
                $("#search").keyup(function() {
                    var inputValue = $(this).val();
                    var inputLength = $(this).val().length;
                    if (inputLength > 2) {
                        // console.log(inputValue);
                    }
                });
            });
        </script>

        <script>
            (function(d, s, id) {
                var js,
                    fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s);
                js.id = id;
                js.src =
                    "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.2&appId=1392248567542584&autoLogAppEvents=1";
                fjs.parentNode.insertBefore(js, fjs);
            })(document, "script", "facebook-jssdk");
        </script>

        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-131307101-1"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag("js", new Date());

            gtag("config", "UA-131307101-1");
        </script>

        <script>
            //     function add_chatinline() {
            //         var hccid = 23118430;
            //         var nt = document.createElement("script");
            //         nt.async = true;
            //         nt.src = "https://mylivechat.com/chatinline.aspx?hccid=" + hccid;
            //         var ct = document.getElementsByTagName("script")[0];
            //         ct.parentNode.insertBefore(nt, ct);
            //     }
            //     add_chatinline();
            //
        </script>

        <script>
            var num = 200; //number of pixels before modifying styles

            $(window).bind("scroll", function() {
                if ($(window).scrollTop() > num) {
                    $("#header").addClass("sticky");
                } else {
                    $("#header").removeClass("sticky");
                }
            });

            $(document).ready(function() {
                $("#navbar100").click(function() {
                    if ($("#navbar99").hasClass("collapse")) {
                        $("#navbar99").removeClass("collapse");
                    } else {
                        $("#navbar99").addClass("collapse");
                    }
                });
            });
        </script>

        <script>
            var num = 200; //number of pixels before modifying styles

            $(window).bind("scroll", function() {
                if ($(window).scrollTop() > num) {
                    $("#upper").addClass("upper-sticky");
                } else {
                    $("#upper").removeClass("upper-sticky");
                }
            });

            $(document).ready(function() {
                var sideslider = $("[data-toggle=collapse-side]");
                var sel = sideslider.attr("data-target");
                var sel2 = sideslider.attr("data-target-2");
                sideslider.click(function(event) {
                    $(sel).toggleClass("in");
                    $(sel2).toggleClass("out");
                });
            });

            //  $(document).ready(function(){
            //     $(".dropdown").hover(
            //         function() {
            //             $('.dropdown-menu', this).not('.in .dropdown-menu').stop(true,true).slideDown("400");
            //             $(this).toggleClass('open');
            //         },
            //         function() {
            //             $('.dropdown-menu', this).not('.in .dropdown-menu').stop(true,true).slideUp("400");
            //             $(this).toggleClass('open');
            //         }
            //     );
            //     $('#about_us_dropdown').slideDown();
            //     $('#about_us_dropdown').toggleClass('open');
            // });
            $(document).ready(function() {
                // executes when HTML-Document is loaded and DOM is ready

                // breakpoint and up
                $(window).resize(function() {
                    if ($(window).width() >= 980) {
                        // when you hover a toggle show its dropdown menu
                        $(".navbar .dropdown-toggle").hover(function() {
                            $(this).parent().toggleClass("show");
                            $(this).parent().find(".dropdown-menu").toggleClass("show");
                        });

                        // hide the menu when the mouse leaves the dropdown
                        $(".navbar .dropdown-menu").mouseleave(function() {
                            $(this).removeClass("show");
                        });

                        // do something here
                    }
                });

                // document ready
            });
        </script>

        <script>
            (function(d, s, id) {
                var js,
                    fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s);
                js.id = id;
                js.src =
                    "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.2&appId=1392248567542584&autoLogAppEvents=1";
                fjs.parentNode.insertBefore(js, fjs);
            })(document, "script", "facebook-jssdk");
        </script>

        <?php echo $__env->yieldContent('scripts'); ?>

        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-131307101-1"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag("js", new Date());

            gtag("config", "UA-131307101-1");
        </script>
        <script>
            //     function add_chatinline() {
            //         var hccid = 23118430;
            //         var nt = document.createElement("script");
            //         nt.async = true;
            //         nt.src = "https://mylivechat.com/chatinline.aspx?hccid=" + hccid;
            //         var ct = document.getElementsByTagName("script")[0];
            //         ct.parentNode.insertBefore(nt, ct);
            //     }
            //     add_chatinline();
            //
        </script>

        <script>
            $(document).ready(function() {
                $("#select_price_range").on("click", "", function(e) {
                    var value_type = $(this).val();
                    // console.log(value_type);
                    $.ajax({
                        type: "POST",
                        url: "/product-low-high",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            value_type: value_type,
                        },
                        success: function(data) {
                            //console.log(data);
                            $("#productlist").html(data);
                            $(".shop_toolbar").hide();
                        },
                    });
                });

                //get Category Product

                $(".get_subcat_product").click(function() {
                    var sub_cat_id = $(this).find("input").val();
                    //alert(sub_cat_id);

                    $.ajax({
                        type: "POST",
                        url: "/product-subcat",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            sub_cat_id: sub_cat_id,
                        },
                        success: function(data) {
                            //  console.log(data);
                            // alert(ok);
                            $("#productlist").html(data);
                            $(".shop_toolbar").hide();
                        },
                    });
                });

                $(".get_home_subcat_product").click(function() {
                    // alert('ok');
                    var home_sub_cat_id = $(this).find("input").val();
                    // alert(home_sub_cat_id);

                    $.ajax({
                        type: "POST",
                        url: "/product-home-subcat",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            home_sub_cat_id: home_sub_cat_id,
                        },
                        success: function(data) {
                            //  console.log(data);
                            // alert(ok);
                            $("#hproductlist").html(data);
                        },
                    });
                });
                $(".get_brand_product").click(function() {
                    // alert('ok');
                    var sub_brand_id = $(this).find("input").val();
                    // var sub_brand_id = $(this).find('input:checkbox[name=ant-checkbox-inner]:checked').val();
                    // alert(sub_brand_id);

                    $.ajax({
                        type: "POST",
                        url: "/product-brand",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            sub_brand_id: sub_brand_id,
                        },
                        success: function(data) {
                            // console.log(data);
                            // alert(ok);
                            $("#productlist").html(data);

                            // $('.shop_toolbar').display('none');
                            $(".shop_toolbar").hide();
                        },
                    });
                });

                // $('.add_towishlist').submit(function(event){

                //     event.preventDefault();
                //     // alert('ok');
                //    var post_url = $(this).attr("action");
                //    var request_method = $(this).attr("method");
                //    var form_data = $(this).serialize();

                //         // console.log(form_data);

                //       $.ajax({
                //           url : post_url,
                //           type: request_method,
                //           data : form_data
                //       }).done(function(response){ //
                //         if(response == 'not_login'){
                //             window.location = '/user-login';
                //         }else {
                //             $("#server-results").html(response);
                //           // console.log(data)
                //         }

                //       });

                // });
                $(document).on("click", ".add_towishlist", function() {
                    //   alert('ok');
                    var product_id = $(this).find("input").val();

                    $.ajax({
                        type: "POST",
                        url: "/addWishList",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            product_id: product_id,
                        },
                        success: function(response) {
                            if (response[0] == "not_login") {
                                window.location = "/user-login";
                                toastr.warning(response[1].message);
                            } else {
                                // console.log(response[1]);
                                $(".wishlist_count").html(response[0]);
                                // console.log(response[1].message);
                                if (response[2] == 0) {
                                    toastr.warning(response[1].message);
                                } else {
                                    toastr.success(response[1].message);
                                }
                                // console.log(data)
                            }

                            // $('.shop_toolbar').hide();
                        },
                    });
                });

                $(document).on("click", ".add_to_cart", function() {
                    let pro_id = $(this).find(".p_id").val();
                    let product_name = $(this).find(".p_name").val();
                    let bundle_price = $(this).find(".bundle_price").val();
                    let quantity = $(this).find(".quantites").val();
                    $.ajax({
                        type: "POST",
                        url: "/add-cart",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            pro_id: pro_id,
                            product_name: product_name,
                            bundle_price: bundle_price,
                            quantity: quantity,
                        },
                        success: function(response) {
                            if (response[0] == "not_login") {
                                window.location = "/user-login";
                                toastr.warning(response[1].message);
                            } else {
                                $(".cart_count").html(response[0]);
                                if (response[2] == true) toastr.success(response[1].message);
                                else toastr.info(response[1].message);
                                // console.log(response);
                            }
                        },
                    });
                });

                $(document).on("click", ".delete_cart", function() {
                    let id = $(this).find("#cart_id").val();
                    var element = this;
                    $.ajax({
                        type: "POST",
                        url: "/cart/delete",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            id: id,
                        },
                        success: function(response) {
                            if (response[0] == "not_login") {
                                window.location = "/user-login";
                                toastr.warning(response[1].message);
                            } else {
                                $(element).closest("tr").fadeOut();
                                $(".cart_count").html(response[0]);
                                toastr.error(response[1].message);
                            }
                        },
                    });
                });

                $(document).on("click", ".add_towishlist_flash", function() {
                    //   alert('ok');
                    var flash_id = $(this).find("input").val();

                    $.ajax({
                        type: "POST",
                        url: "/addWishList-flash",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            flash_id: flash_id,
                        },
                        success: function(response) {
                            if (response[0] == "not_login") {
                                window.location = "/user-login";
                                toastr.warning(response[1].message);
                            } else {
                                $(".wishlist_count").html(response);
                                // console.log(data)
                            }

                            // $('.shop_toolbar').hide();
                        },
                    });
                });

                $(document).on("click", ".remove_wishlist", function() {
                    var wishlist_id = $(this).find("input").val();
                    var element = this;
                    $.ajax({
                        type: "POST",
                        url: "/wishlist_delete",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            wishlist_id: wishlist_id,
                        },
                        success: function(response) {
                            if (response[0] == "not_login") {
                                window.location = "/user-login";
                                toastr.warning(response[1].message);
                            } else {
                                $(element).closest("tr").fadeOut();
                                $(".wishlist_count").html(response[0]);
                                toastr.error(response[1].message);
                            }
                        },
                    });
                });

                //         $('.wishlist_delete_cls').submit(function(event){

                //     event.preventDefault();
                //     // alert('ok');
                //    var post_url = $(this).attr("action");
                //    var request_method = $(this).attr("method");
                //    var form_data = $(this).serialize();

                //         // console.log(form_data);

                //       $.ajax({
                //           url : post_url,
                //           type: request_method,
                //           data : form_data
                //       }).done(function(response){
                //           $("#wishlist-results").html(response);
                //           console.log(data)
                //       });

                //   });

                $("#country").change(function() {
                    // alert('ok');
                    var classId = $(this).val();
                    $.ajax({
                        type: "POST",
                        url: "/statesName",
                        data: {
                            id: classId,
                            _token: "<?php echo e(csrf_token()); ?>",
                        },
                        datatype: "html",
                        success: function(response) {
                            //console.log(response);
                            $("#states").html(response);
                        },
                    });
                });

                $(".get_cat_product").click(function() {
                    var get_cat_product = $(this).find("input").val();

                    // alert(get_cat_product);

                    $.ajax({
                        type: "POST",
                        url: "/home-product-subcat",
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            get_cat_product: get_cat_product,
                        },
                        success: function(data) {
                            //  console.log(data);
                            // alert(ok);
                            $("#productcatlist").html(data);

                            // $('.shop_toolbar').hide();
                        },
                    });
                });
                // Subscriber

                $("#sub_button").click(function() {
                    let sub_email = $("#sub_email").val();
                    // console.log(sub_email);
                    if (sub_email == '') {
                        toastr.error('Please Enter Email');
                    } else {
                        $.ajax({
                            type: "POST",
                            url: "/subscriber",
                            data: {
                                sub_email: sub_email,
                            },
                            success: function(data) {
                                // console.log(data);
    
                                if (data[1] == 0) {
                                    toastr.warning(data[0].message);
                                } else {
                                    toastr.info(data[2].message);
                                    $("#hide_email").val(data[0]);
                                    $("#exampleModal").modal("toggle");
                                    $("#exampleModal").modal("show");
                                }
                            },
                        });
                    }
                });
                $("#submit_otp").click(function() {
                    let otp_code = $("#otp_code").val();
                    let hide_email = $("#hide_email").val();

                    // console.log(otp_code);
                    // console.log(hide_email);

                    $.ajax({
                        type: "POST",
                        url: "/subscribeConfirm",
                        data: {
                            otp_code: otp_code,
                            hide_email: hide_email,
                        },
                        success: function(data) {
                            // console.log(data);
                            if (data[1] == 1) {
                                $("#exampleModal").modal("toggle");
                                toastr.success(data[0].message);
                                $("#otp_code").val("");
                                $('#sub_email').val("");
                            } else if (data[1] == 2) {
                                toastr.warning(data[0].message);
                            } else if (data[1] == 3) {
                                $("#exampleModal").modal("toggle");
                                toastr.warning(data[0].message);
                                $("#otp_code").val("");
                            }
                        },
                    });
                });

                // Contact Email Submit
                $("#button1").click(function() {
                    // let sub_email = $("#sub_email").val();
                    let contact_fullname = $("#contact_fullname").val();
                    let contact_email = $("#contact_email").val();
                    let contact_phone = $("#contact_phone").val();
                    let contact_message = $("#contact_message").val();


                    $.ajax({
                        type: "POST",
                        url: "/contact_us",
                        data: {
                            contact_fullname: contact_fullname,
                            contact_email: contact_email,
                            contact_phone: contact_phone,
                            contact_message: contact_message,
                        },
                        success: function(data) {
                            // console.log(data);

                            if (data[1] == 0) {
                                location.reload();
                                toastr.success(data[0].message);

                            } else {

                                toastr.info(data[1].message);
                                $("#hide_email").val(data[2]);
                                $("#hide_name").val(data[3]);
                                $("#hide_phone").val(data[4]);
                                $("#hide_message").val(data[5]);
                                $("#exampleModal2").modal("toggle");
                                $("#exampleModal2").modal("show");
                            }
                        },
                    });
                });
                // Contact Email otp Submit
                $("#submit_email_otp").click(function() {
                    let otp_code = $("#otp_code").val();
                    let hide_email = $("#hide_email").val();
                    let hide_name = $("#hide_name").val();
                    let hide_phone = $("#hide_phone").val();
                    let hide_message = $("#hide_message").val();

                    // console.log(otp_code);
                    // console.log(hide_email);

                    $.ajax({
                        type: "POST",
                        url: "/contactConfirm",
                        data: {
                            otp_code: otp_code,
                            hide_email: hide_email,
                            hide_name: hide_name,
                            hide_phone: hide_phone,
                            hide_message: hide_message,

                        },
                        success: function(data) {
                            // console.log(data);
                            if (data[1] == 1) {
                                $("#exampleModal2").modal("toggle");
                                toastr.success(data[0].message);
                                $("#otp_code").val("");
                            } else if (data[1] == 2) {
                                toastr.warning(data[0].message);
                            } else if (data[1] == 3) {
                                $("#exampleModal2").modal("toggle");
                                toastr.warning(data[0].message);
                                $("#otp_code").val("");
                            }
                        },
                    });
                });

            });
        </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Desktop category toggle
    var category_toggle_button = document.querySelector('.categori-button-active');
    if (category_toggle_button) {
        category_toggle_button.onclick = function(e) {
            e.preventDefault();
            if (this.classList.contains('open')) {
                this.classList.remove('open');
            } else {
                this.classList.add('open');
            }
        };
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.main-categori-wrap')) {
                category_toggle_button.classList.remove('open');
            }
        });
    }
    
    // Mobile category toggle (in sidebar)
    var mobile_category_toggle = document.querySelector('.categori-button-active-2');
    if (mobile_category_toggle) {
        mobile_category_toggle.onclick = function(e) {
            e.preventDefault();
            var dropdown = this.nextElementSibling;
            if (dropdown) {
                if (dropdown.classList.contains('open')) {
                    dropdown.classList.remove('open');
                    this.classList.remove('open');
                } else {
                    dropdown.classList.add('open');
                    this.classList.add('open');
                }
            }
        };
    }
    
    // Burger menu toggle (THIS IS THE KEY PART)
    var burgerIcon = document.querySelector('.burger-icon');
    var mobileHeaderActive = document.querySelector('.mobile-header-active');
    var bodyOverlay = document.querySelector('.body-overlay-1');
    
    if (burgerIcon && mobileHeaderActive) {
        // Open sidebar when burger clicked
        burgerIcon.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            mobileHeaderActive.classList.add('sidebar-visible');
            if (bodyOverlay) {
                bodyOverlay.classList.add('active');
            }
            document.body.classList.add('mobile-menu-active');
            this.classList.add('burger-close');
        });
        
        // Close button in mobile menu
        var mobileMenuClose = mobileHeaderActive.querySelector('.mobile-menu-close');
        if (mobileMenuClose) {
            mobileMenuClose.addEventListener('click', function(e) {
                e.preventDefault();
                mobileHeaderActive.classList.remove('sidebar-visible');
                if (bodyOverlay) {
                    bodyOverlay.classList.remove('active');
                }
                document.body.classList.remove('mobile-menu-active');
                burgerIcon.classList.remove('burger-close');
            });
        }
        
        // Close when clicking overlay
        if (bodyOverlay) {
            bodyOverlay.addEventListener('click', function() {
                mobileHeaderActive.classList.remove('sidebar-visible');
                this.classList.remove('active');
                document.body.classList.remove('mobile-menu-active');
                burgerIcon.classList.remove('burger-close');
            });
        }
    }
});
</script>
        <script>
            $(document).ready(function() {
                $(document).on("click", "#softDelete", function() {
                    var deleteID = $(this).data("id");
                    $(".modal-body #modal_id").val(deleteID);
                });


                $('.popup_pdf a').click(function(e) {
                    // alert('ok');
                    e.preventDefault();
                    var href_pdf = $(this).attr("href");

                    var blank = $(this).attr("target");
                    var ext = href_pdf.substring(href_pdf.length - 4, href_pdf.length);

                    if (ext == '.pdf' || ext == '.PDF') {
                        //console.log('find');
                        $('#myModal').modal('show');
                        // PDFObject.embed(href_pdf.replace('https://freeworldimports.com',location.origin), "#example1");
                        //PDFObject.embed(href_pdf.replace('https://freeworldimports.com','https://freeworldimports.com'), "#example1");

                        let _PDFIframe =
                            '<iframe id="pdf_iframe-google" frameborder="0" width="100%" height="100%" scrolling="no" style="border:0"';
                        _PDFIframe += 'src="https://docs.google.com/viewerng/viewer?embedded=true&url=:link">';
                        //_PDFIframe += 'src="https://docs.google.com/gview?embedded=true&url=:link">';
                        _PDFIframe += '<p>Your browser does not support PDFs.';
                        _PDFIframe += '<a id="pdf_anchor-custom" href=":link">Download the PDF</a>.</p>';
                        _PDFIframe += '</iframe>';

                        $('#example1').html(_PDFIframe.replace(':link', href_pdf));
                        //$('#pdf_object-custom').attr('data', href_pdf);
                        //$('#pdf_iframe-custom').attr('src', href_pdf);
                        //$('#pdf_iframe-foxsoft').attr('src', FX_PDF_VIEWER +'?file='+ href_pdf);
                        //$('#pdf_anchor-custom').attr('href', FX_PDF_VIEWER +'?file='+ href_pdf);

                    } else if (blank == undefined) {
                        window.open(href_pdf, '_self');
                        // console.log(href_pdf);
                        $.ajax({
                            url: href_pdf,
                            type: 'GET',
                            dataType: 'HTML',
                            cache: false,
                            async: false,
                            contentType: false,
                            processData: false,
                            success: function(success) {
                                // $('.view-body').html(success);
                                // console.log('new data: ', success);
                                $('#myModal2').modal('show');
                                $('#example22').html(success);
                            }
                        });

                    } else {
                        window.open(href_pdf, blank);
                    }
                });
            });
        </script>
        
        <script>
            //Email otp send 
            $('#opt_send').click(function() {
                // console.log('click');
                var email = $('#contact_email').val();
                var name = $('#contact_fullname').val();
                var country_name = $('#country_name').val();
                var phone = $('#phone').val();
                var message = $('#contact_message').val();
                // console.log(email, name,phone, message);
                $.ajax({
                    type: 'post',
                    url: '<?php echo e(route('email_otp_send')); ?>',
                    data: {
                        "_token": "<?php echo e(csrf_token()); ?>",
                        "email": email,
                    },
                    success: function(data) {
                        // console.log(data);
                        if (data == 1) {
                            msg_send();
                        } else if (data[1] == 0) {
                            // console.log(data);
                            $("#hide_email_number").val(data[0]);
                            toastr.info(data[2].message);
                            $("#phone_otp_check_modal").modal("toggle");
                            $("#phone_otp_check_modal").modal("show");
                        }
                    }
                });
            });
            //Email otp check
            $('#phone_otp_check_btn').click(function() {
                var otp_code = $('#otp_code_contact').val();
                var hide_email = $('#hide_email_number').val();
                // console.log(otp_code, hide_email);
                $.ajax({
                    type: 'POST',
                    url: '<?php echo e(route('email_otp_submit')); ?>',
                    data: {
                        "_token": "<?php echo e(csrf_token()); ?>",
                        "otp_code": otp_code,
                        "hide_email": hide_email,
                    },
                    success: function(data) {
                        // console.log(data);
                        if (data[0] == 1) {
                            // toastr.success(data[1].message);
                            msg_send();
                        } else if (data[0] == 0) {
                            toastr.warning(data[1].message);
                        }

                    }
                });
            });

            function msg_send() {
                var email = $('#contact_email').val();
                var name = $('#contact_fullname').val();
                var phone = $('#phone').val();
                var message = $('#contact_message').val();
                // console.log(email, name, phone_code, phone, message);
                $.ajax({
                    type: 'POST',
                    url: '<?php echo e(route('contactMessageSend')); ?>',
                    data: {
                        "_token": "<?php echo e(csrf_token()); ?>",
                        "full_name": name,
                        "phone": phone,
                        "email": email,
                        "message": message,
                    },
                    success: function(data) {
                        if (data[0] == 1) {
                            $("#otp_code").val("");
                            $('#contact_fullname').val("");
                            $('#contact_email').val("");
                            $('#phone').val("");
                            $('#contact_message').val("");
                            $("#phone_otp_check_modal").modal("toggle");
                            toastr.success(data[1].message);
                        } else if (data[0] == 0) {
                            toastr.warning(data[1].message);
                            $("#phone_otp_check_modal").modal("toggle");
                        }
                    }
                });
            }
        </script>

        <script>
            $(document).ready(function() {
                $("html,body").scrollTop(55);
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@8"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.1.1/pdfobject.min.js"></script>

        <script>
            $(document).ready(function() {
                //let FX_PDF_VIEWER = "<?php echo e(secure_url('/pdf-viewer')); ?>";


                $('.popup_pdf a').click(function(e) {
                    // alert('ok');
                    e.preventDefault();
                    var href_pdf = $(this).attr("href");
                    //console.log(href_pdf);
                    // console.log(href_pdf.replace('https://freeworldimports.com',location.origin));
                    var blank = $(this).attr("target");
                    var ext = href_pdf.substring(href_pdf.length - 4, href_pdf.length);

                    if (ext == '.pdf' || ext == '.PDF') {
                        //console.log('find');
                        $('#myModal').modal('show');
                        // PDFObject.embed(href_pdf.replace('https://freeworldimports.com',location.origin), "#example1");
                        //PDFObject.embed(href_pdf.replace('https://freeworldimports.com','https://freeworldimports.com'), "#example1");

                        let _PDFIframe =
                            '<iframe id="pdf_iframe-google" frameborder="0" width="100%" height="100%" scrolling="no" style="border:0"';
                        _PDFIframe += 'src="https://docs.google.com/viewerng/viewer?embedded=true&url=:link">';
                        //_PDFIframe += 'src="https://docs.google.com/gview?embedded=true&url=:link">';
                        _PDFIframe += '<p>Your browser does not support PDFs.';
                        _PDFIframe += '<a id="pdf_anchor-custom" href=":link">Download the PDF</a>.</p>';
                        _PDFIframe += '</iframe>';

                        $('#example1').html(_PDFIframe.replace(':link', href_pdf));
                        //$('#pdf_object-custom').attr('data', href_pdf);
                        //$('#pdf_iframe-custom').attr('src', href_pdf);
                        //$('#pdf_iframe-foxsoft').attr('src', FX_PDF_VIEWER +'?file='+ href_pdf);
                        //$('#pdf_anchor-custom').attr('href', FX_PDF_VIEWER +'?file='+ href_pdf);

                    } else if (blank == undefined) {
                        window.open(href_pdf, '_self');
                        // console.log(href_pdf);
                        $.ajax({
                            url: href_pdf,
                            type: 'GET',
                            dataType: 'HTML',
                            cache: false,
                            async: false,
                            contentType: false,
                            processData: false,
                            success: function(success) {
                                // $('.view-body').html(success);
                                // console.log('new data: ', success);
                                $('#myModal2').modal('show');
                                $('#example22').html(success);
                            }
                        });

                    } else {
                        window.open(href_pdf, blank);
                    }
                });

                jQuery('.categories>li>a').on('click', function() {
                    jQuery(this).parent().toggleClass('open');
                    jQuery(this).parent().find('ul').slideToggle();
                    //console.log('ok');
                });
            });
            <?php echo $__env->yieldPushContent('mjs'); ?>
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>

</body>

</html>
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/layouts/master.blade.php ENDPATH**/ ?>