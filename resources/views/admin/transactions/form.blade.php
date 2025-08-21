
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">الاسم  </label>
    <div class="col-sm-10">
        <input class="form-control" name="name" id="name">

    </div>
</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label"> الهاتف  </label>
    <div class="col-sm-10">
        <input type="tel" class="form-control" name="phone" id="phone">

    </div>
</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label"> الرقم القومي  </label>
    <div class="col-sm-10">
        <input type="tel" class="form-control" name="nid" id="nid">

    </div>
</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">فصيلة الدم  </label>
    <div class="col-sm-10">
        <select class="form-control" name="blood_id" id="blood_id">
            <option value="">ختار فصيلة الدم</option>
            @foreach($append['bloods'] as $blood)

                <option   value="{{$blood['id']}}">{{$blood['name']}}</option>
            @endforeach
        </select>
    </div>

</div>
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">نوع العملية  </label>
    <div class="col-sm-10">
        <select class="form-control" name="type" id="type">
            <option value="">ختار نوع العملية</option>


                <option   value="سحب">سحب</option>
            <option   value="تبرع">تبرع</option>

        </select>
    </div>

</div>

<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label"> عدد الاكياس  </label>
    <div class="col-sm-10">
        <input type="number" class="form-control" name="count" id="count">

    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group ">

            <label for="projectinput1">  {{ucfirst('صورة التقرير')}}  </label>
            <div class="pernt_image">
                <img class="show_image" width="100px" height="100px" src="{{isset($row['image'])?getfile($row['image']): getfile(0)}}">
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



<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button  onclick="save_form($(this),event)"  type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
