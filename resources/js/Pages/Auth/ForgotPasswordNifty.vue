<script setup>
import InputError from '@/Components/other/InputError.vue';
import {Head, Link, useForm} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import Checkbox from "@/Components/other/Checkbox.vue";

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <Head title="Forgot Password" />

    <MainLayout>
        <div class="custom-center">
            <div
                class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg"
            >
                <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
                    {{ status }}
                </div>

                <div class="text-center">
                    <h1 class="h3">Forgot password</h1>
                    <p>Enter your email address to recover your password.</p>
                </div>

                <form @submit.prevent="submit">
                    <div class="mb-3">
                        <input v-model="form.email" type="email" class="form-control" placeholder="Email" autofocus="">
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div class="d-grid mt-5">
                        <button class="btn btn-warning btn-lg" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">Reset Password</button>
                    </div>

                </form>

                <div class="text-center mt-3">
                    <Link :href="route('login')"> Back to login </Link>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
