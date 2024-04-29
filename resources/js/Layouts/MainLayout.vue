<script setup>
import ProfileDropDown from "@/Pages/Navigation/Header/ProfileDropDown.vue";
import BrandLink from "@/Components/Nifty/Links/BrandLink.vue";
import HeaderNavLink from "@/Components/Nifty/Links/HeaderNavLink.vue";
import NavigationMenu from "@/Pages/Navigation/NavigationMenu.vue";
import {Link} from '@inertiajs/vue3';
import MainNavigationTab from "@/Pages/Navigation/Main/MainNavigationTab.vue";
import FleshMessage from "@/Components/Notification/FleshMessage.vue";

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
                                    <img src="/images/auswaste_logo_copy.png" alt="Nifty Logo" class="Nifty logo" width="40"
                                         height="40">
                                </Link>

                                <BrandLink/>
                            </div>
                        </div>

                        <!-- Brand title -->
                    </div>
                </div>
                <!-- End - Brand -->

                <div class="header__content">
                    <div class="header__content-start" >
                        <!-- Navigation Toggler -->

<!--                        <div v-if="$page.props.auth.user_approved">-->
<!--                            <button type="button" class="nav-toggler header__btn btn btn-icon btn-sm ml-4"-->
<!--                                    aria-label="Nav Toggler">-->
<!--                                <span class="mdi mdi-menu header-icon "></span>-->
<!--                            </button>-->
<!--                        </div>-->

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

        <nav v-if="$page.props.auth.user_approved" class="mainnav">
            <div class="mainnav__inner">
                <div class="mainnav__top-content scrollable-content pb-5">
                    <NavigationMenu :title="`PARTIES`">
                        <MainNavigationTab
                            :title="`EXPORT PARTIES`"
                            :link="'/parties'"
                            :img="`mdi mdi-application-export`"
                        />

                        <MainNavigationTab
                            :title="`PARTNERS`"
                            :link="'/partners'"
                            :img="`mdi mdi-handshake-outline`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`PRODUCTS`">
                        <MainNavigationTab
                            :title="`PRODUCT`"
                            :link="`/products`"
                            :img="`mdi mdi-package-variant-closed`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`LOGISTIC QUOTES`">
                        <MainNavigationTab
                            :title="`LAND TRANSPORT QUOTE`"
                            :link="'/land-transport-quote'"
                            :img="`mdi mdi-train-car-centerbeam-full`"
                        />

                        <MainNavigationTab
                            :title="`SHIPPING LINE QUOTE`"
                            :link="'/shipping-line-quotes'"
                            :img="`mdi mdi-ferry`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`ORDERS`">
                        <MainNavigationTab
                            :title="`SALES ORDERS`"
                            :link="'/sale-orders'"
                            :img="`mdi mdi-cash-plus`"
                        />

                        <MainNavigationTab
                            :title="`PURCHASE ORDERS`"
                            :link="'/purchase-orders'"
                            :img="`mdi mdi-cash-minus`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`SHIPMENTS/BOOKINGS`">
                        <MainNavigationTab
                            :title="`SHIPMENTS`"
                            :link="'/shipments'"
                            :img="`mdi mdi-truck-cargo-container`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`INVOICES`">
                        <MainNavigationTab
                            :title="`PROFORMA INVOICES`"
                            :link="'/proforma-invoices'"
                            :img="`mdi mdi-receipt-text-arrow-right`"
                        />

                        <MainNavigationTab
                            :title="`COMMERCIAL INVOICES`"
                            :link="'/commercial-invoices'"
                            :img="`mdi mdi-receipt-text-check`"
                        />
                    </NavigationMenu>

                    <NavigationMenu :title="`CERTIFICATES`">
                        <MainNavigationTab
                            :title="`NO RADIATION CERTIFICATE`"
                            :link="'/no-radiation-certificates'"
                            :img="`mdi mdi-radioactive-off`"
                        />

<!--                        <MainNavigationTab-->
<!--                            :title="`CERTIFICATE FOR BENEFICIARY`"-->
<!--                            :link="'/'"-->
<!--                            :img="`mdi mdi-account-file-text`"-->
<!--                        />-->

<!--                        <MainNavigationTab-->
<!--                            :title="`CERTIFICATE OF ORIGIN`"-->
<!--                            :link="'/'"-->
<!--                            :img="`mdi mdi-certificate-outline`"-->
<!--                        />-->

<!--                        <MainNavigationTab-->
<!--                            :title="`SANITATION CERTIFICATE`"-->
<!--                            :link="'/'"-->
<!--                            :img="`mdi mdi-lotion-plus-outline`"-->
<!--                        />-->

<!--                        <MainNavigationTab-->
<!--                            :title="`NO WOOD CERTIFICATE`"-->
<!--                            :link="'/'"-->
<!--                            :img="`mdi mdi-leaf-off`"-->
<!--                        />-->

<!--                        <MainNavigationTab-->
<!--                            :title="`CERTIFICATE OF MOISTURE`"-->
<!--                            :link="'/'"-->
<!--                            :img="`mdi mdi-water-plus`"-->
<!--                        />-->

<!--                        <MainNavigationTab-->
<!--                            :title="`SHIPPING LINE CERTIFICATE`"-->
<!--                            :link="'/'"-->
<!--                            :img="`mdi mdi-sail-boat`"-->
<!--                        />-->

<!--                        <MainNavigationTab-->
<!--                            :title="`CERTIFICATE OF QUANTITY AND QUALITY`"-->
<!--                            :link="'/'"-->
<!--                            :img="`mdi mdi-counter`"-->
<!--                        />-->
                    </NavigationMenu>

<!--                    <NavigationMenu :title="`ALLOCATIONS`">-->
<!--                        <li class="nav-item">-->
<!--                            <Link href="/" class="mininav-toggle nav-link">-->
<!--                                <span style="font-size: 25px" class="mdi mdi-table-large"></span>-->
<!--                                <span style="font-size: 16px" class="nav-label ms-1">ALLOCATION</span>-->
<!--                            </Link>-->
<!--                        </li>-->
<!--                    </NavigationMenu>-->
                </div>
            </div>
        </nav>
        <nav v-else></nav>

        <div class="flex flex-col sm:pt-0 bg-gray-100 adaptive-width">
            <slot/>
        </div>
    </div>
</template>

<style scoped>

</style>
