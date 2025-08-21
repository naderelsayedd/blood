@extends('layouts.index')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">العمليات</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('dashboard')}}">الرئيسية</a></li>
                            <li class="breadcrumb-item active">العمليات</li>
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
                    @if(auth("admin")->user()['department_id']>0)
                    <a href="{{route($route_pref.'.create')}}" class="btn btn-primary"><i class="fas fa-plus"></i> اضافة </a>
               @endif
                </div>

                <div class="card-body">
                <table id="example1" class="table datatable table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        @if(auth("admin")->user()['department_id']==0)
                            <th>القسم</th>

                            @endif
                        <th>فصيلة الدم</th>
                        <th> الاسم </th>
                        <th>  الهاتف </th>
                        <th>  العددد </th>
                        <th>   نوع العملية </th>
                        <th>التاريخ</th>
                        <th>   الصورة </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($rows as $key=> $row)
                        <tr>
                            <td>
                                {{++$key}}
                            </td>
                            @if(auth("admin")->user()['department_id']==0)
                                <th>{{$row['name']??""}}</th>

                            @endif
                            <th>{{$row['bloods']['name']??""}}</th>
                            <th>{{$row['name']??""}}</th>
                            <th>{{$row['phone']??""}}</th>
                            <th>{{$row['count']??""}}</th>
                            <th>{{$row['type']??""}}</th>
                            <th>{{date('Y-m-d',strtotime($row['created_at']))}}</th>
                            <th>
                                @if($row['image']>0)
                                    <img width="100px" src="{{getfile($row['image'])}}">
                                    @endif

                            </th>
 </tr>

                        @endforeach
                    </tbody>

                </table>
                </div>
            </div>
        </section>

    </div>
@endsection

