

<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">المحافظة  </label>
    <div class="col-sm-10">
        <select class="form-control" name="governorate_id" id="governorate_id">
            <option value="">ختار المحافظة</option>
            @foreach($append['governorates'] as $governorate)

                <option {{isset($row['governorate_id'])&&$row['governorate_id']==$governorate['id']?"selected":""}}  value="{{$governorate['id']}}">{{$governorate['name']}}</option>
            @endforeach
        </select>
    </div>

</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">المدينة  </label>
    <div class="col-sm-10">
        <select class="form-control" name="city_id" id="city_id">
            <option value="">ختار المدينة</option>
            @foreach($append['cities'] as $city)

                <option {{isset($row['city_id'])&&$row['city_id']==$city['id']?"selected":""}} value="{{$city['id']}}">{{$city['name']}}</option>
            @endforeach
        </select>
    </div>

</div>
<input type="hidden" name="lat" id="lat" value="{{$row['lat']??""}}">
<input type="hidden" name="lng" id="lng" value="{{$row['lng']??""}}">

<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">اسم المركز  </label>
    <div class="col-sm-10">
        <input type="text" name="name" value="{{$row['name']??''}}"
               id="name" class="form-control" placeholder="اسم المركز  ">
    </div>
</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">اسم المسؤول  </label>
    <div class="col-sm-10">
        <input type="text" name="employ_name" value="{{$row['users']['name']??''}}"
               id="employ_name" class="form-control" placeholder="اسم المسؤول  ">
    </div>
</div>
 <div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">اسم المستخدم للمدير  </label>
    <div class="col-sm-10">
        <input type="text" name="user_name" value="{{$row['users']['user_name']??''}}"
               id="user_name" class="form-control" placeholder="اسم المستخدم  ">
    </div>
</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label"> هاتف المسؤول   </label>
    <div class="col-sm-10">
        <input type="text" name="phone" value="{{$row['users']['phone']??''}}"
               id="phone" class="form-control" placeholder="هاتف المسؤول  ">
    </div>
</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label"> بريد الالكتروني المسؤول   </label>
    <div class="col-sm-10">
        <input type="text" name="email" value="{{$row['users']['email']??''}}"
               id="email" class="form-control" placeholder="البريد الالكتروني  ">
    </div>
</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label"> كلمة المرور   </label>
    <div class="col-sm-10">
        <input type="password" name="password" value=""
               id="password" class="form-control" placeholder="كلمة المرور  ">
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group ">

            <label for="projectinput1">  {{ucfirst('الصورة')}}  </label>
            <div class="pernt_image">
                <img class="show_image" width="100px" height="100px" src="{{isset($row['users']['image'])?getfile($row['users']['image']): getfile(0)}}">
            </div>
            <span id="image" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> تحميل</span>
            <input  class="input_upload " type="file"


                    class="form-control"

                    name="image">
            @error('image')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
    </div>


</div>

<div class="" id="all_map">
    <div class="row">
        <div class="form-group row form-md-line-input col-12">
        <!-- <label for="search" class="col-md-2 control-label">{{ __('Search') }}</label> -->
            <div class="col-md-12">
                <input id="search2" style="margin-bottom: 4px;border: 1px solid #ff4e1c;color: #ff4e1c"  placeholder="{{ __('Search') }}" class="form-control">
                <div class="form-control-focus"> </div>
            </div>
        </div>
    </div>
    <div style="height: 400px" id="map"></div>
</div>




<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button  onclick="save_form($(this),event)"  type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
