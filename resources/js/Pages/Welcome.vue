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
            <div class="status-msg" v-if="status">
                {{ status }}
                <br>
                <Link :href="route('home')" class="btn btn-primary" style="width: 75px">Ok</Link>
            </div>
        </div>

        <div v-else-if="$page.props.auth.user || user">
            <div style="" v-if="status" class="status-msg">
                {{ status }}
                <br>
                <Link :href="route('home')" class="btn btn-primary" style="width: 75px">Ok</Link>
            </div>

            <div v-else class="status-msg">
                <p>Your Account is not approved admins yet</p>
            </div>

        </div>
    </MainLayout>
</template>

<style>

</style>
