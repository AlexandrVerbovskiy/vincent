<script setup>
import InputError from '@/Components/other/InputError.vue';
import {Head, Link, useForm} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import Checkbox from "@/Components/other/Checkbox.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";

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
                    <!--  Email -->
                    <UInput
                        class="col-sm-12"
                        v-model="form.email"
                        v-model:error="form.errors.email"
                        label="Email"
                    />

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
