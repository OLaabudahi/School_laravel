@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper">
        <div class="container-full">
            <section class="content">
                <div class="row">

                    <div class="col-12">

                        <div class="box">
                            <div class="box-header with-border">
                                <h3 class="box-title">قائمة المستخدمين</h3>
                                <a style="float: left" href="{{ route('dashboard.users.create') }}"
                                    class="btn btn-rounded btn-success mb-5">اضافة مستخدم</a>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-bordered table-striped text-center">
                                        <thead>
                                            <tr>
                                                <th width="5%">الرقم</th>
                                                <th>الصلاحية</th>
                                                <th>الاسم</th>
                                                <th>البريد الالكتروني</th>
                                                <th width="25%"> العمليات</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($users as $key => $user)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>
                                                        @if ($user->usertype == 1)
                                                            ادمين
                                                        @elseif($user->usertype == 2)
                                                            مستخدم عادي
                                                        @endif
                                                    </td </td>
                                                    <td>{{ $user->name }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>
                                                        {{-- <div class="row">
                                                            <div class="col-4"> --}}
                                                                <a href="{{ route('dashboard.users.edit', $user->id) }}"
                                                                    class="btn btn-info">تعديل</a>
                                                                    <a  id="delete" href="{{ route('dashboard.users.delete', $user->id) }}"
                                                                        class="btn btn-danger">حذف</a>
                                                            {{-- </div>
                                                            <div class="col-4">

                                                                <form method="post" id="myform"
                                                                    action="{{ route('dashboard.users.delete',$user->id) }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <input   type="button" class="btn btn-danger btn-block"
                                                                        value="حذف" />
                                                                </form>
                                                            </div> --}}
                                                        {{-- </div> --}}

                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>الرقم</th>
                                                <th>الصلاحية</th>
                                                <th>الاسم</th>
                                                <th>البريد الالكتروني</th>
                                                <th> العمليات</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <!-- /.box-body -->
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
