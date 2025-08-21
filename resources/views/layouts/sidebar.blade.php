<?php
$url=Url()->current();

?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{route('dashboard')}}" class="brand-link text-center d-block">
        <img src="{{getfile($settings['logo']??0)}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
       <br>
        <span class="brand-text font-weight-light">{{$settings['name']??''}}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{getfile(auth('admin')->user()['image'])}}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{auth('admin')->user()['name']}}</a>
            </div>
        </div>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->
                <li class="nav-item menu-open">
                    <a href="{{route('dashboard')}}" class="nav-link @if($url==asset('/dashboard'))) active @endif">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            لوحة التحكم
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                </li>

@if(auth("admin")->user()['department_id']==0)

                    <li class="nav-item ">
                        <a href="{{route('settings.index')}}" class="nav-link @if(preg_match('/settings/i',$url)) active @endif">
                            <i class="nav-icon  bi bi-gear-fill"></i>
                            <p>اعدادات الموقع</p>
                        </a>
                    </li>
                <li class="nav-item ">
                        <a href="{{route('news.index')}}" class="nav-link @if(preg_match('/news/i',$url)) active @endif">
                            <i class="nav-icon  bi fa fa-map"></i>
                            <p>الاخبار</p>
                        </a>
                    </li>
                <li class="nav-item ">
                        <a href="{{route('governorates.index')}}" class="nav-link @if(preg_match('/governorates/i',$url)) active @endif">
                            <i class="nav-icon  bi fa fa-map"></i>
                            <p>المحافظات</p>
                        </a>
                    </li>
                <li class="nav-item ">
                        <a href="{{route('cities.index')}}" class="nav-link @if(preg_match('/cities/i',$url)) active @endif">
                            <i class="nav-icon  bi fa fa-map"></i>
                            <p>المراكز</p>
                        </a>
                    </li>
                <li class="nav-item ">
                        <a href="{{route('departments.index')}}" class="nav-link @if(preg_match('/departments/i',$url)) active @endif">
                            <i class="nav-icon  bi fa fa-map"></i>
                            <p>الفروع</p>
                        </a>
                    </li>
                <li class="nav-item ">
                        <a href="{{route('bloods.index')}}" class="nav-link @if(preg_match('/bloods/i',$url)) active @endif">
                            <i class="nav-icon  bi fa fa-map"></i>
                            <p>فصائل الدم</p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('contacts.index')}}" class="nav-link @if(preg_match('/contacts/i',$url)) active @endif">
                            <i class="nav-icon  bi fa fa-map"></i>
                            <p>رسائل التواصل</p>
                        </a>
                    </li>
                @endif

                <li class="nav-item ">
                        <a href="{{route('transactions.index')}}" class="nav-link @if(preg_match('/transactions/i',$url)) active @endif">
                            <i class="nav-icon  bi fa fa-map"></i>
                            <p>العمليات</p>
                        </a>
                    </li>





            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
