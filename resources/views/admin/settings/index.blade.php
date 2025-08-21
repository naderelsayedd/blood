@extends('layouts.index')
@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">اعدادات الموقع</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">اعدادت الموقع</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <form action=" @if (isset($row)) {{route($route_pref.'.update',$row['id'])}} @else{{route($route_pref.'.store')}} @endif" method="post" enctype="multipart/form-data">
                    @csrf
                    @if(isset($row))
                        <input type="hidden" name="_method" value="PUT">
                    @endif
                    <div class="row">



                        <div class="col-md-6">
                            <div class="form-group">
                                <label> اسم الموقع</label>
                                <input required type="text" name="name"  value="{{$row['name']??""}}" id="name" class="form-control" placeholder="ادخل اسم الموقع  ">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label> الهاتف</label>
                                <input type="tel" name="phone" value="{{$settings['phone']??''}}" id="phone" class="form-control" placeholder="ادخل الهاتف ">
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="form-group">
                                <label>  البريد الالكتروني</label>
                                <input type="email"  name="email" value="{{$settings['email']??''}}" id="email"
                                       class="form-control" placeholder="ادخل البريد الالكتروني">
                            </div>
                        </div>


                        <div class="col-12">
                            <div class="form-group">
                                <label> وصف الموقع  </label>
                                <textarea  name="description" class="form-control" placeholder="ادخل وصف الموقع  "
                                           id="description">{{$row['description']??""}}</textarea>

                            </div>
                        </div>






                        <div class="col-12">
                            <div class="form-group">
                                <label for="inputName" class=" col-form-label"> كلمات </label>

                                <input name='tages' value=' {{$array?? ''}}' id="keywords" class="form-control basic_tag" >
                            </div>
                        </div>




  </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> الفيس بوك</label>
                                <input required type="text" name="facebook"
                                       value="{{$row['facebook']??""}}" id="facebook" class="form-control"
                                       placeholder="ادخل رابط صفحة الفيس  ">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label> تويتر</label>
                                <input required type="text" name="twitter"
                                       value="{{$row['twitter']??""}}" id="twitter" class="form-control"
                                       placeholder="ادخل رابط صفحة تويتر  ">
                            </div>
                        </div>
                    </div>

                    <div class="row overflow-hidden">
                        <div class="col-md-3">
                            <div class="form-group ">

                                <label for="projectinput1">  {{ucfirst('لوجو')}}  </label>
                                <div class="pernt_image">
                                    <img class="show_image" width="100px" height="100px" src="{{isset($row['logo'])?getfile($row['logo']): getfile(0)}}">
                                </div>
                                <span id="logo" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                <input  class="input_upload " type="file"


                                        class="form-control"

                                        name="logo">
                                @error('logo')
                                <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group ">

                                <label for="projectinput1">  {{ucfirst('صورة بديلة')}}  </label>
                                <div class="pernt_image">
                                    <img class="show_image" width="100px" height="100px" src="{{isset($row['default_image'])?getfile($row['default_image']): getfile(0)}}">
                                </div>
                                <span id="default_image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                <input  class="input_upload " type="file"


                                        class="form-control"

                                        name="default_image">
                                @error('default_image')
                                <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group ">

                                <label for="projectinput1">  {{ucfirst('ايقون')}}  </label>
                                <div class="pernt_image">
                                    <img class="show_image" width="100px" height="100px" src="{{isset($row['icon'])?getfile($row['icon']): getfile(0)}}">
                                </div>
                                <span id="icon" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
                                <input  class="input_upload" type="file"


                                        class="form-control"

                                        name="icon">
                                @error('icon')
                                <span class="text-danger">{{$message}}</span>
                                @enderror
                            </div>
                        </div>


                    </div>


                    <div>
                        <button  onclick="save_form($(this),event)"   type="submit" class="btn btn-primary">
                            <i class="la la-check-square-o"></i> حفظ
                        </button>
                    </div>

                </form>

            </div>
        </section>

    </div>
@endsection
@section('js')
    @include('admin.ckeditor')
    <script>
        $('[data-mask]').inputmask()

    </script>

    @endsection
