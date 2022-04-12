@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper">
        <div class="container-full">
            <section class="content">

                <!-- Basic Forms -->
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title"><b>اضف مستخدم جديد: </b></h4>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="row">
                            <div class="col">
                                <form method="post" action="{{ route('dashboard.users.store') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <h5>اسم المستخدم <span class="text-danger">*</span></h5>
                                                        <div class="controls">
                                                            <input type="text" name="name" class="form-control"
                                                                required="">
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <h5> صلاحية المستخدم <span class="text-danger">*</span></h5>
                                                        <div class="controls">
                                                            <select name="usertype" id="select" required=""
                                                                class="form-control">
                                                                <option value="" selected="" disabled> اختر صلاحية المستخدم
                                                                </option>
                                                                <option value="1">ادمين</option>
                                                                <option value="2"> مستخدم عادي</option>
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
                                                            <input type="text" name="email" class="form-control"
                                                                required="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <h5> كلمة المرور <span class="text-danger">*</span></h5>
                                                        <div class="controls">
                                                            <input type="text" name="password" class="form-control"
                                                                required="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-xs-right">
                                        <input type="submit" class="btn btn-rounded btn-info mb-5" value="اضف المستخدم" />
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
@endSection
