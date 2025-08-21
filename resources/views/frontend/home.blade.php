<!DOCTYPE html>
<html class="no-js" lang="en">


<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <!-- Meta Tags -->
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />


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
<div class="slider-area">
    <div class="slider-item" >
        <div class="bg-3" style="opacity:0.6;"></div>
        <div class="container">
            <div class="row">
                <div class="slider-text">
                    <h1>قال الله تعالى </h1>
                    <h5></h5>
                    <h1>(وَمَنْ أَحْيَاهَا فَكَأَنَّمَا أَحْيَا النَّاسَ جَمِيعًا)</h1>
@if(auth()->user())

                        <a class="button" href="{{route('update_user')}}" style="vertical-align:middle"  ><span>تحديث حسابي </span></a>

                    @else

                        <a class="button" href="{{route('userdonation')}}" style="vertical-align:middle"  ><span>تسجيل متبرع جديد </span></a>
@endif
                </div>
                <div class="searchbox">

                    <form action="https://fci-zu.com/search.php" method="post">
@csrf
                        <input type="hidden" name="lat" id="lat">
                        <input type="hidden" name="lang" id="lang">
                        <div class="select-boxes">
                            <div class="col-md-3 col-sm-6">
                                <select data-placeholder="اختر فصيلة الدم"
                                        class="chosen-select form-control" id="blood_id" name="blood_id">
                                    <option selected="selected" value="">--اختر فصيلة الدم--</option>
                                    @foreach($bloods as $blood)
                                    <option value="{{$blood['id']}}">{{$blood['name']}}</option>
                                        @endforeach

                                </select>
                            </div>

                            <div class="col-md-3 col-sm-6">


                                <select class="chosen-select form-control" name="governorate_id"  id="governorate_id">
                                    <option selected="selected" value="">--المحافظة--</option>
                                   @foreach($governorates as $governorate)
                                    <option value="{{$governorate['id']}}">{{$governorate['name']}}</option>
                                       @endforeach

                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <select class=" form-control" name="city_id" class="form-control" id="city_id">
                                    <option selected="selected" value="">--اختار المحافظة اولا--</option>
                                </select>

                            </div>

                            <div class="col-md-3 col-sm-6">
                                <input onclick="search($(this),event)" type="submit" value="  البحث " name="form_search">
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
<!--Slider-Area End-->
<div class="row table-responsive text-center">
    <h2>المراكز</h2>
    <table class="table table-bordered table-striped " style="direction: rtl" id="dtBasicExample">
        <thead>
        <tr>
            <th class="text-center">الفرع</th>
            <th class="text-center"> المركز</th>

            <th class="text-center">   الخريطة</th>
        </tr>

        </thead>
        <tbody  class="department_table">
        <tr>

            <td></td>
            <td></td>
            <td></td>

        </tr>


        </tbody>

    </table>
    <h2>الاشخاص</h2>
    <table class="table table-bordered table-striped " style="direction: rtl" id="dtBasicExample">
        <thead>
        <tr>
            <th class="text-center">الاسم</th>
            <th class="text-center"> المركز</th>

            <th class="text-center">   التليفون</th>
        </tr>

        </thead>
        <tbody class="user_table">
        <tr>

            <td></td>
            <td></td>
            <td></td>

        </tr>


        </tbody>

    </table>

</div>



<!--Footer-Area Start-->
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
<script type="text/javascript" src="https://maps.google.com/maps/api/js?key=AIzaSyA9UBKQHciVMSJZEoM640mtwKkTXavjrD4&libraries=places"></script>


<script>
    function confirmDelete()
    {
        return confirm("Do you sure want to delete this data?");
    }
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
    function search(element,event){
        event.preventDefault()
        var blood_id=$('#blood_id').val()
        var governorate_id=$('#governorate_id').val()
        var city_id=$('#city_id').val()
        var lat=$('#lat').val()
        var lng=$('#lang').val()
        if(blood_id==""){
            alert("يجب اختيار افصيلة الدم ")
        }
        else{
           $.ajax({
               type:"get",
               url:"{{route('search')}}",
               data:{
                   blood_id:blood_id ,governorate_id:governorate_id ,city_id:city_id,
                   lat:lat,lng:lng
               }
               ,success:function (data){
                   console.log(data)
                   var tr ="";
                   $('.department_table').html("")
                   for(i=0;i<data['departments'].length;i++){

                       tr+="  <tr>" +
                           "<td>"+data['departments'][i]['name']+"</td>" +
                           "<td>"+data['departments'][i]['cities']['name']+"</td> " +
                           "<td>" +
                           " <a target='_blank' href='https://www.google.com/maps/search/?api=1&query" +
                           "="+data['departments'][i]['lat']+","+data['departments'][i]['lng']+"+'> " +
                           "<i class='fa fa-map'></i> " +
                           "</a>" +
                           "</td>" +
                           "</tr>"


                   }
                   $('.department_table').html(tr)
                   $('.user_table').html("")
                   var users=""
                   for(i=0;i<data['users'].length;i++){

                       users+="  <tr>" +
                           "<td>"+data['users'][i]['name']+"</td>" +
                           "<td>"+data['users'][i]['cities']['name']+"</td> " +
                           "<td>"+data['users'][i]['phone']+"</td> " +
                           "</tr>"


                   }
                   $('.user_table').html(users)
               }
           })
        }



    }

</script>

<script>
    function current() {

        if (navigator.geolocation) {

            navigator.geolocation.getCurrentPosition(function (position) {

                var lat =position.coords.latitude;
                var lng = position.coords.longitude

$('#lat').val(lat)
                $('#lang').val(lng)


            }, function () {
                handleLocationError(true, infoWindow, map.getCenter());
            });
        } else {
            // Browser doesn't support Geolocation
            handleLocationError(false, infoWindow, map.getCenter());
        }
    }
    current()
</script>

</body>


</html>
