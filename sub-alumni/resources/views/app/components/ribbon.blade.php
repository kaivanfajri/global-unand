@php
    $permissions = DB::table('admin_permissions')->where('enabled', '1')->get()->pluck('permissions_name')->toArray();

    $mahasiswa = \App\Models\Mahasiswa::where('id', auth()->user()->mahasiswa_id)->first();
    $admin = \App\Models\Admin::where('id', auth()->user()->admin_id)->first();
    $user = $mahasiswa ?? $admin;
    $isAdmin = auth()->user()->admin_id ?? false;

    $url = url()->current();
    $inRouteAdmin = strpos($url, 'web-app/admin') !== false;
@endphp
<div id="left-sidebar" class="sidebar">
    <h5 class="brand-name">
        UNAND
        <a href="javascript:void(0)" class="menu_option float-right">
            <i class="icon-grid font-16" data-toggle="tooltip" data-placement="left" title="Grid & List Toggle"></i>
        </a>
    </h5>
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link {{ $inRouteAdmin ? '' : 'active' }}" data-toggle="tab" href="#menu-uni">University</a>
        </li>
        @if ($isAdmin)
            <li class="nav-item">
                <a class="nav-link {{ $inRouteAdmin ? 'active' : '' }}" data-toggle="tab" href="#menu-admin">Admin</a>
            </li>
        @endif
    </ul>
    <div class="tab-content mt-3">
        <div class="tab-pane fade {{ $inRouteAdmin ? '' : 'show active' }}" id="menu-uni" role="tabpanel">
            <nav class="sidebar-nav">
                <ul class="metismenu">
                    {{-- <li class="active"><a href=""><i class="fa fa-dashboard"></i><span>Dashboard</span></a></li> --}}
                    <li>
                        <a href="{{ route('app.home') }}">
                            <i class="fa fa-home"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('app.event') }}">
                            <i class="fa fa-calendar"></i>
                            <span>Event</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('app.chat') }}">
                            <i class="fa fa-comments-o"></i>
                            <span>Chat</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('app.download') }}">
                            <i class="fa fa-download"></i>
                            <span>Download</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('app.loker') }}">
                            <i class="fa fa-file"></i>
                            <span>Lowongan Kerja</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        @if ($isAdmin)
            <div class="tab-pane fade {{ $inRouteAdmin ? 'show active' : '' }}" id="menu-admin" role="tabpanel">
                <nav class="sidebar-nav">
                    <ul class="metismenu">
                        @if (in_array('view_statistik', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.statistik.index') }}"><i
                                        class="fa fa-home"></i><span>Home</span></a>
                            </li>
                        @endif
                        @if (auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.admin.index') }}"><i
                                        class="fa fa-user"></i><span>Admin</span></a>
                            </li>
                        @endif
                        @if (in_array('manage_mahasiswa', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.mahasiswa.index') }}"><i
                                        class="fa fa-user-circle-o"></i><span>Mahasiswa</span></a></li>
                        @endif
                        @if (in_array('modify_profile', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.profile.edit') }}"><i
                                        class="fa fa-info"></i><span>Profile</span></a></li>
                        @endif
                        @if (in_array('manage_organization_chart', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.struktur.index') }}"><i
                                        class="fa fa-group"></i><span>Organization Chart</span></a></li>
                        @endif
                        {{-- <li><a href="{{ route('app.admin.berita.index') }}"><i
                                class="fa fa-book"></i><span>Berita</span></a>
                        </li> --}}
                        @if (in_array('manage_wakaf', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.wakaf') }}"><i class="fa fa-money"></i><span>Wakaf</span></a>
                            </li>
                        @endif
                        @if (in_array('manage_event', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.event.index') }}"><i
                                        class="fa fa-list-ul"></i><span>Event</span></a>
                            </li>
                        @endif
                        @if (in_array('manage_shop', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.merchandise.index') }}"><i
                                        class="fa fa-archive"></i><span>Shop</span></a></li>
                        @endif
                        @if (in_array('manage_story_success', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.storysuccess.index') }}"><i
                                        class="fa fa-users"></i><span>Story
                                        Success</span></a></li>
                        @endif
                        @if (in_array('manage_download_menu', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.download.index') }}"><i
                                        class="fa fa-download"></i><span>Download</span></a></li>
                        @endif
                        @if (in_array('manage_lowongan_kerja', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.loker.index') }}"><i class="fa fa-file"></i><span>Lowongan
                                        Kerja</span></a></li>
                        @endif
                        @if (in_array('manage_fakultas', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.fakultas.index') }}"><i
                                        class="fa fa-building"></i><span>Fakultas</span></a></li>
                        @endif
                        @if (in_array('manage_program_study', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.programstudi.index') }}"><i
                                        class="fa fa-cubes"></i><span>Program Study</span></a></li>
                        @endif
                        @if (in_array('manage_birthday_card', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.birthday.index') }}"><i
                                        class="fa fa-envelope"></i><span>Birthday Card</span></a></li>
                        @endif
                        @if (in_array('email_blasting', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.emailblasting.index') }}"><i
                                        class="fa fa-envelope"></i><span>Email Blasting</span></a></li>
                        @endif
                        @if (auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.admin_permission.edit') }}"><i
                                        class="fa fa-file-text"></i><span>Admin Permission</span></a></li>
                            <li><a href="{{ route('app.admin.impersonate.index') }}"><i
                                        class="fa fa-user-secret"></i><span>Impersonate</span></a></li>
                        @endif
                        @if (in_array('modify_configuration', $permissions) || auth()->user()->is_superadmin)
                            <li><a href="{{ route('app.admin.config.edit') }}"><i
                                        class="fa fa-cog"></i><span>Configuration</span></a></li>
                        @endif
                        <li><a href="{{ asset('Manual_Book_Alumni.pdf') }}">
                                <i class="fa fa-book"></i><span>Panduan Sistem</span></a></li>
                    </ul>
                </nav>
            </div>
        @endif
    </div>
</div>
