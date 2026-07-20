<aside class="sidebar">
    <button type="button" class="sidebar-close-btn">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>
    <div>
        <a href="#" class="sidebar-logo">
            <img src="{{ image(get_option('logo')) }}" alt="site logo" class="light-logo">
            <img src="{{ image(get_option('meta_image')) }}" alt="site logo" class="dark-logo">
            <img src="{{ image(get_option('icon')) }}" alt="site logo" class="logo-icon">
        </a>

    </div>
    <div class="sidebar-menu-area">
        <ul class="sidebar-menu" id="sidebar-menu">
            <li>
                <a href="{{ route('backend.dashboard') }}">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="menu-icon"></iconify-icon>
                    <span>Dashboard</span>
                </a>

            </li>

            {{-- Academic Management --}}
            @permgroup(['academic'])
                <li class="sidebar-menu-group-title">Academic Management</li>
                <li class="dropdown {{ Route::is('category.*') || Route::is('academic.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-book-2-line menu-icon"></i>
                            <span>Academic</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('category.index')
                            <li class="{{ Route::is('category.index') ? 'active' : '' }}">
                                <a href="{{ route('category.index') }}">
                                    <i class="ri-file-copy-2-line"></i>
                                    <span>Category List</span>
                                </a>
                            </li>
                        @endperm
                        @perm('academic.index')
                            <li class="{{ Route::is('academic.index') ? 'active' : '' }}">
                                <a href="{{ route('academic.index') }}">
                                    <i class="ri-book-2-line"></i>
                                    <span>Academic List</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- Program Management --}}
            @permgroup(['program'])
                <li class="sidebar-menu-group-title">Program Management</li>
                <li class="dropdown {{ Route::is('program.*') || Route::is('defense.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-survey-line menu-icon"></i>
                            <span>Program</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('program.courses.index')
                            <li class="{{ Route::is('program.courses.index') ? 'active' : '' }}">
                                <a href="{{ route('program.courses.index') }}">
                                    <i class="ri-file-list-line"></i>
                                    <span>Course List</span>
                                </a>
                            </li>
                        @endperm
                        @perm('program.courseCategories.index')
                            <li class="{{ Route::is('program.courseCategories.index') ? 'active' : '' }}">
                                <a href="{{ route('program.courseCategories.index') }}">
                                    <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                                    <span>Course Category</span>
                                </a>
                            </li>
                        @endperm
                        @perm('defense.research.index')
                            <li class="{{ Route::is('defense.research.index') ? 'active' : '' }}">
                                <a href="{{ route('defense.research.index') }}">
                                    <i class="ri-microscope-line"></i>
                                    <span>Research</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- People Management --}}
            @permgroup(['designation', 'faculty', 'member'])
                <li class="sidebar-menu-group-title">People Management</li>
                <li class="dropdown {{ Route::is('designation.*') || Route::is('faculty.*') || Route::is('staff.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-user-2-line menu-icon"></i>
                            <span>People</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('designation.index')
                            <li class="{{ Route::is('designation.index') ? 'active' : '' }}">
                                <a href="{{ route('designation.index') }}">
                                    <i class="ri-task-line"></i>
                                    <span>Designation List</span>
                                </a>
                            </li>
                        @endperm
                        @perm('faculty.index')
                            <li class="{{ Route::is('faculty.index') ? 'active' : '' }}">
                                <a href="{{ route('faculty.index') }}">
                                    <i class="ri-user-2-line"></i>
                                    <span>Faculty List</span>
                                </a>
                            </li>
                        @endperm
                        @perm('staff.index')
                            <li class="{{ Route::is('staff.index') ? 'active' : '' }}">
                                <a href="{{ route('staff.index') }}">
                                    <i class="ri-group-line"></i>
                                    <span>Officers & Staff List</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- Partners Management --}}
            {{-- @permgroup(['partnership'])
                <li class="sidebar-menu-group-title">Partners Management</li>
                <li class="dropdown {{ Route::is('partners.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-team-line menu-icon"></i>
                            <span>Partners</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('partners.index')
                            <li class="{{ Route::is('partners.index') ? 'active' : '' }}">
                                <a href="{{ route('partners.index') }}">
                                    <i class="ri-team-line"></i>
                                    <span>Partners List</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup --}}

            {{-- Notice Board Management --}}
            @permgroup(['notice', 'notice-category'])
                <li class="sidebar-menu-group-title">Notice Board Management</li>
                <li class="dropdown {{ Route::is('notice.*') || Route::is('noticeCategory.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-notification-3-line menu-icon"></i>
                            <span>Notice Board</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('notice.index')
                            <li class="{{ Route::is('notice.index') ? 'active' : '' }}">
                                <a href="{{ route('notice.index') }}">
                                    <i class="ri-notification-3-line"></i>
                                    <span>Notice List</span>
                                </a>
                            </li>
                        @endperm
                        @perm('noticeCategory.index')
                            <li class="{{ Route::is('noticeCategory.index') ? 'active' : '' }}">
                                <a href="{{ route('noticeCategory.index') }}">
                                    <i class="ri-file-copy-2-line"></i>
                                    <span>Notice Categories</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- Lab & Facilities Management --}}
            @permgroup(['lab'])
                <li class="sidebar-menu-group-title">Lab & Facilities Management</li>
                <li class="dropdown {{ Route::is('lab.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-flask-line menu-icon"></i>
                            <span>Lab & Facility</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('lab.index')
                            <li class="{{ Route::is('lab.index') ? 'active' : '' }}">
                                <a href="{{ route('lab.index') }}">
                                    <i class="ri-flask-line"></i>
                                    <span>Lab & Facility List</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- Banner Management --}}
            @permgroup(['banner'])
                <li class="sidebar-menu-group-title">Banner Management</li>
                <li class="dropdown {{ Route::is('banner.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-window-line menu-icon"></i>
                            <span>Banner</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('banner.index')
                            <li class="{{ Route::is('banner.index') ? 'active' : '' }}">
                                <a href="{{ route('banner.index') }}">
                                    <i class="ri-window-line"></i>
                                    <span>ALL Banner</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- Gallery Management --}}
            @permgroup(['all-galleries'])
                <li class="sidebar-menu-group-title">Gallery Management</li>
                <li class="dropdown {{ Route::is('gallery.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <iconify-icon icon="solar:gallery-wide-linear" class="menu-icon"></iconify-icon>
                            <span>Gallery</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('gallery.index')
                            <li class="{{ Route::is('gallery.index') ? 'active' : '' }}">
                                <a href="{{ route('gallery.index') }}">
                                    <iconify-icon icon="solar:gallery-wide-linear" class="menu-icon"></iconify-icon>
                                    <span>Gallery List</span>
                                </a>
                            </li>
                        @endperm
                        @perm('gallery.create')
                            <li class="{{ Route::is('gallery.create') ? 'active' : '' }}">
                                <a href="{{ route('gallery.create') }}">
                                    <i class="ri-file-edit-line"></i>
                                    <span>Create Gallery</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- News & Events Management --}}
            @permgroup(['all-news-events'])
                <li class="sidebar-menu-group-title">News & Events Management</li>
                <li class="dropdown {{ Route::is('news.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-calendar-event-line menu-icon"></i>
                            <span>News & Events</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('news.index')
                            <li class="{{ Route::is('news.index') ? 'active' : '' }}">
                                <a href="{{ route('news.index') }}">
                                    <i class="ri-calendar-event-line"></i>
                                    <span>News Events List</span>
                                </a>
                            </li>
                        @endperm
                        @perm('news.create')
                            <li class="{{ Route::is('news.create') ? 'active' : '' }}">
                                <a href="{{ route('news.create') }}">
                                    <i class="ri-file-edit-line"></i>
                                    <span>Create News Events</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- Industry Service --}}
            @permgroup(['all-services'])
                <li class="sidebar-menu-group-title">Industry Service</li>
                <li class="dropdown {{ Route::is('industryService.*') || Route::is('serviceGallery.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-settings-5-line menu-icon"></i>
                            <span>Industry Service</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('industryService.index')
                            <li class="{{ Route::is('industryService.index') ? 'active' : '' }}">
                                <a href="{{ route('industryService.index') }}">
                                    <i class="ri-briefcase-line"></i>
                                    <span>ALL Industry Services</span>
                                </a>
                            </li>
                        @endperm
                        {{-- @perm('serviceGallery.index')
                            <li class="{{ Route::is('serviceGallery.index') ? 'active' : '' }}">
                                <a href="{{ route('serviceGallery.index') }}">
                                    <i class="ri-folder-image-line"></i>
                                    <span>Service Gallery</span>
                                </a>
                            </li>
                        @endperm --}}
                    </ul>
                </li>
            @endpermgroup

            {{-- Downloads Management --}}
            @permgroup(['downloads', 'downloadCategory'])
                <li class="sidebar-menu-group-title">Downloads Management</li>
                <li class="dropdown {{ Route::is('downloadfile.*') || Route::is('downloadCategory.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-download-cloud-2-line menu-icon"></i>
                            <span>Downloads</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('downloadfile.index')
                            <li class="{{ Route::is('downloadfile.index') ? 'active' : '' }}">
                                <a href="{{ route('downloadfile.index') }}">
                                    <i class="ri-download-cloud-2-line"></i>
                                    <span>Download List</span>
                                </a>
                            </li>
                        @endperm
                        @perm('downloadCategory.index')
                            <li class="{{ Route::is('downloadCategory.index') ? 'active' : '' }}">
                                <a href="{{ route('downloadCategory.index') }}">
                                    <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                                    <span>Download Category</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- Contact Management --}}
            {{-- @permgroup(['contacts'])
                <li class="sidebar-menu-group-title">Contact Management</li>
                <li class="dropdown {{ Route::is('contact.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-mail-line menu-icon"></i>
                            <span>Contact</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('contact.index')
                            <li class="{{ Route::is('contact.index') ? 'active' : '' }}">
                                <a href="{{ route('contact.index') }}">
                                    <i class="ri-mail-line"></i>
                                    <span>ALL Contacts</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup --}}

            {{-- Settings Management --}}
            @permgroup(['settings'])
                <li class="sidebar-menu-group-title">Settings Management</li>
                <li class="dropdown {{ Route::is('settings.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ri-settings-4-line menu-icon"></i>
                            <span>Settings</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('settings.index')
                            <li class="{{ Route::is('settings.index') ? 'active' : '' }}">
                                <a href="{{ route('settings.index') }}">
                                    <i class="ri-settings-4-line"></i>
                                    <span>Website Settings</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

            {{-- User Management --}}
            @permgroup(['usermanage', 'rbac', 'security'])
                <li class="sidebar-menu-group-title">User Management</li>
                <li class="dropdown {{ Route::is('usermanage.users.*') || Route::is('rbac.*') || Route::is('security.firewall.*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="-toggle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                            <span>User</span>
                        </div>
                    </a>
                    <ul class="sidebar-submenu">
                        @perm('usermanage.users.index')
                            <li class="{{ Route::is('usermanage.users.index') ? 'active' : '' }}">
                                <a href="{{ route('usermanage.users.index') }}">
                                    <iconify-icon icon="flowbite:users-outline" class="menu-icon"></iconify-icon>
                                    <span>Users</span>
                                </a>
                            </li>
                        @endperm
                        @perm('rbac.role.list')
                            <li class="{{ Route::is('rbac.role.list') ? 'active' : '' }}">
                                <a href="{{ route('rbac.role.list') }}">
                                    <iconify-icon icon="mdi:shield-account-outline" class="menu-icon"></iconify-icon>
                                    <span>Roles</span>
                                </a>
                            </li>
                        @endperm
                        @perm('rbac.permissions.index')
                            <li class="{{ Route::is('rbac.permissions.index') ? 'active' : '' }}">
                                <a href="{{ route('rbac.permissions.index') }}">
                                    <iconify-icon icon="mdi:lock-check-outline" class="menu-icon"></iconify-icon>
                                    <span>Permissions</span>
                                </a>
                            </li>
                        @endperm
                        @perm('security.firewall.index')
                            <li class="{{ Route::is('security.firewall.index') ? 'active' : '' }}">
                                <a href="{{ route('security.firewall.index') }}">
                                    <iconify-icon icon="mdi:shield-outline" class="menu-icon"></iconify-icon>
                                    <span>Firewall</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>
            @endpermgroup

        </ul>
    </div>
</aside>