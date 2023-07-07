<script setup>
import {Head, Link} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import {onMounted, ref} from "vue";
import { usePage } from '@inertiajs/vue3';

defineProps({
    laravelVersion: {
        type: String,
    },
    phpVersion: {
        type: String,
    },
    status:{
        type: String
    },
    user:{
        type: Object
    }
});

const page = usePage();

// console.log(page.props.auth.user_approved)
</script>

<template>
    <Head title="Welcome"/>

    <MainLayout>
        <div v-if="$page.props.auth.user_approved">
            <div style="font-size: 55px" v-if="status">
                {{ status }}
                <br>
                <Link :href="route('home')">Ok</Link>
            </div>
        </div>

        <div v-else-if="$page.props.auth.user || user">
            <div style="font-size: 55px" v-if="status">
                {{ status }}
                <br>
                <Link :href="route('home')">Ok</Link>
            </div>


            <div v-else-if="!$page.props.auth.user.email_verified_at" style="font-size: 55px">
                <p>Your email is not verified yet</p>
            </div>

            <div v-else style="font-size: 55px">
                <p>Your Account is not approved admins yet</p>
            </div>
        </div>
    </MainLayout>
</template>

<style>

</style>
