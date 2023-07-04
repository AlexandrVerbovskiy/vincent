<script setup>
import {Link} from "@inertiajs/vue3";
import ProfileDropDown from "@/Pages/Profile/Nifty/ProfileDropDown.vue";
import myImage from '../images/auswaste_logo.png';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});
</script>

<template>
    <header class="header">
        <div class="header__inner">

            <!-- Brand -->
            <div class="header__brand">
                <div class="brand-wrap">

                    <!-- Brand logo -->
                    <Link
                        :href="route('home')"
                        class="brand-img stretched-lin"
                    >
                        <img :src="myImage" alt="Nifty Logo" class="img-logo">
                    </Link>
                    <!-- Brand title -->
<!--                    <div class="brand-title">Nifty</div>-->
                </div>
            </div>
            <!-- End - Brand -->

            <div class="header__content">

                <!-- Content Header - Left Side: -->
                <div class="header__content-start">
                    <!-- Navigation Toggler -->
                    <button type="button" class="nav-toggler header__btn btn btn-icon btn-sm ml-4" aria-label="Nav Toggler">
                        <span class="mdi mdi-menu header-icon "></span>
                    </button>
                </div>
                <!-- End - Content Header - Left Side -->

                <!-- Content Header - Right Side: -->
                <div class="header__content-end">
                    <div v-if="canLogin">
                        <div v-if="$page.props.auth.user" class="dropdown">
                           <ProfileDropDown></ProfileDropDown>
                        </div>

                        <div style="font-size: 17px" v-else>
                            <Link
                                :href="route('login')"
                                class="btn-link text-decoration-none menu-link"
                            >Login</Link>


                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="btn-link text-decoration-none menu-link"
                            >Register</Link>
                        </div>
                    </div>

<!--                    <div v-else class="header-icon">-->
<!--                        <Link-->
<!--                            :href="route('home')"-->
<!--                            class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500"-->
<!--                        >-->
<!--                            <span class="mdi mdi-home-circle"></span>-->
<!--                        </Link>-->
<!--                    </div>-->
                </div>
            </div>
        </div>
    </header>

    <div class="main-h flex flex-col sm:justify-center items-center sm:pt-0 bg-gray-100">
        <div
            class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg"
        >
            <slot />
        </div>
    </div>
</template>

<style scoped>

</style>
