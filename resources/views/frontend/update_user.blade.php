<!DOCTYPE html>
<html class="no-js" lang="en">


<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <!-- Meta Tags -->
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <meta name="description" content="{{$settings['description']}}">
    <meta name="keywords" content="
@foreach($settings['keywords'] as $key=> $keywords)
    @if($key>0) , @endif {{$keywords['tag']}}
    @endforeach

        ">
    <title>{{$settings['name']}}</title>
    <!-- Favicon -->
    <link href="{{getfile($settings['settings'])}}" rel="shortcut icon" type="image/png">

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
                    <a href="{{route("home")}}"><img src="{{getfile($settings['logo'])}}" alt=""></a>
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
                        @if(auth()->user())
                            <li>
                                <a href="{{route('logoutuser')}}"><i class="fa fa-sign-out"></i>تسجيل الخروج</a>
                            </li>
                        @else
                            <li>
                                <a href="{{route('login_user')}}"><i class="fa fa-sign-in"></i>تسجيل الدخول</a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>



<!--Slider-Area Start-->


<div class="banner-slider" style="">
    <div class="bg"></div>
    <div class="bannder-table">
        <div class="banner-text">
            <h1>تحديث حسابي </h1>
            <h6></h6>
            <h1>وجزاك الله كل خير </h1>
            <h1>وجعله في ميزان حسناتك</h1>
        </div>
    </div>
</div>

<div class="login-area bg-area">
    <div class="container">
        <div class="row">

            <div class="col-md-offset-2 col-md-8">

                <div class="login-form" accept-charset="utf-8">

                    <form action="{{route("update_account")}}" method="post">
                        @csrf
                        <div class="form-row">

                            <div class="form-group  col-md-6">
                                <label for="">الاسم  *</label>
                                <input  type="text" id="name" class="form-control"
                                       name="name" placeholder="ادخل الاسم  " value="{{auth()->user()['name']}}">
                            </div>






                            <div class="form-group  col-md-6">
                                <label for="">فصيلة الدم*</label>

                                <select  class="chosen-select form-control" id="blood_id" name="blood_id"
                                         data-placeholder="اختر فصيلة الدم" >
                                    <option selected="selected" value="">--اختر فصيلة الدم--</option>

                                    @foreach($bloods as $blood)
                                        <option {{auth()->user()['blood_id']==$blood['id']?'selected':''}}  value="{{$blood['id']}}">{{$blood['name']}}</option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="form-group  col-md-6">
                                <label for="">رقم الهاتف *</label>
                                <input type="tel"   id="phone"  maxlength="10" class="form-control" name="phone"
                                       placeholder="رقم الهاتف" value="{{auth()->user()['phone']}}">

                            </div>

                            <div class="form-group  col-md-6">
                                <label for="">المحافظة  *</label>
                                <select class="chosen-select form-control" name="governorate_id"  id="governorate_id">
                                    <option selected="selected" value="">--المحافظة--</option>
                                    @foreach($governorates as $governorate)
                                        <option {{auth()->user()['governorate_id']==$governorate['id']?'selected':''}} value="{{$governorate['id']}}">{{$governorate['name']}}</option>
                                    @endforeach

                                </select>


                            </div>
                            <div class="form-group  col-md-6">
                                <label for="">المركز *</label>
                                <select class=" form-control" name="city_id" class="form-control" id="city_id">
                                    <option selected="selected" value="">--اختار المحافظة اولا--</option>
                                    @foreach($cities as $city)
                                        <option {{auth()->user()['city_id']==$city['id']?'selected':''}} value="{{$city['id']}}">{{$city['name']}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group  col-md-6">
                                <label for="">كلمة المرور</label>
                                <input type="password" class="form-control" name="password"id="password" >
                                <div  onclick="show_password($(this))"
                                      style="position: absolute;left: 20px; top: 33px; cursor: pointer;"
                                      class="input-group-text hidden_input">
                                    <span class="fa fa-eye-slash "></span>
                                </div>
                            </div>


                            <div class="form-group  col-md-6">
                                <button onclick="save_form($(this),event)" type="submit" class="button" style="vertical-align:middle" name="form1" ><span> حفظ</span></button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>



        </div>
    </div>
</div>



<!--Footer-Area Start-->
<div class="footer-area">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-3">
                <div class="footer-item footer-service">
                    <h2>أخر الاخبار</h2>
                    <ul class="fmain">
                        <li><a href="news727f.html?slug=lun-boold">كلمة بمناسبة افتتاح الموقع بنك الدم </a></li>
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
                            <li><a href="https://www.facebook.com/بنك-الدم-الجزائر-116217529818741"><i class="fa fa-facebook"></i></a></li><li><a href="#"><i class="fa fa-twitter"></i></a></li>							</ul>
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


    $(document).ready(function() {
        "use strict"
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

        $("input[type='tel']").on('input', function(e) {
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });
    })

    $('#governorate_id').change(function (){
        var op="<option value=''>اختار المدينة</option>"
        $.ajax({
            type:"get",
            url:"{{route("get_city_user")}}",
            data:{id:$(this).val()},
            success:function (data){
                for(i=0;i<data.length;i++){

                    op+="<option value='"+data[i]['id']+"'>"+data[i]['name']+"</option>"

                }
                $('#city_id').html(op)
            }
        })
    })
    function save_form(element,event) {

        event.preventDefault();

        var post=$(element).parents('form').attr('method');



        var form=$(element).parents('form')[0];



        var data = new FormData(form);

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


                toastr["success"]("تم الحفظ بنجاح ", "تم",function (){

                });


                $('input').val('');
                setInterval(function(){
                    window.location.reload();
                },1000);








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
    function show_password(element){

        $(element).siblings('input').toggleClass('hidden_input')
        $(element).find('.fa').toggleClass('fa-eye')
        $(element).find('.fa').toggleClass('fa-eye-slash')
        if($(element).siblings('input').hasClass('hidden_input')){

            $(element).siblings('input') .attr('type','text')
        }else{
            $(element).siblings('input') .attr('type','password')
        }


    }

</script>



</body>


</html>
