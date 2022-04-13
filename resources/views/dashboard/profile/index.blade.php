@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper">
        <div class="container-full">
            <section class="content">
                <div class="row">

                    <div class="col-12">
                        <div class="box box-widget widget-user">
                            <!-- Add the bg color to the header using any of the bg-* classes -->
                            <div class="widget-user-header bg-secondary">
                                <h4 class=""> <span> اسم المستخدم :</span> {{ $user->name }} </h4>
                                <h6 class="widget-user-desc"> صلاحية المستخدم :@if ($user->usertype == 1)
                                        ادمين
                                    @elseif($user->usertype == 2)
                                        مستخدم عادي
                                    @endif
                                </h6>
                                <h6 class="widget-user-desc"><span class=""> البريد الالكتروني
                                        :</span>{{ $user->email }}</h6>
                                <a style="float: left" href="{{ route('dashboard.profile.edit') }}" class="btn btn-rounded btn-success mb-5"> تعديل المف
                                    الشخصي</a>
                            </div>
                            <div class="widget-user-image">
                                @if (!empty($user->image))
                                    <img class="rounded-circle" src="{{ url('uploads/user_images/' . $user->image) }}"
                                        alt="User Avatar">
                                @else
                                    <img class="rounded-circle" src="{{ url('uploads/no_image.jpg') }}" alt="User Avatar">
                                @endif
                            </div>
                            <div class="box-footer">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="description-block">
                                            <h5 class="description-header">رقم الجوال</h5>
                                            <span class="description-text">{{ $user->mobile }}</span>
                                        </div>
                                        <!-- /.description-block -->
                                    </div>
                                    <!-- /.col -->
                                    <div class="col-sm-4 br-1 bl-1">
                                        <div class="description-block">
                                            <h5 class="description-header">العنوان</h5>
                                            <span class="description-text">{{ $user->address }}</span>
                                        </div>
                                        <!-- /.description-block -->
                                    </div>
                                    <!-- /.col -->
                                    <div class="col-sm-4">
                                        <div class="description-block">
                                            <h5 class="description-header">الجنس</h5>
                                            <span class="description-text">@if($user->gender=="male")ذكر@else انثى@endif</span>
                                        </div>
                                        <!-- /.description-block -->
                                    </div>
                                    <!-- /.col -->
                                </div>
                                <!-- /.row -->
                            </div>
                        </div>
                    </div>
                    <!-- /.col -->
                </div>

                <!-- /.row -->
            </section>
            <!-- /.content -->

        </div>
    </div>
@endsection
