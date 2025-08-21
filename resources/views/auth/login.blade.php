<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول |{{$settings['name']??''}}</title>
    <link rel="icon"href="{{getfile($settings['icon']??0)}}">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{my_asset('admin')}}/plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="{{my_asset('admin')}}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link href='https://fonts.googleapis.com/css?family=Cairo' rel='stylesheet'>
    <link rel="stylesheet" href="{{my_asset('admin')}}/dist/css/adminlte.css">
</head>
<body class="hold-transition login-page" >
<div class="login-box" style="width: 90%">

    <!-- /.login-logo -->
    <div class="row justify-content-center">
        <div id="login" class="col-md-6 login @if(Session::get('user'))  d-none @endif  ">
            <div class="card">
                <div class="card-body login-card-body">
                    <div class="login-logo">
                        <a href="/">
                            <img class="rounded-circle" src="{{getfile($settings['logo']??0)}}" height="100px" width="100px">
                            <br>
                            <b>{{$settings['name']??''}}</b></a>
                    </div>
                    <p class="login-box-msg">تسجيل الدخول</p>
                    @if(Session::get('error'))
                    <p class="btn btn-danger d-block">
                        {{Session::get('error')}}
                    </p>
@endif
                    <form action="{{route('login_user')}}" method="post">
                        @csrf
                        <div class="input-group mb-3">
                            <input  name="email" class="form-control" placeholder="ادخل اسم المستخدم او الهاتف او البريد الالكتروني ">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <input type="password" class="form-control hidden" name="password" placeholder="كلمة المرورل">
                            <div class="input-group-append" onclick="show_password($(this))">
                                <div class="input-group-text">
                                    <span class="fas fa-lock"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center">

                            <!-- /.col -->
                            <div class="col">
                                <button type="submit" class="btn btn-primary btn-block">تسجيل الدخول</button>
                            </div>
                            <!-- /.col -->
                        </div>
                    </form>
<div class="row justify-content-center text-center">
    <p class="mb-1 col-6">
        <a href="{{route('home')}}">العودة الي الموقع</a>
    </p>

    <p class="mb-1 col-6">
        <span class="pointer_event" onclick="change_section($(this))" data-name="#verify_account">نسيت كلمة المرور</span>
    </p>
    <p class="mb-1 col-6">
        <span class="pointer_event" onclick="change_section($(this))" data-name="#register">أنشاء حساب جديد</span>
    </p>
</div>


                </div>
                <!-- /.login-card-body -->
            </div>
        </div>
        <div id="register" class="col-md-6 d-none ">
            <div class="card">
                <div class="card-body login-card-body">
                    <div class="login-logo" >
                        <a href="/">
                            <img class="rounded-circle" src="{{getfile($settings['logo']??0)}}" height="100px" width="100px">
                            <br>
                            <b>{{$settings['name']??''}}</b></a>
                    </div>
                    <p class="login-box-msg">انشاء حساب جديد</p>

                    <form action="{{route('register_user')}}" method="post">
                        @csrf
                        <div class="input-group mb-3">
                          <select class="form-control" onchange="change_country($(this))" name="country_id">
                              <option value="">حدد الدولة</option>
                              @foreach($countries as $country)
                                  <option data-id="{{$country['send_sms']}}" value="{{$country['id']}}">{{$country['name']}} ({{$country['key']}})</option>

                                  @endforeach

                          </select>
                        </div>
                        <div class="input-group phone_form  form-group mb-3">
                            <input  type="tel" id="phoneNumber" name="phoneNumber" class="form-control" placeholder=" 05xxxxxxxx الهاتف">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-phone-square"></span>
                                </div>
                            </div>
                        </div>
                        <div class="input-group meal_form d-none form-group mb-3">
                            <input type="" id="email" name="email" class="form-control" placeholder="البريد الالكتروني">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 form-group">
                                <input type="checkbox" value="1" name="privacy" id="privacy">
                                <a href="{{route('show_privacy')}}">الموافقة علي سياسة الخصوصية </a>

                            </div>
                            <div class="col-12 form-group">
                                <input type="checkbox" value="1" name="section" id="section">
                                <a href="{{route('show_privacy')}}">{!! $settings['Section'] !!} </a>

                            </div>

                        </div>


                        <div class="row justify-content-center">

                            <!-- /.col -->
                            <div class="col">
                                <button onclick="save_form($(this),event)"  type="submit" class="btn btn-primary btn-block">أنشاء حساب</button>
                            </div>
                            <!-- /.col -->
                        </div>
                    </form>

<div class="row justify-content-center text-center">
    <p class="mb-1 col-6">
        <a href="{{route('home')}}">العودة الي الموقع</a>
    </p>
    <span  class="pointer_event col-6"  onclick="change_section($(this))" data-name="#login">العودة لتسجيل الدخول</span>

</div>



                </div>
                <!-- /.login-card-body -->
            </div>
        </div>
        <div class="col-md-6 d-none " id="verify_account">
            <div class="card">
                <div class="card-body login-card-body">
                    <div class="login-logo" >
                        <a href="/">
                            <img class="rounded-circle" src="{{getfile($settings['logo']??0)}}" height="100px" width="100px">
                            <br>
                            <b>{{$settings['name']??''}}</b></a>
                    </div>
                    <p class="login-box-msg">اعادة تعين كلمة المرور</p>

                    <form action="{{route('verify_account')}}" method="post">
                        @csrf

                        <div class="form-group mb-3">
                            <input id="email"  name="email" class="form-control" placeholder="ادخل الهاتف او البريد الالكتروني او اسم المستخدم">


                        </div>

                        <div class="row justify-content-center">

                            <!-- /.col -->
                            <div class="col">
                                <button onclick="save_form($(this),event)"    type="submit" class="btn btn-primary btn-block">اعادة تعين كلمة المرور</button>
                            </div>
                            <!-- /.col -->
                        </div>
                    </form>


<div class="row justify-content-center text-center">
    <p class="mb-1 col-6">
        <a href="{{route('home')}}">العودة الي الموقع</a>
    </p>
    <span class="pointer_event col-6" onclick="change_section($(this))" data-name="#register">أنشاء حساب جديد</span>

    <span class="pointer_event col-6"  onclick="change_section($(this))" data-name="#login">العودة لتسجيل الدخول</span>


</div>

                </div>
                <!-- /.login-card-body -->
            </div>
        </div>
        <div class="col-md-6 @if(Session::get('user')) @else d-none @endif " id="active_account">
            <div class="card">
                <div class="card-body login-card-body">
                    <div class="login-logo" >
                        <a href="/">
                            <img class="rounded-circle" src="{{getfile($settings['logo']??0)}}" height="100px" width="100px">
                            <br>
                            <b>{{$settings['name']??''}}</b></a>
                    </div>
                    <p class="login-box-msg">ادخل كود التفعيل</p>

                    <form action="{{route('active_account')}}" method="post">
                        @csrf

                        <div class="form-group mb-3">
                            <input id="code" type="code" name="code" class="form-control" placeholder="ادخل كود التفعيل">


                        </div>

                        <div class="row justify-content-center">

                            <!-- /.col -->
                            <div class="col">
                                <button type="submit" class="btn btn-primary btn-block">ارسال</button>
                            </div>
                            <!-- /.col -->
                        </div>
                    </form>



                    <p class="mb-1">
                        <a href="{{route('home')}}">العودة الي الموقع</a>
                    </p>

                </div>
                <!-- /.login-card-body -->
            </div>
        </div>
    </div>

</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="{{my_asset('admin')}}/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="{{my_asset('admin')}}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="{{my_asset('admin')}}/dist/js/adminlte.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" ></script>
<script>
    toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-right",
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
    function show_password(element){
        $(element).siblings('input').toggleClass('hidden')
        $(element).find('.fas').toggleClass('fa-lock')
        $(element).find('.fas').toggleClass('fa-lock-open')
        if($(element).siblings('input').hasClass('hidden')){
            $(element).siblings('input') .attr('type','password')
        }else{
            $(element).siblings('input') .attr('type','text')
        }


    }
    function change_section(element){
      $($(element).data('name')).siblings().addClass('d-none');
        $($(element).data('name')).removeClass('d-none')
    }
    function save_form(element,event) {

        event.preventDefault();

        $('.textarea').each(function () {
            var ed = tinyMCE.get($(this).attr('id'));

            var text = ed.getContent();
            $(this).text(text)

        })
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


                toastr["success"]("تم الحفظ بنجاح ", "تم",function (){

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
    $(function() {
        $("input[type='tel']").on('input', function(e) {
            $(this).val($(this).val().replace(/[^0-9]/g, ''));
        });
    });
  function change_country (element) {

      var snd = $(element).find(':selected').data('id')
     if(snd==1){
         $('.phone_form').removeClass('d-none')
         $('.meal_form').addClass('d-none')
     }else{
         $('.phone_form').addClass('d-none')
         $('.meal_form').removeClass('d-none')
     }

  }
</script>
</body>
</html>
