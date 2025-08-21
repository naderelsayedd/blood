
<div class="form-group row">
    <label for="inputName" class="col-sm-2 col-form-label">اسم المحافظة  </label>
    <div class="col-sm-10">
        <input type="text" name="name" value="{{$row['name']??''}}"
               id="name" class="form-control" placeholder="اسم المحافظة  ">
    </div>
</div>






<div class="form-group row">
    <div class="offset-sm-2 col-sm-10">
        <button  onclick="save_form($(this),event)"  type="submit" class="btn btn-danger">حفظ</button>
    </div>
</div>
