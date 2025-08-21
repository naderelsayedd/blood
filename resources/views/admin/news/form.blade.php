
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">عنوان الخبر  </label>
    <div class="col-sm-10">
        <input type="text" name="title" value="{{$row['title']??''}}"
               id="title" class="form-control" placeholder="عنوان الخبر  ">
    </div>
</div>



<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">وصف الخبر  </label>
    <div class="col-sm-10">
         <textarea class="form-control textarea" rows="8" name="description" id="description">
           {{$row['description']??""}}
         </textarea>
    </div>
</div>


<div class="row">
    <div class="col-md-6">
        <div class="form-group ">

            <label for="projectinput1">  {{ucfirst('صورة الخبر')}}  </label>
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
