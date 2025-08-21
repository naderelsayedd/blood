
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">الاسم</label>
    <div class="col-sm-10">
        <input type="text" name="name" value="{{$row['name']??''}}" class="form-control" id="name" placeholder="الاسم">
    </div>
</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">اسم المستخدم</label>
    <div class="col-sm-10">
        <input type="text" name="name" value="{{$row['userName']??''}}" class="form-control" id="userName" placeholder="اسم المستخدم">
    </div>
</div>

<div class="form-group row">
    <label for="inputEmail" class="col-sm-2 col-form-label">الهاتف </label>
    <div class="col-sm-10">
        <input dir="ltr" type="text"value="{{$row['phoneNumber']??''}}" name="phoneNumber"
               class="form-control ltr" style="direction: ltr" id="phoneNumber" inputmode="text">
    </div>
</div>
<div class="form-group row">
    <label for="inputEmail" class="col-sm-2 col-form-label">الدولة </label>
    <div class="col-sm-10">
   <select class="form-control" name="country_id" id="country_id">
       <option value="" >اختار الدولة</option>
       @foreach($append['countries'] as $country)
           <option value="{{$country['id']}}">{{$country['name']}}</option>


       @endforeach

   </select>
    </div>
</div>
<div class="form-group row">
    <label for="inputEmail" class="col-sm-2 col-form-label">المناطق </label>
    <div class="col-sm-10">
   <select class="form-control" name="city_id" id="city_id">
       <option value="" >اختار المناطق</option>


   </select>
    </div>
</div>



<div class="form-group ">

    <label for="projectinput1">  {{ucfirst('الصورة الشخصية')}}  </label>
    <div class="pernt_image">
        <img class="show_image" width="100px" height="100px" src="{{isset($row['photo_path'])?getfile($row['photo_path']): getfile(0)}}">
    </div>
    <span id="photo_path" onclick="upload_image($(this))" style="width: 100px;padding: 7px ;margin: 10px 0" class="btn btn-success btn-lg"><i class="fas fa-upload"></i> تحميل</span>
    <input  class="input_upload " type="file"


            class="form-control"

            name="photo_path">
    @error('photo_path')
    <span class="text-danger">{{$message}}</span>
    @enderror
</div>

@if(isset($row))

    @else

<div class="form-group row">
    <label for="inputEmail" class="col-sm-2 col-form-label">الرمز السري</label>
    <div class="col-sm-10">
        <input autocomplete="new-password" type="password" name="password" value="" class="form-control" id="password" placeholder="الرمز السري الجديد">
    </div>
</div>
@endif

<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button onclick="save_form($(this),event)"  type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
