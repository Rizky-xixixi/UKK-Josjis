<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                                <i class="bx bx-menu bx-sm"></i>
                            </a>
                        </div>

                        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                            <ul class="navbar-nav flex-row align-items-center ms-auto">
                                <!-- Compact Notification -->
                                <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
                                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" 
                                       data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                       id="notificationDropdown">
                                        <i class="bx bx-bell bx-sm"></i>
                                        <span class="badge bg-danger rounded-pill badge-notifications" id="notificationBadge" style="display: none;">0</span>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end notification-dropdown p-0" id="notificationMenu">
                                        <li class="notification-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-semibold">Notifikasi Stok</span>
                                                <span class="badge bg-primary" id="notificationCount">0</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="notification-container">
                                                <div class="p-1" id="notificationList">
                                                    <div class="notification-loading">
                                                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                        <span class="text-muted ms-2">Memuat...</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="notification-pagination d-none" id="notificationPagination">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="pagination-info" id="paginationInfo"></div>
                                                <nav>
                                                    <ul class="pagination pagination-sm pagination-compact mb-0" id="paginationControls">
                                                    </ul>
                                                </nav>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                
                                <!-- User -->
                                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                        <div class="avatar avatar-online">
                                            <img src="{{ asset('assets/img/avatars/ino.webp') }}" alt class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0 me-3">
                                                        <div class="avatar avatar-online">
                                                            <img src="{{ asset('assets/img/avatars/ino.webp') }}" alt class="w-px-40 h-auto rounded-circle" />
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <span class="fw-semibold d-block">{{ Auth::user()->name ?? 'User' }}</span>
                                                        <small class="text-muted">{{ Auth::user()->role ?? 'User' }}</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                                <i class="bx bx-user me-2"></i>
                                                <span class="align-middle">My Profile</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="bx bx-cog me-2"></i>
                                                <span class="align-middle">Settings</span>
                                            </a>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>
                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <a class="dropdown-item" href="{{ route('logout') }}" 
                                                   onclick="event.preventDefault(); this.closest('form').submit();">
                                                    <i class="bx bx-power-off me-2"></i>
                                                    <span class="align-middle">Log Out</span>
                                                </a>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </nav>