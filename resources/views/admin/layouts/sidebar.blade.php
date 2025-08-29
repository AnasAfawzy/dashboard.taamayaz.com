<!--start sidebar-->
<aside class="sidebar-wrapper" data-simplebar="true">
  <div class="sidebar-header">
    <!-- <div class="logo-icon">
        <img src="{{ asset('dashboard/assets/images/logo-icon.png')}}" class="logo-img" alt="">
      </div> -->
    <div class="logo-name flex-grow-1 text-center fw-bold">
      <img src="{{asset('dashboard/images/imagess.svg')}}" width="100px" alt="">
    </div>
    <div class="sidebar-close">
      <span class="material-icons-outlined">{{__('close')}}</span>
    </div>
  </div>
  <div class="sidebar-nav">
    <!--navigation-->
    <ul class="metismenu" id="sidenav">
      <li>
        <a href="{{ route('admin.home') }}">
          <div class="parent-icon"><i class="material-icons-outlined">home</i>
          </div>
          <div class="menu-title">{{__('Dashboard')}}</div>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.stages.index') }}">
          <div class="parent-icon"><i class="material-icons-outlined">person</i>
          </div>
          <div class="menu-title">{{__('Stage')}}</div>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.grades.index') }}">
          <div class="parent-icon"><i class="material-icons-outlined">person</i>
          </div>
          <div class="menu-title">{{__('Grade')}}</div>
        </a>
      </li>

      <li>
        <a href="{{ route('admin.instructors.index') }}">
          <div class="parent-icon"><i class="material-icons-outlined">person</i>
          </div>
          <div class="menu-title">{{__('Instructor')}}</div>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.courses.index') }}">
          <div class="parent-icon"><i class="fa-solid fa-book"></i>
          </div>
          <div class="menu-title">{{__('Courses')}}</div>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.students.index') }}">
          <div class="parent-icon"><i class="fa-solid fa-user-graduate"></i>
          </div>
          <div class="menu-title">{{__('Student')}}</div>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.parents.index') }}">
          <div class="parent-icon"><i class="fa-solid fa-user-alt"></i>
          </div>
          <div class="menu-title">{{__('Parent')}}</div>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.setting.show') }}">
          <div class="parent-icon"><i class="fa-solid fa-cog"></i>
          </div>
          <div class="menu-title">{{__('Setting')}}</div>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.services.index') }}">
          <div class="parent-icon"><i class="fa-solid fa-list"></i>
          </div>
          <div class="menu-title">{{__('Services')}}</div>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.companies.index') }}">
          <div class="parent-icon"><i class="fas fa-building"></i>
          </div>
          <div class="menu-title">{{__('Companies')}}</div>
        </a>
      </li>

      <li>
        <a href="{{ route('admin.header.show') }}">
          <div class="parent-icon"><i class="fas fa-id-badge"></i>

          </div>
          <div class="menu-title">{{__('Header')}}</div>
        </a>
      </li>

      <li>
        <a href="{{ route('admin.why_us.show') }}">
          <div class="parent-icon"><i class="fas fa-lightbulb"></i>

          </div>
          <div class="menu-title">{{__('Why Us')}}</div>
        </a>
      </li>

      <li>
        <a href="{{ route('admin.about_us.show') }}">
          <div class="parent-icon"><i class="fas fa-info-circle"></i>
          </div>
          <div class="menu-title">{{__('About Us')}}</div>
        </a>
      </li>

    </ul>

    <div id="footer-section" style="padding-top: 300px;" class="text-center">
      <p class="mb-1 p-0">Copyright © 2024. All right reserved.</p>
      <p>Developed by<a href="https://brmja.tech/" target="_blank"> brmja.tech</a></p>
    </div>

    <!--end navigation-->
  </div>

</aside>
<!--end sidebar-->