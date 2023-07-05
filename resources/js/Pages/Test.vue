<script setup>

import MainLayout from "@/Layouts/MainLayout.vue";
</script>

<template>
    <div id="root" class="root hd--expanded mn--min">

<!--        &lt;!&ndash; CONTENTS &ndash;&gt;-->
<!--        &lt;!&ndash; ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ &ndash;&gt;-->
<!--        <section id="content" class="content">-->
<!--            <div class="content__header content__boxed overlapping">-->
<!--                <div class="content__wrap">-->

<!--                    &lt;!&ndash; Page title and information &ndash;&gt;-->
<!--                    <h1 class="page-title mb-2">Dashboard</h1>-->
<!--                    <h2 class="h5">Welcome back to the Dashboard.</h2>-->
<!--                    <p>Scroll down to see quick links and overviews of your Server, To do list<br> Order status or get some Help using Nifty.</p>-->
<!--                    &lt;!&ndash; END : Page title and information &ndash;&gt;-->

<!--                </div>-->

<!--            </div>-->
<!--        </section>-->

        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <!-- END - CONTENTS -->

        <!-- HEADER -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <MainLayout
            :can-register="true"
            :can-login="true"
        ></MainLayout>
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <!-- END - HEADER -->

        <!-- MAIN NAVIGATION -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <nav id="mainnav-container" class="mainnav">
            <div class="mainnav__inner">

                <!-- Navigation menu -->
                <div class="mainnav__top-content scrollable-content pb-5">

                    <!-- Profile Widget -->
                    <div class="mainnav__profile mt-3 d-flex3">

                        <div class="mt-2 d-mn-max"></div>

                        <!-- Profile picture  -->
                        <div class="mininav-toggle text-center py-2 collapsed">
                            <img class="mainnav__avatar img-md rounded-circle border" src="" alt="Profile Picture">
                        </div>

                        <div class="mininav-content collapse d-mn-max" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 66px);" data-popper-placement="right-start">
                            <div class="d-grid">

                                <!-- User name and position -->
                                <button class="d-block btn shadow-none p-2" data-bs-toggle="collapse" data-bs-target="#usernav" aria-expanded="false" aria-controls="usernav">
                                    <span class="dropdown-toggle d-flex justify-content-center align-items-center">
                                        <h6 class="mb-0 me-3">Aaron Chavez</h6>
                                    </span>
                                    <small class="text-muted">Administrator</small>
                                </button>

                                <!-- Collapsed user menu -->
                                <div id="usernav" class="nav flex-column collapse">
                                    <a href="#" class="nav-link d-flex justify-content-between align-items-center">
                                        <span><i class="demo-pli-mail fs-5 me-2"></i><span class="ms-1">Messages</span></span>
                                        <span class="badge bg-danger rounded-pill">14</span>
                                    </a>
                                    <a href="#" class="nav-link">
                                        <i class="demo-pli-male fs-5 me-2"></i>
                                        <span class="ms-1">Profile</span>
                                    </a>
                                    <a href="#" class="nav-link">
                                        <i class="demo-pli-gear fs-5 me-2"></i>
                                        <span class="ms-1">Settings</span>
                                    </a>
                                    <a href="#" class="nav-link">
                                        <i class="demo-pli-computer-secure fs-5 me-2"></i>
                                        <span class="ms-1">Lock screen</span>
                                    </a>
                                    <a href="#" class="nav-link">
                                        <i class="demo-pli-unlock fs-5 me-2"></i>
                                        <span class="ms-1">Logout</span>
                                    </a>
                                </div>

                            </div>
                        </div>

                    </div>
                    <!-- End - Profile widget -->

                    <!-- Navigation Category -->
                    <div class="mainnav__categoriy py-3">
                        <h6 class="mainnav__caption mt-0 px-3 fw-bold">Navigation</h6>
                        <ul class="mainnav__menu nav flex-column">

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link active collapsed"><i class="demo-pli-home fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Dashboard</span>
                                </a>

                                <!-- Dashboard submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 130px);" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./index.html" class="nav-link active">Dashboard 1</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./dashboard-2.html" class="nav-link">Dashboard 2</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./dashboard-3.html" class="nav-link">Dashboard 3</a>
                                    </li>

                                </ul>
                                <!-- END : Dashboard submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-split-vertical-2 fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Layouts</span>
                                </a>

                                <!-- Layouts submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 168px);" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./layouts-mini-navigation.html" class="nav-link">Mini Navigation</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./layouts-push-navigation.html" class="nav-link">Push Navigation</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./layouts-slide-navigation.html" class="nav-link">Slide Navigation</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./layouts-reveal-navigation.html" class="nav-link">Reveal Navigation</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./layouts-stuck-sidebar.html" class="nav-link">Stuck Sidebar</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./layouts-pinned-sidebar.html" class="nav-link">Pinned Sidebar</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./layouts-unite-sidebar.html" class="nav-link">Unite Sidebar</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./layouts-sticky-header.html" class="nav-link">Sticky Header</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./layouts-sticky-navigation.html" class="nav-link">Sticky Navigation</a>
                                    </li>

                                </ul>
                                <!-- END : Layouts submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Regular menu link -->
                            <li class="nav-item">
                                <a href="./widgets.html" class="nav-link mininav-toggle collapsed"><i class="demo-pli-gear fs-5 me-2"></i>

                                    <span class="nav-label mininav-content ms-1" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 206px);" data-popper-placement="right-start">Widgets</span>
                                </a>
                            </li>
                            <!-- END : Regular menu link -->

                        </ul>
                    </div>
                    <!-- END : Navigation Category -->

                    <!-- Components Category -->
                    <div class="mainnav__categoriy py-3">
                        <h6 class="mainnav__caption mt-0 px-3 fw-bold">Components</h6>
                        <ul class="mainnav__menu nav flex-column">

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-boot-2 fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Ui Elements</span>
                                </a>

                                <!-- Ui Elements submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 276px);" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./ui-elements-buttons.html" class="nav-link">Buttons</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./ui-elements-cards.html" class="nav-link">Cards</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./ui-elements-dropdowns.html" class="nav-link">Dropdowns</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./ui-elements-typography.html" class="nav-link">Typography</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./ui-elements-list-group.html" class="nav-link">List Group</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./ui-elements-progress.html" class="nav-link">Progress</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./ui-elements-placeholders.html" class="nav-link d-flex align-items-center">Placeholders<span class="badge bg-danger ms-auto">NEW</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./ui-elements-tabs-and-accordions.html" class="nav-link">Tabs &amp; Accordions</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./ui-elements-components.html" class="nav-link">Components</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./ui-elements-tooltips-and-popover.html" class="nav-link">Tooltips &amp; Popover</a>
                                    </li>

                                </ul>
                                <!-- END : Ui Elements submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-pen-5 fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Forms</span>
                                </a>

                                <!-- Forms submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 314px);" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./forms-general.html" class="nav-link">General</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./forms-tags.html" class="nav-link">Tags</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./forms-date-time-picker.html" class="nav-link">Date Time Picker</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./forms-validation.html" class="nav-link">Validation</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./forms-wizard.html" class="nav-link">Wizard</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./forms-file-uploads.html" class="nav-link">File Uploads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./forms-text-editor.html" class="nav-link">Text Editor</a>
                                    </li>

                                </ul>
                                <!-- END : Forms submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-receipt-4 fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Tables</span>
                                </a>

                                <!-- Tables submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 351px);" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./tables-static-tables.html" class="nav-link">Static Tables</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./tables-gridjs.html" class="nav-link">Gridjs</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./tables-tabulator.html" class="nav-link">Tabulator</a>
                                    </li>

                                </ul>
                                <!-- END : Tables submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-bar-chart fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Charts</span>
                                </a>

                                <!-- Charts submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 389px);" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./charts-chartjs.html" class="nav-link">ChartJS</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./charts-chartscss.html" class="nav-link">ChartsCSS</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./charts-sparklines.html" class="nav-link">Sparklines</a>
                                    </li>

                                </ul>
                                <!-- END : Charts submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-repair fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Miscellaneous</span>
                                </a>

                                <!-- Miscellaneous submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 427px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./miscellaneous-timeline.html" class="nav-link">Timeline</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./miscellaneous-loader.css.html" class="nav-link">Loader.CSS</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./miscellaneous-spinkit.html" class="nav-link">Spinkit</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./miscellaneous-clipboard.html" class="nav-link">Clipboard</a>
                                    </li>

                                </ul>
                                <!-- END : Miscellaneous submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                        </ul>
                    </div>
                    <!-- END : Components Category -->

                    <!-- More Category -->
                    <div class="mainnav__categoriy py-3">
                        <h6 class="mainnav__caption mt-0 px-3 fw-bold">More</h6>
                        <ul class="mainnav__menu nav flex-column">

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-computer-secure fs-5 me-2"></i>
                                    <span class="nav-label ms-1">App Views</span>
                                </a>

                                <!-- App Views submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 497px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./app-views-file-manager.html" class="nav-link">File Manager</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./app-views-users.html" class="nav-link">Users</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./app-views-users-2.html" class="nav-link">Users 2</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./app-views-profile.html" class="nav-link">Profile</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./app-views-calendar.html" class="nav-link">Calendar</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./app-views-taskboard.html" class="nav-link">Taskboard</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./app-views-chat.html" class="nav-link">Chat</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./app-views-contact-us.html" class="nav-link">Contact Us</a>
                                    </li>

                                </ul>
                                <!-- END : App Views submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-speech-bubble-5 fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Blog Apps</span>
                                </a>

                                <!-- Blog Apps submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 535px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./blog-apps-blog.html" class="nav-link">Blog</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./blog-apps-blog-list.html" class="nav-link">Blog List</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./blog-apps-blog-list-2.html" class="nav-link">Blog List 2</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./blog-apps-blog-article.html" class="nav-link">Blog Article</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./blog-apps-manage-posts.html" class="nav-link">Manage Posts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./blog-apps-add-edit-posts.html" class="nav-link">Add Edit Posts</a>
                                    </li>

                                </ul>
                                <!-- END : Blog Apps submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-mail fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Email</span>
                                </a>

                                <!-- Email submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 573px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./email-inbox.html" class="nav-link">Inbox</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./email-view-message.html" class="nav-link">View Message</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./email-compose-message.html" class="nav-link">Compose Message</a>
                                    </li>

                                </ul>
                                <!-- END : Email submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-file-html fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Other Pages</span>
                                </a>

                                <!-- Other Pages submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 611px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./other-pages-blank-page.html" class="nav-link">Blank Page</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./other-pages-invoice.html" class="nav-link">Invoice</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./other-pages-search-results.html" class="nav-link">Search Results</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./other-pages-faq.html" class="nav-link">FAQ</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./other-pages-pricing-tables.html" class="nav-link">Pricing Tables</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./other-pages-error-404.html" class="nav-link">Error 404</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./other-pages-error-500.html" class="nav-link">Error 500</a>
                                    </li>

                                </ul>
                                <!-- END : Other Pages submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-window-2 fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Front Pages</span>
                                </a>

                                <!-- Front Pages submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 649px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./front-pages-error-404.html" class="nav-link">Error 404</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./front-pages-error-500.html" class="nav-link">Error 500</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./front-pages-maintenance.html" class="nav-link">Maintenance</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./front-pages-login.html" class="nav-link">Login</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./front-pages-register.html" class="nav-link">Register</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./front-pages-password-reminder.html" class="nav-link">Password Reminder</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./front-pages-lock-screen.html" class="nav-link">Lock Screen</a>
                                    </li>

                                </ul>
                                <!-- END : Front Pages submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-tactic fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Menu Levels</span>
                                </a>

                                <!-- Menu Levels submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 686px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="#" class="nav-link">Menu Link</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link">Menu Link</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link">Menu Link</a>
                                    </li>
                                    <li class="nav-item has-sub">
                                        <a href="#" class="mininav-toggle nav-link collapsed">Submenu</a>
                                        <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(2px, 0px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">Menu Link</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">Menu Link</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">Menu Link</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">Menu Link</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item has-sub">
                                        <a href="#" class="mininav-toggle nav-link collapsed">Submenu</a>
                                        <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(2px, 0px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">Menu Link</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">Menu Link</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">Menu Link</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#" class="nav-link">Menu Link</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                                <!-- END : Menu Levels submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                        </ul>
                    </div>
                    <!-- END : More Category -->

                    <!-- Extras Category -->
                    <div class="mainnav__categoriy py-3">
                        <h6 class="mainnav__caption mt-0 px-3 fw-bold">Extras</h6>
                        <ul class="mainnav__menu nav flex-column">

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-happy fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Icons Pack</span>
                                </a>

                                <!-- Icons Pack submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 756px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./icons-pack-ionicons.html" class="nav-link">Ionicons</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./icons-pack-themify-icons.html" class="nav-link">Themify Icons</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./icons-pack-flag-icon-css.html" class="nav-link">Flag Icon CSS</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./icons-pack-weather-icons.html" class="nav-link">Weather Icons</a>
                                    </li>

                                </ul>
                                <!-- END : Icons Pack submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                            <!-- Link with submenu -->
                            <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-medal-2 fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Premium Icons</span>
                                </a>

                                <!-- Premium Icons submenu list -->
                                <ul class="mininav-content nav collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 794px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                                    <li class="nav-item">
                                        <a href="./premium-icons-line-icons-pack.html" class="nav-link">Line Icons Pack</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="./premium-icons-solid-icons-pack.html" class="nav-link">Solid Icons Pack</a>
                                    </li>

                                </ul>
                                <!-- END : Premium Icons submenu list -->

                            </li>
                            <!-- END : Link with submenu -->

                        </ul>
                    </div>
                    <!-- END : Extras Category -->

                    <!-- Widget -->
                    <div class="mainnav__profile">

                        <!-- Widget buttton form small navigation -->
                        <div class="mininav-toggle text-center py-2 d-mn-min collapsed">
                            <i class="demo-pli-monitor-2"></i>
                        </div>

                        <div class="d-mn-max mt-5"></div>

                        <!-- Widget content -->
                        <div class="mininav-content collapse d-mn-max" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 848px);" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="right-start">
                            <h6 class="mainnav__caption px-3 fw-bold">Server Status</h6>
                            <ul class="list-group list-group-borderless">
                                <li class="list-group-item text-reset">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <p class="mb-2 me-auto">CPU Usage</p>
                                        <span class="badge bg-info rounded">35%</span>
                                    </div>
                                    <div class="progress progress-md">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: 35%" aria-label="CPU Progress" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </li>
                                <li class="list-group-item text-reset">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <p class="mb-2 me-auto">Bandwidth</p>
                                        <span class="badge bg-warning rounded">73%</span>
                                    </div>
                                    <div class="progress progress-md">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 73%" aria-label="Bandwidth Progress" aria-valuenow="73" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </li>
                            </ul>
                            <div class="d-grid px-3 mt-3">
                                <a href="#" class="btn btn-sm btn-success">View Details</a>
                            </div>
                        </div>
                    </div>
                    <!-- End - Profile widget -->

                </div>
                <!-- End - Navigation menu -->

                <!-- Bottom navigation menu -->
                <div class="mainnav__bottom-content border-top pb-2">
                    <ul id="mainnav" class="mainnav__menu nav flex-column">
                        <li class="nav-item has-sub">
                            <a href="#" class="nav-link mininav-toggle collapsed" aria-expanded="false">
                                <i class="demo-pli-unlock fs-5 me-2"></i>
                                <span class="nav-label ms-1">Logout</span>
                            </a>
                            <ul class="mininav-content nav flex-column collapse" style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 381px);" data-popper-placement="right-start">
                                <li class="nav-item">
                                    <a href="#" class="nav-link">This device only</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">All Devices</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Lock screen</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <!-- End - Bottom navigation menu -->

            </div>
        </nav>
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <!-- END - MAIN NAVIGATION -->
    </div>
</template>

<style scoped>

</style>
