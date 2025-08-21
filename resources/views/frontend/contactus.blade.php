<!DOCTYPE html>
<html class="no-js" lang="en">


<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <!-- Meta Tags -->
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />


    <meta name="description" content=""><meta name="keywords" content=""><title>الاتصال بنا  - بنك الدم </title>
    <!-- Favicon -->
    <link href="{{getfile($settings['icon'])}}" rel="shortcut icon" type="image/png">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/jquery-ui.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/lightbox.min.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/normalize.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/slicknav.min.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/style.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/responsive.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/chosen.css">
    <link rel="stylesheet" href="{{my_asset('frontend/')}}/css/datatable.min.css">
    <link type="text/css" rel="stylesheet" href="{{my_asset('frontend/')}}/style.html"/>
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Oswald">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open%20Sans">
{{--    <link rel="stylesheet" href="../cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">--}}
{{--    <script src="../code.jquery.com/jquery-1.10.2.js"></script>--}}
    <script src="{{my_asset('frontend/')}}/jquery.min.html"></script>
    <script src="{{my_asset('frontend/')}}/js/datepicker-ar-DZ.js"></script>


    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=LB9435910S"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'LB9435910S');
    </script>

    <script type="text/javascript">
        $(document).ready(function(){
            $('#country').on('change',function(){
                var countryID = $(this).val();
                if(countryID){
                    $.ajax({
                        type:'GET',
                        url:'get_comm.php',
                        data:'country='+countryID,
                        success:function(html){
                            $('#comm').html(html);
                        }
                    });
                }else{
                    $('#comm').html('<option value="">اختر المحافظة أولا</option>');
                }
            });
        });
    </script>

    <script type="text/javascript">

        function validatephone(phone)
        {
            phone = phone.replace(/[^0-9]/g,'');
            $("#agent_phone").val(phone);
            if( phone == '' || !phone.match(/^05[0-9]{8}|^06[0-9]{8}|^07[0-9]{8}$/))

            {
                $("#agent_phone").css({'background':'#FFEDEF' , 'border':'solid 1px red'});

                return false;
            }
            else
            {
                $("#agent_phone").css({'background':'#99FF99' , 'border':'solid 1px #99FF99'});

                return true;
            }
        }
    </script>


    <script>
        var isArabic = /^[\u0600-\u06ff]|[\u0750-\u077f]|[\ufb50-\ufbc1]|[\ufbd3-\ufd3f]|[\ufd50-\ufd8f]|[\ufd92-\ufdc7]|[\ufe70-\ufefc]|[\ufdf0-\ufdfd]/u;
        $(document).ready(function () {
            $("#txtArabic1").bind('keyup', function(e) {
                if(!isArabic.test(this.value)){
                    alert('ممنوع ادخال احرف غير العربية');
                    $("#txtArabic1").val(""); // لمسح محتويات الحق

                }
                $('#txtArabic1').keypress(function(event){

                    if(event.which >=1564){return true;}
                    else if (event.which == 32){return true;}
                    else{return false;}
                });

            });
        });
    </script>





    <script type="text/javascript">

        $(document).ready(function () {
            $('#dtBasicExample').DataTable({
                "lengthMenu": [[10, 25, 50],[10, 25, 50]],
                "language": { "lengthMenu": "عرض _MENU_ نتائج في الصفحة",
                    "search": "بحث:",
                    "zeroRecords": "لا توجد نتائج - نعتذر منك",
                    "info": "عرض _PAGE_ من _PAGES_",
                    "infoEmpty": "لا توجد سجلات",
                    "paginate": {
                        "first":      "الاول",
                        "last":       "الاخير",
                        "next":       "التالي",
                        "previous":   "السابق"
                    },
                    "infoFiltered": "(تصفيةمن _MAX_ مجموع المتبرعين)" }

            });
            $('.dataTables_length').addClass('bs-select');

        });
    </script>








</head>

<body>

<div id="fb-root"></div>
<script>(function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = "../connect.facebook.net/ar_AR/sdk.js#xfbml=1&version=v2.10&appId=416153569329351";
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));</script>
<!--Preloader Start-->
<div id="preloader">
    <div id="status" style="background-image: url(img/preloader/preloader.gif)"></div>
</div>
<!--Preloader End-->

<!--Top-Header Start-->
<div class="top-header">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="top-header-left">
                    <p><i class="fa fa-phone"></i> {{$settings['phone']}}</p>
                    <p><i class="fa fa-envelope-o"></i> {{$settings['email']}}</p>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="top-header-right">


                </div>
            </div>
        </div>
    </div>
</div>

<!--Menu Start-->
<div class="menu-area">
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-sm-12 col-xs-12">
                <div class="logo">
                    <a href="index.html"><img src="assets/uploads/logo.png" alt=""></a>
                </div>
            </div>
            <div class="col-md-8 col-sm-9">
                <div class="menu">
                    <ul id="nav" class="main-menu">

                        <li><a href="/">
												<span class="menu-title">
													الرئيسية
												</span>
                            </a></li><li>
                            <a href="{{route('news')}}">
												<span class="menu-title">
													المدونة
												</span>
                            </a>
                        </li><li>
                            <a href="{{route('contact_us')}}">
												<span class="menu-title">
													الاتصال بنا
												</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Banner Start-->
<div class="banner-slider" style="background-image: url(assets/uploads/page-banner-2.jpg)">
    <div class="bg"></div>
    <div class="bannder-table">
        <div class="banner-text">
            <h1>الاتصال بنا</h1>
        </div>
    </div>
</div>
<!--Banner End-->





<div class="contact-area bg-area">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="contact-item">
                    <div class="contact-text">
                        <i class="fa fa-map-marker"></i>
                        <h3>العنوان</h3>
                        <p>كلية الحاسبات والمعلومات جامعة الزقازيق </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="contact-item">
                    <div class="contact-text">
                        <i class="fa fa-envelope-o"></i>

                        <h3>البريد الالكتروني</h3>
                        <p>{{$settings['email']}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="contact-item">
                    <div class="contact-text">
                        <i class="fa fa-phone"></i>
                        <h3>الهاتف</h3>
                        <p>{{$settings['phone']}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="contact-item">
                    <div class="contact-text">
                        <i class="fa fa-fax"></i>
                        <h3>الهاتف الثاني</h3>
                        <p>01032860033</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">





                <div class="contact-form">
                    <form action="{{route('contact_store')}}" method="post">
                        @csrf
                        <div class="form-row">

                            <div class="form-group">
                                <label for="">الاسم بالكامل</label>
                                <input type="text" class="form-control" name="name" placeholder="الاسم بالكامل ">
                            </div>

                            <div class="form-group">
                                <label for="">رقم الهاتف</label>
                                <input type="text" class="form-control" name="phone" placeholder="رقم الهاتف">
                            </div>

                            <div class="form-group">
                                <label for="">البريد الالكتروني</label>
                                <input type="text" class="form-control" name="email" placeholder="البريد الالكتروني">
                            </div>


                            <div class="form-group">
                                <label for="">الرسالة</label>
                                <textarea class="form-control" name="comment"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary" onclick="save_form($(this),event)" name="form_contact">ارسال</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="map-area">
                    <iframe width="100%" height="600" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3454.2053032345607!2d31.226462515114832!3d30.03096738188722!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14584732119e2793%3A0x453fe76754c0176c!2sKasr%20Al%20Ainy%20medical%20school!5e0!3m2!1sen!2seg!4v1651672322876!5m2!1sen!2seg" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>				</div>
            </div>
        </div>
    </div>
</div>





<div class="footer-area">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-3">
                <div class="footer-item footer-service">
                    <h2>أخر الاخبار</h2>
                    <ul class="fmain">
                        <li><a href="{{route('news.show_front',$last_news['id'])}}">{{mb_substr( $last_news['title'],0,100)}} </a></li>
                    </ul>
                </div>
            </div>

            <div class="col-md-3 col-sm-3">
                <div class="footer-item footer-service">
                    <h2>الاتصال بنا</h2>
                    <ul>
                        <li>العنوان:- كلية الحاسبات والمعلوماتجامعة الزقازيق </li>
                        <li>البريد الالكتروني: admin-fci-zu@gmail.com</li>
                        <li>الهاتف: 01021104942</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-3 col-sm-3">
                <div class="footer-item footer-service">
                    <h2>مواقع التواصل الاجتماعي</h2>
                    <div class="footer-social-link">
                        <ul>
                            @if($settings['facebook'])
                                <li><a href="{{$settings['facebook']}}"><i class="fa fa-facebook"></i></a></li>
                            @endif
                            @if($settings['twitter'])
                                <li><a href="{{$settings['twitter']}}"><i class="fa fa-twitter"></i></a></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="copyright">
                <p>جميع الحقوق محفوظة© 2022 برمجة جروب 16 قسم نظم المعلومات </p>
            </div>
        </div>
    </div>
</div>

<!--Footer-Area End-->


<!--Scroll-Top-->
<div class="scroll-top">
    <div class="scroll"></div>
</div>
<!--Scroll-Top-->




<!--Js-->
<script src="{{my_asset('frontend/')}}/js/jquery-2.2.4.min.js"></script>
<script src="{{my_asset('frontend/')}}/js/jquery-ui.js"></script>
<script src="{{my_asset('frontend/')}}/js/bootstrap.min.js"></script>
<script src="{{my_asset('frontend/')}}/js/chosen.jquery.js"></script>
<script src="{{my_asset('frontend/')}}/js/docsupport/init.js"></script>
<script src="{{my_asset('frontend/')}}/js/lightbox.min.js"></script>
<script src="{{my_asset('frontend/')}}/js/jquery.dataTables.min.js"></script>
<script src="{{my_asset('frontend/')}}/js/owl.carousel.min.js"></script>
<script src="{{my_asset('frontend/')}}/js/jquery.slicknav.min.js"></script>
<script src="{{my_asset('frontend/')}}/js/jquery.filterizr.min.js"></script>
<script src="{{my_asset('frontend/')}}/js/jquery.collapse.js"></script>
<script src="{{my_asset('frontend/')}}/js/custom.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" ></script>
<script>

    toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-bottom-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    }

    function save_form(element,event) {

        event.preventDefault();


        var post=$(element).parents('form').attr('method');



        var form=$(element).parents('form')[0];



        var data = new FormData(form);

        // var data=data.escape(text);
        // $(this).serialize();
        var url=$(element).parents('form').attr('action');
        $(element).prop('disabled', true);


        $.ajax({
            type: post,
            url: url,
            data: data,
            dataty: "json",
            contentType: false,
            processData: false,
            success: function (data) {


                toastr["success"]("تم ارسال رسالة بنجاح سيتم التواصل معاك ", "تم",function (){

                });


                $('input').val('');
                setInterval(function(){
                    window.location.reload();
                },3000);








            },
            error: function (error) {
                $(element).prop('disabled', false);
                if (error.status === 422) {

                    const errors = error.responseJSON.errors
                    const first_item = Object.keys(errors)[0]

                    const first_dom = document.getElementById(first_item)
                    const first_message = errors[first_item][0]

                    toastr["error"](" " + first_message, "خطاء")


                    first_dom.scrollIntoView({behavior: "smooth"})
                    const error_message = document.querySelectorAll('.text-danger')
                    error_message.forEach((element) => element.textContent = '')
                    first_dom.insertAdjacentHTML('afterend', '<div class="text-danger">' + first_message + '</div>')
                    const dom_error = document.querySelectorAll('.form-control')
                    dom_error.forEach((element) => element.classList.remove('border', 'border-danger'))
                    first_dom.classList.add('border', 'border-danger')


                } else {
                    toastr["error"](" خطاء التاكد من جميع البيانات", "خطاء")
                }


            }
        });





    }

</script>



</body>


</html>
