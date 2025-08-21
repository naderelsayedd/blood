@extends('layouts.index')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">الاعضاء</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">الاعضاء</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">

                <div class="card-header">
                      <a href="{{route($route_pref.'.create')}}" class="btn btn-primary"><i class="fas fa-plus"></i> اضافة </a>

                </div>

                <div class="card-body">
                <table id="example1" class="table datatable table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>الاسم</th>

                        <th>الدولة </th>
                        <th>المنطقة </th>
                        <th>الهاتف</th>
                        <th>حالة العضو</th>
                        <th>التحكم</th>

                    </tr>
                    </thead>
                    <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td @if($row['ban']!='no') class="ban_user" @endif >{{$row['userName']??''}}</td>
                            <td @if($row['ban']!='no') class="ban_user" @endif>{{$row['country']['name']??''}}</td>
                            <td @if($row['ban']!='no') class="ban_user" @endif>{{$row['city']['name']??''}}</td>


                            <td @if($row['ban']!='no') class="ban_user" @endif>{{$row['phoneNumber']??''}}</td>
                            <td>
                                <div class="switch">
                                    <input   {{$row['ban']=='no'?'checked':''}}

                                    value="yes" id="maintenance_{{$row['id']}}" type="checkbox" class="switch-input" />
                                    <label onclick="update_user_status($(this),'{{$row['id']}}')" for="maintenance_{{$row['id']}}" class="switch-label"></label>
                                </div>
                            </td>
                            <td>
                                @include('include.buttons')

                            </td>
                        </tr>

                        @endforeach
                    </tbody>

                </table>
                </div>
            </div>
        </section>

    </div>
@endsection
@section('js')
    <script>
        function update_user_status(element,id){
           $.ajax({
               type:'get',
               url:'{{route('update_user_status')}}',
               data:{id:id},
               success:function (data){
                   toastr["success"]("تم تغير حالة العضو ", "تم",function (){

                   });
               }
           })
        }


    </script>

@endsection

