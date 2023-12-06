<script setup>
import ProfileDropDown from "@/Pages/Navigation/Header/ProfileDropDown.vue";
import BrandLink from "@/Components/Nifty/Links/BrandLink.vue";
import HeaderNavLink from "@/Components/Nifty/Links/HeaderNavLink.vue";
import NiftyJsComponent from "@/nifty/NiftyJsComponent.vue";
import {Link} from '@inertiajs/vue3';
import AdminNavigationMenu from "@/Pages/Navigation/AdminNavigationMenu.vue";
import FleshMessage from "@/Components/Notification/FleshMessage.vue";
import MainNavigationTab from "@/Pages/Navigation/Main/MainNavigationTab.vue";
import NavigationMenu from "@/Pages/Navigation/NavigationMenu.vue";

defineProps({

});
</script>

<template>
    <FleshMessage></FleshMessage>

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
                                    <img src="/images/auswaste_logo_copy.png" alt="Nifty Logo" class="Nifty logo" width="40" height="40">
                                </Link>

                                <BrandLink/>
                            </div>
                        </div>

                        <!-- Brand title -->
                    </div>
                </div>
                <!-- End - Brand -->

                <div class="header__content">
                    <!-- Content Header - Left Side: -->
                    <div class="header__content-start">
<!--                        &lt;!&ndash; Navigation Toggler &ndash;&gt;-->
<!--                        <button type="button" class="nav-toggler header__btn btn btn-icon btn-sm ml-4"-->
<!--                                aria-label="Nav Toggler">-->
<!--                            <span class="mdi mdi-menu header-icon "></span>-->
<!--                        </button>-->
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
                <div class="mainnav__top-content scrollable-content pb-5">
                    <NavigationMenu :title="`TABLES`">
                        <MainNavigationTab
                            :title="`USERS`"
                            :link="'/admins/panel/users'"
                            :img="`mdi mdi-account-group`"
                        />
                    </NavigationMenu>
                </div>
            </div>
        </nav>
        <nav v-else ></nav>

        <div class="flex flex-col sm:pt-0 bg-gray-100 adaptive-width">
            <slot/>
        </div>
    </div>

    <NiftyJsComponent></NiftyJsComponent>
</template>

<style scoped>

</style>
