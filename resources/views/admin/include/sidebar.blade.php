@section('css')
<style>
    li.nav-item.logout-btn {
        padding-left: 13px;

    }

    button.nav-icon.btn.btn-link.nav-icon {
        color: #000;
        text-decoration: none;
    }
</style>
@endsection
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link" style="background-color:#fff;">
        <span class="brand-text">
            <img src="{{ asset('assets/img/Layer_1.png') }}" alt="Logo" style="height: 50px; margin-right: 5px;">
        </span>
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column">

                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link ">
                        <i class="las la-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.user') }}" class="nav-link">
                        <i class="las la-user-tie"></i>
                        <p>User</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.tipster') }}" class="nav-link">
                        <i class="las la-chalkboard-teacher"></i>
                        <p>Tipster</p>
                    </a>
                </li>


                <li class="nav-item">
                    <a href="{{ route('admin.countries') }}"
                        class="nav-link {{ request()->routeIs(['admin.countries']) ? 'active' : '' }}">
                        <i class="las la-globe"></i>
                        <p>Countries</p>
                    </a>
                </li>



                <li class="nav-item">
                    <a href="{{ route('admin.createventlist') }}"
                        class="nav-link {{ request()->routeIs(['admin.createventlist']) ? 'active' : '' }}">
                        <i class="las la-tasks"></i>
                        <p> Sports & Competition </p>
                    </a>
                </li>


                <li class="nav-item">
                    <a href="{{ route('admin.createtiplist') }}"
                        class="nav-link {{ request()->routeIs(['admin.createtiplist']) ? 'active' : '' }}">
                        <i class="las la-list"></i>
                        <p>Market Tip</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.event') }}"
                        class="nav-link {{ request()->routeIs(['admin.event']) ? 'active' : '' }}">
                        <i class="las la-clipboard-list"></i>
                        <p>Event</p>
                    </a>
                </li>




                <li class="nav-item">
                    <a href="{{ route('admin.tips') }}"
                        class="nav-link {{ request()->routeIs(['admin.tips', 'admin.tips.create', 'admin.tips.edit']) ? 'active' : '' }}">
                        <i class="las la-audio-description"></i>
                        <p>Tips</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.transaction') }}"
                        class="nav-link {{ request()->routeIs(['admin.transaction']) ? 'active' : '' }}">
                        <i class="las la-comment-dollar"></i>
                        <p>Transaction</p>
                    </a>
                </li>



                <li
                    class="nav-item {{ request()->routeIs(['admin.term', 'admin.term.edit', 'admin.privacy', 'admin.privacy.edit', 'admin.subscription', 'admin.subscription.create', 'admin.subscription.edit', 'admin.category', 'admin.category.create', 'admin.category.edit','admin.about','admin.about.edit']) ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ request()->routeIs(['admin.term', 'admin.term.edit', 'admin.privacy', 'admin.privacy.edit']) ? 'active' : '' }}">
                        <i class="las la-tools"></i>
                        <p>
                            Settings
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.term') }}"
                                class="nav-link {{ request()->routeIs(['admin.term', 'admin.term.edit']) ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Terms & Condition</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.privacy') }}"
                                class="nav-link {{ request()->routeIs(['admin.privacy', 'admin.privacy.edit']) ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Privacy Policy</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.about') }}"
                                class="nav-link {{ request()->routeIs(['admin.about', 'admin.about.edit']) ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>About Us</p>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="{{ route('admin.subscription') }}"
                                class="nav-link {{ request()->routeIs(['admin.subscription', 'admin.subscription.create', 'admin.subscription.edit']) ? 'active' : '' }}">
                                <i class="las la-comments"></i>
                                <p>Subscription Type</p>
                            </a>
                        </li>

                        <!-- <li class="nav-item">
                            <a href="{{ route('admin.countries') }}"
                                class="nav-link {{ request()->routeIs(['admin.countries']) ? 'active' : '' }}">
                                <i class="las la-globe"></i>
                                <p>Countries</p>
                            </a>
                        </li> -->


                        <li class="nav-item">
                            <a href="{{ route('admin.category') }}"
                                class="nav-link {{ request()->routeIs(['admin.category', 'admin.category.create', 'admin.category.edit']) ? 'active' : '' }}">
                                <i class="las la-folder"></i>
                                <p>Category</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li
                    class="nav-item  {{ request()->routeIs(['admin.useractivereport', 'admin.userinactivereport']) ? 'menu-open' : '' }} ">
                    <a href="#" class="nav-link"
                        {{ request()->routeIs(['admin.useractivereport']) ? 'menu-open' : '' }}>
                        <i class="lab la-rocketchat"></i>
                        <p>
                            Report
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.useractivereport') }}"
                                class="nav-link {{ request()->routeIs(['admin.useractivereport']) ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Active Users<br>(Past 7 Days)</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.userinactivereport') }}"
                                class="nav-link {{ request()->routeIs(['admin.userinactivereport']) ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Inactive Users<br>(Past 30 Days)</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.topspendinguser') }}"
                                class="nav-link {{ request()->routeIs(['admin.topspendinguser']) ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Top 10 Spending Users</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item logout-btn">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="#" class="nav-link " onclick="this.closest('form').submit(); return false;">
                            <i class="las la-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</aside>