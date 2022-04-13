@extends('admin.admin_master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <div class="content-wrapper">
        <div class="container-full">
            <section class="content">
                <!-- Basic Forms -->
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title"><b>تعديل الملف الشخصي : </b></h4>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="row">
                            <div class="col">
                                <form method="POST" action="{{ route('dashboard.profile.store')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <h5>اسم المستخدم<span class="text-danger">*</span></h5>
                                                        <div class="controls">
                                                            <input type="text" name="name"
                                                                value="{{ old('name', $user->name) }}"
                                                                class="form-control" required="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <h5> البريد الالكتروني <span class="text-danger">*</span></h5>
                                                        <div class="controls">
                                                            <input type="text" name="email"
                                                                value="{{ old('email', $user->email) }}"
                                                                class="form-control" required="">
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
                                                        <h5> رقم الجوال <span class="text-danger">*</span></h5>
                                                        <div class="controls">
                                                            <input type="text" name="mobile" class="form-control"
                                                                required="" value="{{ old('mobile', $user->mobile) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <h5> العنوان<span class="text-danger">*</span></h5>
                                                        <div class="controls">
                                                            <input type="text" name="address" class="form-control"
                                                                required="" value="{{ old('address', $user->address) }}">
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
                                                        <h5> الجنس <span class="text-danger">*</span></h5>
                                                        <div class="controls">
                                                            <select name="gender" id="select" required=""
                                                                class="form-control">
                                                                <option value="" selected="" disabled> اختر الجنس
                                                                </option>
                                                                <option value="male"
                                                                    @if (old('gender', $user->gender) == 'male') selected @endif>ذكر
                                                                </option>
                                                                <option value="female"
                                                                    @if (old('gender', $user->gender) == 'female') selected @endif>
                                                                    انثى</option>
                                                            </select>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <h5> الصورة الشخصية</h5>
                                                        <div class="controls">
                                                            <input type="file" name="image" id="image"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <h5> الصورة الشخصية</h5>
                                                        <div class="controls">
                                                            @if (!empty($user->image))
                                                                <img id="showImage"
                                                                    src="{{ url('uploads/user_images/' . $user->image) }}"
                                                                    style="width: 100px; height: 100px; border: 1px solid #000000;"
                                                                    alt="User Avatar">
                                                            @else
                                                                <img id="showImage"
                                                                    src="{{ url('uploads/no_image.jpg') }}"
                                                                    style="width: 100px; height: 100px; border: 1px solid #000000;"
                                                                    alt="User Avatar">
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-xs-right">
                                        <input type="submit" class="btn btn-rounded btn-info mb-5" value=" تعديل" />
                                    </div>
                                </form>
                            </div>
                            <!-- /.col -->
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->

            </section>
        </div>
    </div>


    <script type="text/javascript">
        $(document).ready(function() {
            $('#image').change(function(e) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#showImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files['0']);
            });
        });
    </script>
@endSection
