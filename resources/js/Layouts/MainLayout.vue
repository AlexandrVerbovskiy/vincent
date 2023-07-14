<script setup>
import ProfileDropDown from "@/Pages/Navigation/Header/ProfileDropDown.vue";
import BrandLink from "@/Components/Nifty/Links/BrandLink.vue";
import HeaderNavLink from "@/Components/Nifty/Links/HeaderNavLink.vue";
import NavigationMenu from "@/Pages/Navigation/NavigationMenu.vue";
import NiftyJsComponent from "@/nifty/NiftyJsComponent.vue";
import {Head, Link} from '@inertiajs/vue3';
import LogoutButton from "@/Components/Buttons/LogoutButton.vue";

defineProps({

});
</script>

<template>
    <div id="root" class="root hd--expanded mn--max">
        <header class="header">
            <div class="header__inner">
                <!-- Brand -->
                <div class="header__brand">
                    <div class="brand-wrap">

                        <!-- Brand logo -->
                        <div class="header__brand">
                            <div class="brand-wrap">
                                <Link :href="route('home')" class="brand-img stretched-link">
                                    <img src="../images/logo.svg" alt="Nifty Logo" class="Nifty logo" width="40" height="40">
                                </Link>

                                <BrandLink :title="`AusWaste`"></BrandLink>
                            </div>
                        </div>

                        <!-- Brand title -->
                    </div>
                </div>
                <!-- End - Brand -->

                <div class="header__content">
                    <!-- Content Header - Left Side: -->
                    <div class="header__content-start">
                        <!-- Navigation Toggler -->
                        <div v-if="$page.props.auth.user_approved">
                            <button type="button" class="nav-toggler header__btn btn btn-icon btn-sm ml-4"
                                    aria-label="Nav Toggler">
                                <span class="mdi mdi-menu header-icon "></span>
                            </button>
                        </div>

                    </div>
                    <!-- End - Content Header - Left Side -->

                    <!-- Content Header - Right Side: -->
                    <div class="header__content-end">
                        <div v-if="$page.props.auth.user" class="dropdown">
                            <ProfileDropDown/>
                        </div>

                        <div v-else style="font-size: 17px">
                            <HeaderNavLink :title="`Login`" :route-name="`login`"></HeaderNavLink>
                            <HeaderNavLink :title="`Register`" :route-name="`register`"></HeaderNavLink>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <nav v-if="$page.props.auth.user_approved" id="mainnav-container" class="mainnav">
            <div class="mainnav__inner">

                <NavigationMenu></NavigationMenu>
                <!-- Bottom navigation menu -->
<!--                <div class="mainnav__bottom-content border-top pb-2">-->
<!--                    <ul id="mainnav" class="mainnav__menu nav flex-column">-->
<!--                        <li class="nav-item has-sub">-->

<!--                            <div class="nav-link mininav-toggle collapsed" aria-expanded="false">-->
<!--                                <i class="demo-pli-unlock fs-5 me-2"></i>-->
<!--                                <span class="nav-label ms-1">Logout</span>-->
<!--                            </div>-->
<!--                            <ul class="mininav-content nav flex-column collapse"-->
<!--                                style="position: fixed; inset: 0px auto auto 0px; margin: 0px; transform: translate(50px, 381px);"-->
<!--                                data-popper-placement="right-start">-->
<!--                                <li class="nav-item">-->
<!--                                    <a href="#" class="nav-link">This device only</a>-->
<!--                                </li>-->
<!--                                <li class="nav-item">-->
<!--                                    <a href="#" class="nav-link">All Devices</a>-->
<!--                                </li>-->
<!--                                <li class="nav-item">-->
<!--                                    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Lock-->
<!--                                        screen</a>-->
<!--                                </li>-->
<!--                            </ul>-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </div>-->
                <!-- End - Bottom navigation menu -->

            </div>
        </nav>
        <nav v-else ></nav>

        <div class="main-h flex flex-col sm:justify-center items-center sm:pt-0 bg-gray-100">
            <slot/>
        </div>
    </div>

    <NiftyJsComponent></NiftyJsComponent>
</template>

<style scoped>

</style>
