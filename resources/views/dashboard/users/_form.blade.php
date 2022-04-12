<div class="row">
    <div class="col-12">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <h5>اسم المستخدم <span class="text-danger">*</span></h5>
                    <div class="controls">
                        <input type="text" name="name" class="form-control" required="" value="{{ old('name',$user->name) }}">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <h5> صلاحية المستخدم <span class="text-danger">*</span></h5>
                    <div class="controls">
                        <select name="usertype" id="select" required=""
                            class="form-control">
                            <option value="" selected="" disabled> اختر صلاحية المستخدم</option>
                            <option value="1"  @if(old('usertype',$user->usertype)==1) selected @endif>ادمين</option>
                            <option value="2" @if(old('usertype',$user->usertype)==2) selected @endif> مستخدم عادي</option>
                        </select>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <h5> البريد الالكتروني <span class="text-danger">*</span></h5>
                    <div class="controls">
                        <input type="text" name="email"  value="{{ old('email',$user->email) }}"class="form-control"required="">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <h5> كلمة المرور <span class="text-danger">*</span></h5>
                    <div class="controls">
                        <input type="text" name="password"  value="{{ old('password',$user->password) }}"class="form-control"required="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="text-xs-right">
    <input type="submit" class="btn btn-rounded btn-info mb-5" value=" حفظ المستخدم" />
</div>
