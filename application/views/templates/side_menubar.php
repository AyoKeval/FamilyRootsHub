<nav class="navbar navbar-vertical navbar-expand-lg" style="display:none;">
    <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
        <!-- scrollbar removed-->
        <div class="navbar-vertical-content">
            <ul class="navbar-nav flex-column" id="navbarVerticalNav">
                <li class="nav-item">
                    <div class="nav-item-wrapper">
                        <a class="nav-link label-1" href="dashboard" role="button" data-bs-toggle="" aria-expanded="false">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span data-feather="pie-chart"></span>
                                </span>
                                <span class="nav-link-text-wrapper">
                                    <span class="nav-link-text">Dashboard</span>
                                </span>
                            </div>
                        </a>
                    </div><!-- parent pages-->
                </li>
                <!-- new pages -->
                <li class="nav-item">
                    <!-- parent pages-->
                    <div class="nav-item-wrapper">
                        <a class="nav-link dropdown-indicator label-1" href="#nv-branches" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="nv-branches">
                            <div class="d-flex align-items-center">
                                <div class="dropdown-indicator-icon-wrapper">
                                    <span class="fas fa-caret-right dropdown-indicator-icon"></span>
                                </div>
                                <span class="nav-link-icon">
                                    <span data-feather="users"></span>
                                </span>
                                <span class="nav-link-text">Branches</span>
                            </div>
                        </a>
                        <div class="parent-wrapper label-1">
                            <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-branches">
                                <li class="collapsed-nav-item-title d-none">Branches</li>
                                <li class="nav-item">
                                    <a class="nav-link" href="branch">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text">List</span>
                                        </div>
                                    </a><!-- more inner pages-->
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>
                <li class="nav-item d-none">
                    <!-- parent pages-->
                    <div class="nav-item-wrapper">
                        <a class="nav-link dropdown-indicator label-1" href="#nv-members" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="nv-members">
                            <div class="d-flex align-items-center">
                                <div class="dropdown-indicator-icon-wrapper">
                                    <span class="fas fa-caret-right dropdown-indicator-icon"></span>
                                </div>
                                <span class="nav-link-icon">
                                    <span data-feather="users"></span>
                                </span>
                                <span class="nav-link-text">Members</span>
                            </div>
                        </a>
                        <div class="parent-wrapper label-1">
                            <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-members">
                                <li class="collapsed-nav-item-title d-none">Members</li>
                                <li class="nav-item">
                                    <a class="nav-link" href="member">
                                        <div class="d-flex align-items-center">
                                            <span class="nav-link-text">List</span>
                                        </div>
                                    </a><!-- more inner pages-->
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>
                <li class="nav-item d-none">
                    <a class="nav-link dropdown-indicator" href="#family-members-level" data-bs-toggle="collapse" aria-expanded="false" aria-controls="family-members-level">
                        <div class="d-flex align-items-center">
                            <div class="dropdown-indicator-icon-wrapper">
                                <span class="fas fa-caret-right dropdown-indicator-icon"></span>
                            </div>
                            <span class="nav-link-icon">
                                <span data-feather="pie-chart"></span>
                            </span>
                            <span class="nav-link-text-wrapper">
                                <span class="nav-link-text">Members</span>
                            </span>
                        </div>
                    </a>
                    <div class="parent-wrapper">
                        <ul class="nav collapse parent" id="family-members-level">
                            <li class="nav-item">
                                <a class="nav-link" href="member">
                                    <div class="d-flex align-items-center"><span class="nav-link-text">List</span></div>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="member/add">
                                    <div class="d-flex align-items-center"><span class="nav-link-text">Add</span></div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item d-none">
                    <!-- label-->
                    <p class="navbar-vertical-label">Modules</p>
                    <hr class="navbar-vertical-line" />
                    <div class="nav-item-wrapper">
                        <a class="nav-link label-1" href="" role="button" data-bs-toggle="" aria-expanded="false">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon">
                                    <span data-feather="server"></span>
                                </span>
                                <span class="nav-link-text-wrapper">
                                    <span class="nav-link-text">Signal Level</span>
                                </span>
                            </div>
                        </a>
                    </div><!-- parent pages-->
                    <div class="nav-item-wrapper"><a class="nav-link dropdown-indicator label-1" href="starter.html#nv-multi-level" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-multi-level">
                            <div class="d-flex align-items-center">
                                <div class="dropdown-indicator-icon-wrapper"><span class="fas fa-caret-right dropdown-indicator-icon"></span></div><span class="nav-link-icon"><span data-feather="layers"></span></span><span class="nav-link-text">Multi level 2</span>
                            </div>
                        </a>
                        <div class="parent-wrapper label-1">
                            <ul class="nav collapse parent" data-bs-parent="#navbarVerticalCollapse" id="nv-multi-level">
                                <li class="collapsed-nav-item-title d-none">Multi level 3</li>
                                <li class="nav-item"><a class="nav-link dropdown-indicator" href="starter.html#nv-level-two" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-level-two">
                                        <div class="d-flex align-items-center">
                                            <div class="dropdown-indicator-icon-wrapper"><span class="fas fa-caret-right dropdown-indicator-icon"></span></div><span class="nav-link-text">Level two</span>
                                        </div>
                                    </a>
                                    <div class="parent-wrapper">
                                        <ul class="nav collapse parent" data-bs-parent="#multi-level" id="nv-level-two">
                                            <li class="nav-item"><a class="nav-link" href="">
                                                    <div class="d-flex align-items-center"><span class="nav-link-text">Item 1</span></div>
                                                </a>
                                            </li>
                                            <li class="nav-item"><a class="nav-link" href="">
                                                    <div class="d-flex align-items-center"><span class="nav-link-text">Item 2</span></div>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item"><a class="nav-link dropdown-indicator" href="starter.html#nv-level-three" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-level-three">
                                        <div class="d-flex align-items-center">
                                            <div class="dropdown-indicator-icon-wrapper"><span class="fas fa-caret-right dropdown-indicator-icon"></span></div><span class="nav-link-text">Level three</span>
                                        </div>
                                    </a>
                                    <div class="parent-wrapper">
                                        <ul class="nav collapse parent" data-bs-parent="#multi-level" id="nv-level-three">
                                            <li class="nav-item"><a class="nav-link" href="">
                                                    <div class="d-flex align-items-center"><span class="nav-link-text">Item 3</span></div>
                                                </a>
                                            </li>
                                            <li class="nav-item"><a class="nav-link dropdown-indicator" href="starter.html#nv-item-4" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-item-4">
                                                    <div class="d-flex align-items-center">
                                                        <div class="dropdown-indicator-icon-wrapper"><span class="fas fa-caret-right dropdown-indicator-icon"></span></div><span class="nav-link-text">Item 4</span>
                                                    </div>
                                                </a>
                                                <div class="parent-wrapper">
                                                    <ul class="nav collapse parent" data-bs-parent="#level-three" id="nv-item-4">
                                                        <li class="nav-item"><a class="nav-link" href="">
                                                                <div class="d-flex align-items-center"><span class="nav-link-text">Item 5</span></div>
                                                            </a>
                                                        </li>
                                                        <li class="nav-item"><a class="nav-link" href="">
                                                                <div class="d-flex align-items-center"><span class="nav-link-text">Item 6</span></div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item"><a class="nav-link dropdown-indicator" href="starter.html#nv-level-four" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-level-four">
                                        <div class="d-flex align-items-center">
                                            <div class="dropdown-indicator-icon-wrapper"><span class="fas fa-caret-right dropdown-indicator-icon"></span></div><span class="nav-link-text">Level four</span>
                                        </div>
                                    </a>
                                    <div class="parent-wrapper">
                                        <ul class="nav collapse parent" data-bs-parent="#multi-level" id="nv-level-four">
                                            <li class="nav-item"><a class="nav-link" href="">
                                                    <div class="d-flex align-items-center"><span class="nav-link-text">Item 6</span></div>
                                                </a>
                                            </li>
                                            <li class="nav-item"><a class="nav-link dropdown-indicator" href="starter.html#nv-item-7" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-item-7">
                                                    <div class="d-flex align-items-center">
                                                        <div class="dropdown-indicator-icon-wrapper"><span class="fas fa-caret-right dropdown-indicator-icon"></span></div><span class="nav-link-text">Item 7</span>
                                                    </div>
                                                </a>
                                                <div class="parent-wrapper">
                                                    <ul class="nav collapse parent" data-bs-parent="#level-four" id="nv-item-7">
                                                        <li class="nav-item"><a class="nav-link" href="">
                                                                <div class="d-flex align-items-center"><span class="nav-link-text">Item 8</span></div>
                                                            </a>
                                                        </li>
                                                        <li class="nav-item"><a class="nav-link dropdown-indicator" href="starter.html#nv-item-9" data-bs-toggle="collapse" aria-expanded="false" aria-controls="nv-item-9">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="dropdown-indicator-icon-wrapper"><span class="fas fa-caret-right dropdown-indicator-icon"></span></div><span class="nav-link-text">Item 9</span>
                                                                </div>
                                                            </a>
                                                            <div class="parent-wrapper">
                                                                <ul class="nav collapse parent" data-bs-parent="#item-7" id="nv-item-9">
                                                                    <li class="nav-item"><a class="nav-link" href="">
                                                                            <div class="d-flex align-items-center"><span class="nav-link-text">Item 10</span></div>
                                                                        </a>
                                                                    </li>
                                                                    <li class="nav-item"><a class="nav-link" href="">
                                                                            <div class="d-flex align-items-center"><span class="nav-link-text">Item 11</span></div>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <div class="navbar-vertical-footer"><button class="btn navbar-vertical-toggle border-0 fw-semibold w-100 white-space-nowrap d-flex align-items-center"><span class="uil uil-left-arrow-to-left fs-8"></span><span class="uil uil-arrow-from-right fs-8"></span><span class="navbar-vertical-footer-text ms-2">Collapsed View</span></button></div>
</nav>