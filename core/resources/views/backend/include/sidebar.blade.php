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


            {{-- branch management module start --}}
            {{-- @permgroup(['org.branches'])
                <li class="sidebar-menu-group-title">Branch Management</li>
                @permgroup(['org.branches'])
                    @perm('org.branches.index')
                        <li class=" dropdown ">
                            <a href="javascript:void(0)">
                                <i class="ri-store-3-line"></i>
                                <span>Branch</span>
                            </a>

                            <ul class="sidebar-submenu">

                                @perm('org.branches.index')
                                    <li>
                                        <a class="{{ Route::is('org.branches.index') ? 'active' : '' }}"
                                            href="{{ route('org.branches.index') }}">
                                            <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                                            <span>Branch List</span>
                                        </a>
                                    </li>
                                @endperm
                            </ul>
                        </li>
                    @endperm
                @endpermgroup
            @endpermgroup --}}

            {{-- branch management module end --}}

            {{-- MME Program management module start --}}
            @permgroup(['category.index'])
                <li class="sidebar-menu-group-title">Academic Management</li>
                @permgroup(['category.index'])
                    @perm('category.index')
                        <li class=" dropdown ">
                            <a href="javascript:void(0)">
                                <i class="ri-book-2-line"></i>
                                <span>Academic</span>
                            </a>

                            <ul class="sidebar-submenu">

                                @perm('category.index')
                                    <li>
                                        <a class="{{ Route::is('category.index') ? 'active' : '' }}"
                                            href="{{ route('category.index') }}">
                                            <i class="ri-file-copy-2-line"></i>
                                            <span>Category List</span>
                                        </a>
                                    </li>
                                @endperm
                            </ul>

                            {{-- <ul class="sidebar-submenu">

                                @perm('sub.category.index')
                                    <li>
                                        <a class="{{ Route::is('sub.category.index') ? 'active' : '' }}"
                                            href="{{ route('sub.category.index') }}">
                                            <i class="ri-file-copy-2-line"></i>
                                            <span>Sub-Category List</span>
                                        </a>
                                    </li>
                                @endperm
                            </ul> --}}

                            <ul class="sidebar-submenu">

                                @perm('academic.index')
                                    <li>
                                        <a class="{{ Route::is('academic.index') ? 'active' : '' }}"
                                            href="{{ route('academic.index') }}">
                                            <i class="ri-book-2-line"></i>
                                            <span>Academic List</span>
                                        </a>
                                    </li>
                                @endperm
                            </ul>
                        </li>
                    @endperm
                @endpermgroup
            @endpermgroup

            {{-- MME Program management module start --}}
            @permgroup(['program.courses.index'])
                <li class="sidebar-menu-group-title">Program Management</li>

                <li class=" dropdown ">
                    <a href="javascript:void(0)">
                        <i class="ri-survey-line"></i>
                        <span>Program</span>
                    </a>

                    <ul class="sidebar-submenu">

                        @perm('program.courses.index')
                            <li>
                                <a class="{{ Route::is('program.courses.index') ? 'active' : '' }}"
                                    href="{{ route('program.courses.index') }}">
                                    <i class="ri-file-list-line"></i>
                                    <span>Course List</span>
                                </a>
                            </li>
                        @endperm

                        @perm('program.courseCategories.index')
                            <li>
                                <a class="{{ Route::is('program.courseCategories.index') ? 'active' : '' }}"
                                    href="{{ route('program.courseCategories.index') }}">
                                    <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                                    <span>Course Category</span>
                                </a>
                            </li>
                        @endperm


                    </ul>
                </li>


                @perm('defense.research.index')
                    <li>
                        <a class="{{ Route::is('defense.research.index') ? 'active' : '' }}"
                            href="{{ route('defense.research.index') }}">
                            <i class="ri-microscope-line"></i>
                            <span>Research</span>
                        </a>
                    </li>
                @endperm


            @endpermgroup








            {{-- mme management module start --}}
            @permgroup(['faculty.index'])
                <li class="sidebar-menu-group-title ">People Management</li>

                <ul>
                    @perm('faculty.index')
                        <li>
                            <a class="{{ Route::is('designation.index') ? 'active' : '' }}"
                                href="{{ route('designation.index') }}">
                                <i class="ri-task-line"></i>
                                <span>Designation List</span>
                            </a>
                        </li>
                        <li>
                            <a class="{{ Route::is('faculty.index') ? 'active' : '' }}" href="{{ route('faculty.index') }}">
                                <i class="ri-user-2-line"></i>
                                <span>Faculty List</span>
                            </a>
                        </li>

                        <li>
                            <a class="{{ Route::is('staff.index') ? 'active' : '' }}" href="{{ route('staff.index') }}">
                                <i class="ri-group-line"></i>
                                <span>Officers & Staff List</span>
                            </a>
                        </li>
                    @endperm
                </ul>

            @endpermgroup

            {{-- mme Partners module start --}}
            @permgroup(['partners.index'])
                <li class="sidebar-menu-group-title">Partners Management</li>
                @permgroup(['partners.index'])
                    @perm('partners.index')
                        <li>
                            <a class="{{ Route::is('partners.index') ? 'active' : '' }}" href="{{ route('partners.index') }}">
                                <i class="ri-team-line"></i>
                                <span>Partners List</span>
                            </a>
                        </li>
                    @endperm
                @endpermgroup
            @endpermgroup

            {{-- notice --}}
            @permgroup(['notice.index'])
                <li class="sidebar-menu-group-title">Notice Board Management</li>
                @permgroup(['notice.index'])
                    @perm('notice.index')
                        <li>
                            <a class="{{ Route::is('notice.index') ? 'active' : '' }}" href="{{ route('notice.index') }}">
                                <i class="ri-notification-3-line"></i>
                                <span>Notice List</span>
                            </a>
                        </li>

                        <li>
                            <a class="{{ Route::is('noticeCategory.index') ? 'active' : '' }}"
                                href="{{ route('noticeCategory.index') }}">
                                <i class="ri-file-copy-2-line"></i>
                                <span>Notice Categories</span>
                            </a>
                        </li>
                    @endperm
                @endpermgroup
            @endpermgroup

            {{-- lab management module start --}}


            @permgroup(['lab.index'])
                <li class="sidebar-menu-group-title">Lab & Facilities Management</li>

                @perm('lab.index')
                    <li>
                        <a class="{{ Route::is('lab.index') ? 'active' : '' }}" href="{{ route('lab.index') }}">
                            <i class="ri-flask-line"></i>
                            <span>Lab & Facility List</span>
                        </a>
                    </li>
                @endperm

            @endpermgroup





            @permgroup(['banner.index'])
                <li class="sidebar-menu-group-title">Banner Management</li>

                @perm('banner.index')
                    <li>
                        <a class="{{ Route::is('banner.index') ? 'active' : '' }}" href="{{ route('banner.index') }}">
                            <i class="ri-window-line"></i>
                            <span>ALL Banner</span>
                        </a>
                    </li>
                @endperm

            @endpermgroup


            {{-- Gallery --}}
            @permgroup(['gallery.index'])
                <li class="sidebar-menu-group-title">Gallery Management</li>

                <li class=" dropdown ">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="solar:gallery-wide-linear" class="menu-icon"></iconify-icon>
                        <span>Gallery</span>
                    </a>
                    <ul class="sidebar-submenu">

                        @perm('gallery.index')
                            <li>
                                <a class="{{ Route::is('gallery.index') ? 'active' : '' }}"
                                    href="{{ route('gallery.index') }}">
                                    <iconify-icon icon="solar:gallery-wide-linear" class="menu-icon"></iconify-icon>
                                    <span>Gallery List</span>
                                </a>
                            </li>
                        @endperm

                        @perm('gallery.create')
                            <li>
                                <a class="{{ Route::is('gallery.create') ? 'active' : '' }}"
                                    href="{{ route('gallery.create') }}">
                                    <i class="ri-file-edit-line"></i>
                                    <span>Create Gallery</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>

            @endpermgroup

            {{-- News & Events --}}
            @permgroup(['news.index'])
                <li class="sidebar-menu-group-title">News & Events Management</li>

                @perm('news.index')
                    <li>
                        <a class="{{ Route::is('news.index') ? 'active' : '' }}" href="{{ route('news.index') }}">
                            <i class="ri-calendar-event-line"></i>
                            <span>News Events List</span>
                        </a>
                    </li>
                @endperm
                @perm('news.create')
                    <li>
                        <a class="{{ Route::is('news.create') ? 'active' : '' }}" href="{{ route('news.create') }}">
                            <i class="ri-file-edit-line"></i>
                            <span>Create News Events</span>
                        </a>
                    </li>
                @endperm

            @endpermgroup

            {{-- Industry Service --}}
            @permgroup(['downloadfile.index'])
                <li class="sidebar-menu-group-title">Industry Service</li>

                <li class=" dropdown ">
                    <a href="javascript:void(0)">
                       <i class="ri-settings-5-line"></i>


                        <span>Industry Service</span>
                    </a>

                    <ul class="sidebar-submenu">

                        @perm('industryService.index')
                            <li>
                                <a class="{{ Route::is('industryService.index') ? 'active' : '' }}"
                                    href="{{ route('industryService.index') }}">
                                   <i class="ri-briefcase-line"></i>
                                    <span>ALL Industry Services</span>
                                </a>
                            </li>
                            <li>
                                <a class="{{ Route::is('serviceGallery.index') ? 'active' : '' }}"
                                    href="{{ route('serviceGallery.index') }}">
                                  <i class="ri-folder-image-line"></i>
                                    <span>Service Gallery.</span>
                                </a>
                            </li>
                        @endperm
                    </ul>
                </li>

            @endpermgroup

            @permgroup(['downloadfile.index'])
                <li class="sidebar-menu-group-title">Downloads Management</li>

                @perm('downloadfile.index')
                    <li>
                        <a class="{{ Route::is('downloadfile.index') ? 'active' : '' }}"
                            href="{{ route('downloadfile.index') }}">
                            <i class="ri-download-cloud-2-line"></i>
                            <span>Download List</span>
                        </a>
                    </li>

                    <li>
                        <a class="{{ Route::is('downloadCategory.index') ? 'active' : '' }}"
                            href="{{ route('downloadCategory.index') }}">
                            <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                            <span>Download Category</span>
                        </a>
                    </li>
                @endperm

            @endpermgroup


            {{-- Contact --}}
            @permgroup(['settings.index'])
                <li class="sidebar-menu-group-title">Contact Management</li>


                 @perm('contact.index')
                    <li>
                        <a class="{{ Route::is('contact.index') ? 'active' : '' }}" href="{{ route('contact.index') }}">
                           <i class="ri-mail-line"></i>
                            <span>ALL Contacts</span>
                        </a>
                    </li>
                @endperm
            @endpermgroup




            @permgroup(['settings.index'])
                <li class="sidebar-menu-group-title">Settings Management</li>

                @perm('settings.index')
                    <li>
                        <a class="{{ Route::is('settings.index') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                            <i class="ri-settings-4-line"></i>
                            <span>Website Settings</span>
                        </a>
                    </li>
                @endperm

            @endpermgroup



            @permgroup(['usermanage.users', 'rbac.permissions', 'rbac.role'])
                <li class="sidebar-menu-group-title">User Management</li>
                @permgroup(['usermanage.users']) {{-- prefix ভিত্তিক হেডিং অটো-শো/হাইড --}}
                    {{-- @if (can_route('usermanage.users.index')) you can use this system if you want @prem and @if both system are work --}}

                    @perm('usermanage.users.index')
                        <li class="{{ Route::is('usermanage.users.index') ? 'active' : '' }}">
                            <a href="{{ route('usermanage.users.index') }}">
                                <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                                <span>Users</span>
                            </a>
                        </li>
                    @endperm
                @endpermgroup

                {{-- Role management menu --}}
                @permgroup(['rbac.role'])
                    <li class=" {{ Route::is('rbac.role.list') ? 'active' : '' }}">
                        <a href="{{ route('rbac.role.list') }}">
                            <i class="ri-user-settings-line text-xl me-14 d-flex w-auto"></i>
                            <span>Role</span>
                        </a>
                    </li>
                @endpermgroup

                {{-- Permission management menu --}}
                @permgroup(['rbac.permissions'])
                    @perm('rbac.permissions.index')
                        <li class=" {{ Route::is('rbac.permissions.index') ? 'active' : '' }}">
                            <a href="{{ route('rbac.permissions.index') }}">
                                <i class="ri-shield-keyhole-line me-1"></i>
                                <span>Permission</span>
                            </a>
                        </li>
                    @endperm
                @endpermgroup

                {{-- Firewall management menu --}}
                @permgroup(['security.firewall'])
                    @perm('security.firewall.index')
                        <li class="{{ Route::is('security.firewall.index') ? 'active' : '' }}">
                            <a href="{{ route('security.firewall.index') }}">
                                <i class="ri-fire-line me-1"></i>
                                <span>Firewall</span>
                            </a>

                        </li>
                    @endperm
                @endpermgroup


            @endpermgroup


        </ul>
    </div>
</aside>
