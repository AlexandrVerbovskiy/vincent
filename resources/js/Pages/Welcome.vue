<script setup>
import {Head, Link} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Head title="Welcome"/>

    <MainLayout
        :can-login="canLogin"
        :can-register="canRegister"
    >
        <div v-if="$page.props.auth.user">
        </div>
        <div v-else>

        </div>
    </MainLayout>
</template>

<style>

</style>
