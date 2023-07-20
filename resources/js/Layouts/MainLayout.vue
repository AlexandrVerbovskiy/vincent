<script setup>
import ProfileDropDown from "@/Pages/Navigation/Header/ProfileDropDown.vue";
import BrandLink from "@/Components/Nifty/Links/BrandLink.vue";
import HeaderNavLink from "@/Components/Nifty/Links/HeaderNavLink.vue";
import NavigationMenu from "@/Pages/Navigation/NavigationMenu.vue";
import NiftyJsComponent from "@/nifty/NiftyJsComponent.vue";
import {Head, Link} from '@inertiajs/vue3';
import LogoutButton from "@/Components/Buttons/LogoutButton.vue";
import MainNavigationTab from "@/Pages/Navigation/Main/MainNavigationTab.vue";
import {ref} from "vue";
import FleshMessage from "@/Components/Notification/FleshMessage.vue";

const EXPORT_PARTIES = [
    {
        title: 'PARTY as template',
        link: '/party',
    },
    {
        title: 'BUYER',
        link: '/',
    },
    {
        title: 'CONSIGNEES',
        link: '/',
    },
    {
        title: 'NOTIFY PARTIES',
        link: '/',
    },
    {
        title: 'EXPORTERS',
        link: '/',
    },
];

const PARTNERS = [
    {
        title: 'PARTNER as template',
        link: '/',
    },
    {
        title: 'SUPPLIERS',
        link: '/',
    },
    {
        title: 'SHIPPING LINES',
        link: '/',
    },
];

const PRODUCTS = [
    {
        title: 'PRODUCT',
        link: '/',
    }
];

const LAND_TRANSPORT_QUOTES = [
    {
        title: 'LAND TRANSPORT QUOTE',
        link: '/',
    },
];

const SHIPPING_LINES = [
    {
        title: 'SHIPPING LINE',
        link: '/',
    },
];

const SALES_ORDERS = [
    {
        title: 'SALES ORDER',
        link: '/',
    },
];

const PURCAHSE_ORDERS = [
    {
        title: 'SALES ORDER',
        link: '/',
    },
];

const SHIPMENTS = [
    {
        title: 'PRODUCT',
        link: '/',
    },
];


const tabs = [
    {
        title: 'PRODUCTS',
        link: '/',
    },
    {
        title: 'LOGISTIC QUOTES',
        link: '/',
    },
    {
        title: 'ORDERS',
        link: '/',
    },
    {
        title: 'ALLOCATIONS',
        link: '/',
    },
    {
        title: 'SHIPMENTS/BOOKING',
        link: '/',
    },
    {
        title: 'DOCUMENTATION',
        link: '/',
    },
    {
        title: 'FOREX',
        link: '/',
    },
    {
        title: 'ACOUNTING',
        link: '/',
    },
    {
        title: 'CLAIMS',
        link: '/',
    },
];

defineProps({});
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
                                    <img src="../images/logo.svg" alt="Nifty Logo" class="Nifty logo" width="40"
                                         height="40">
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
                <div class="mainnav__top-content scrollable-content pb-5">
                    <NavigationMenu :title="`PARTIES`">
                        <MainNavigationTab
                            :title="`EXPORT PARTIES`"
                            :tabs="EXPORT_PARTIES"
                            :img="`mdi mdi-application-export`"
                        />

                        <MainNavigationTab
                            :title="`PARTNERS`"
                            :tabs="PARTNERS"
                            :img="`mdi mdi-handshake-outline`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`PRODUCTS`">
                        <MainNavigationTab
                            :title="`PRODUCTS`"
                            :tabs="PRODUCTS"
                            :img="`mdi mdi-package-variant-closed`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`LOGISTIC QUOTES`">
                        <MainNavigationTab
                            :title="`LAND TRANSPORT QUOTES`"
                            :tabs="LAND_TRANSPORT_QUOTES"
                            :img="`mdi mdi-train-car-centerbeam-full`"
                        />

                        <MainNavigationTab
                            :title="`SHIPPING LINES`"
                            :tabs="SHIPPING_LINES"
                            :img="`mdi mdi-ferry`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`ORDERS`">
                        <MainNavigationTab
                            :title="`SALES ORDERS`"
                            :tabs="SALES_ORDERS"
                            :img="`mdi mdi-cash-plus`"
                        />

                        <MainNavigationTab
                            :title="`PURCAHSE ORDERS`"
                            :tabs="PURCAHSE_ORDERS"
                            :img="`mdi mdi-cash-minus`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`SHIPMENTS/BOOKINGS`">
                        <MainNavigationTab
                            :title="`SHIPMENTS`"
                            :tabs="SHIPMENTS"
                            :img="`mdi mdi-truck-cargo-container`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`ALLOCATIONS`">
                        <li class="nav-item">
                            <Link href="/" class="mininav-toggle nav-link">
                                <span style="font-size: 25px" class="mdi mdi-table-large"></span>
                                <span style="font-size: 16px" class="nav-label ms-1">ALLOCATION</span>
                            </Link>
                        </li>
                    </NavigationMenu>
                </div>
            </div>
        </nav>
        <nav v-else></nav>

<!--        <div class="main-h flex flex-col items-center sm:pt-0 bg-gray-100 sm:justify-center">-->
        <div class="main-h flex flex-col items-center sm:pt-0 bg-gray-100">
            <slot/>
        </div>
    </div>

    <NiftyJsComponent></NiftyJsComponent>
</template>

<style scoped>

</style>
