<aside class="main-sidebar">
    <!-- sidebar-->
    <section class="sidebar">

        <div class="user-profile">
			<div class="ulogo">
				 <a href="index.html">
				  <!-- logo for regular state and mobile devices -->
					 <div class="d-flex align-items-center justify-content-center">
						  <img src="{{ asset('backend/images/logo-dark.png') }}" alt="">
						  <h3><b>  مدرسة النخبة</b> </h3>
					 </div>
				</a>
			</div>
        </div>

      <!-- sidebar menu-->
      <ul class="sidebar-menu" data-widget="tree">

		<li class="active">
          <a href="{{ route('dashboard') }}">
            <i data-feather="pie-chart"></i>
			<span><b>لوحة التحكم</b> </span>
          </a>
        </li>

        <li class="treeview">
          <a href="#">
            <i data-feather="message-circle"></i>

            <span> <b>ادارة المستخدمين</b></span>
            <span class="pull-right-container">
              <i class="fa fa-angle-right pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="{{ route('dashboard.users.index') }}"><i class="ti-more"></i>عرض المستخدمين</a></li>
            <li><a href="{{ route('dashboard.users.create') }}"><i class="ti-more"></i> اضافة مستخدم جديد</a></li>
          </ul>
        </li>

        <li class="treeview">
          <a href="#">
            <i data-feather="mail"></i> <span>Mailbox</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-right pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href=""><i class="ti-more"></i>Inbox</a></li>
            <li><a href=""><i class="ti-more"></i>Compose</a></li>
            <li><a href=""><i class="ti-more"></i>Read</a></li>
          </ul>
        </li>


        <li class="header nav-small-cap">User Interface</li>

        <li class="treeview">
          <a href="#">
            <i data-feather="grid"></i>
            <span>Components</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-right pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href=""><i class="ti-more"></i>Alerts</a></li>
            <li><a href=""><i class="ti-more"></i>Badge</a></li>
            <li><a href=""><i class="ti-more"></i>Buttons</a></li>
            <li><a href=""><i class="ti-more"></i>Sliders</a></li>
            <li><a href=""><i class="ti-more"></i>Dropdown</a></li>
            <li><a href=""><i class="ti-more"></i>Modal</a></li>
            <li><a href=""><i class="ti-more"></i>Nestable</a></li>
            <li><a href=""><i class="ti-more"></i>Progress Bars</a></li>
          </ul>
        </li>

		<li>
          <a href="auth_login.html">
            <i data-feather="lock"></i>
			<span>تسجيل الخروج</span>
          </a>
        </li>

      </ul>
    </section>

	<div class="sidebar-footer">
		<!-- item-->
		<a href="javascript:void(0)" class="link" data-toggle="tooltip" title="" data-original-title="Settings" aria-describedby="tooltip92529"><i class="ti-settings"></i></a>
		<!-- item-->
		<a href="mailbox_inbox.html" class="link" data-toggle="tooltip" title="" data-original-title="Email"><i class="ti-email"></i></a>
		<!-- item-->
		<a href="javascript:void(0)" class="link" data-toggle="tooltip" title="" data-original-title="Logout"><i class="ti-lock"></i></a>
	</div>
  </aside>
