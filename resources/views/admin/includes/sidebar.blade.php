<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
        <img src="{{ asset('assets/admin/dist/img/AdminLTELogo.png') }}" alt="Logo"
             class="brand-image img-circle elevation-3" style="opacity:.8">
        <span class="brand-text font-weight-light">الراشدين</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('assets/admin/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->name }}</a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>{{ __('messages.Home') }}</p>
                    </a>
                </li>

                {{-- ── Users ── --}}
                @if($user->can('user-table') || $user->can('user-add') || $user->can('user-edit') || $user->can('user-delete'))
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>{{ __('messages.users') }}</p>
                    </a>
                </li>
                @endif

                {{-- ── Adhkar ── --}}
                @if($user->can('adhkar-table') || $user->can('adhkar-add') || $user->can('adhkar-edit'))
                <li class="nav-item has-treeview {{ request()->routeIs('admin.adhkar*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.adhkar*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-hands-praying"></i>
                        <p>{{ __('messages.adhkar') }}<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.adhkar-categories.index') }}" class="nav-link {{ request()->routeIs('admin.adhkar-categories.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('messages.adhkar_categories') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.adhkars.index') }}" class="nav-link {{ request()->routeIs('admin.adhkars.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('messages.adhkar') }}</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                {{-- ── Sheikhs ── --}}
                @if($user->can('sheikh-table') || $user->can('sheikh-add') || $user->can('sheikh-edit'))
                <li class="nav-item">
                    <a href="{{ route('admin.sheikhs.index') }}" class="nav-link {{ request()->routeIs('admin.sheikhs.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-tie"></i>
                        <p>{{ __('messages.sheikhs') }}</p>
                    </a>
                </li>
                @endif

                {{-- ── Sermons ── --}}
                @if($user->can('sermon-table') || $user->can('sermon-add') || $user->can('sermon-edit'))
                <li class="nav-item">
                    <a href="{{ route('admin.sermons.index') }}" class="nav-link {{ request()->routeIs('admin.sermons.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-microphone-alt"></i>
                        <p>{{ __('messages.sermons') }}</p>
                    </a>
                </li>
                @endif

                {{-- ── Lessons ── --}}
                @if($user->can('lesson-table') || $user->can('lesson-add') || $user->can('lesson-edit'))
                <li class="nav-item has-treeview {{ request()->routeIs('admin.lessons.*') || request()->routeIs('admin.lesson-categories.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.lessons.*') || request()->routeIs('admin.lesson-categories.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-play-circle"></i>
                        <p>{{ __('messages.lessons') }}<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.lesson-categories.index') }}" class="nav-link {{ request()->routeIs('admin.lesson-categories.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('messages.lesson_categories') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.lessons.index') }}" class="nav-link {{ request()->routeIs('admin.lessons.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>{{ __('messages.lessons') }}</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                {{-- ── Community Q&A ── --}}
                @if($user->can('question-table') || $user->can('question-edit') || $user->can('question-delete'))
                <li class="nav-item">
                    <a href="{{ route('admin.questions.index') }}" class="nav-link {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-comments"></i>
                        <p>{{ __('messages.questions') }}</p>
                    </a>
                </li>
                @endif

                {{-- ── Competitions ── --}}
                @if($user->can('competition-table') || $user->can('competition-add') || $user->can('competition-edit'))
                <li class="nav-item">
                    <a href="{{ route('admin.competitions.index') }}" class="nav-link {{ request()->routeIs('admin.competitions.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-trophy"></i>
                        <p>{{ __('messages.competitions') }}</p>
                    </a>
                </li>
                @endif


                {{-- Divider --}}
                <li class="nav-header">{{ __('messages.Settings') }}</li>

                {{-- ── Roles ── --}}
                @if($user->can('role-table') || $user->can('role-add') || $user->can('role-edit'))
                <li class="nav-item">
                    <a href="{{ route('admin.role.index') }}" class="nav-link {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-shield-alt"></i>
                        <p>{{ __('messages.Roles') }}</p>
                    </a>
                </li>
                @endif

                {{-- ── Employees ── --}}
                @if($user->can('employee-table') || $user->can('employee-add') || $user->can('employee-edit'))
                <li class="nav-item">
                    <a href="{{ route('admin.employee.index') }}" class="nav-link {{ request()->routeIs('admin.employee.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>{{ __('messages.Employee') }}</p>
                    </a>
                </li>
                @endif

                {{-- ── Admin Account ── --}}
                <li class="nav-item">
                    <a href="{{ route('admin.login.edit', auth()->user()->id) }}" class="nav-link">
                        <i class="nav-icon fas fa-key"></i>
                        <p>{{ __('messages.Admin_account') }}</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
