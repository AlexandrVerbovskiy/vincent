<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import InputError from "@/Components/InputError.vue";
import Checkbox from "@/Components/Checkbox.vue";
import MainLayout from "@/Layouts/MainLayout.vue";

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const icons = {
    google: {
        icon: 'mdi-google',
        route: 'login.google',
    },
    facebook: {
        icon: 'mdi-facebook',
        route: 'facebook.login',
    },
};

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Create a New Account"/>

    <MainLayout
        :can-login="canLogin"
        :can-register="canRegister"
    >
        <div
            class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg"
        >
            <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
                {{ status }}
            </div>

            <div class="text-center">
                <h1 class="h3">Account Login</h1>
                <p>Sign In to your account</p>
            </div>

            <form @submit.prevent="submit">
                <div class="mb-3">
                    <input v-model="form.email" type="text" class="form-control" placeholder="Email" autofocus="">
                    <InputError class="mt-2" :message="form.errors.email"/>
                </div>

                <div class="mb-3">
                    <input v-model="form.password" type="password" class="form-control" placeholder="Password">
                    <InputError class="mt-2" :message="form.errors.password"/>
                </div>

                <div class="block mt-4">
                    <label class="flex items-center">
                        <Checkbox class="form-check-input" name="remember" v-model:checked="form.remember"/>
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                </div>

                <div class="d-grid mt-5">
                    <button class="btn btn-primary btn-lg" :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing">Sign In
                    </button>
                </div>
            </form>

            <div class="d-flex justify-content-between mt-4">
                <Link v-if="canResetPassword" :href="route('password.request')"> Forgot
                    password ? </Link>

                <Link :href="route('register')"> Create a new account </Link>
            </div>

            <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-3">
                <h5 class="m-0">Login with</h5>

                <div class="social-sing-in-links">
                    <v-btn
                        v-for="item in icons"
                        :key="item.icon"
                        :icon="item.icon"
                        variant="text"
                        :href="route(item.route)"
                    ></v-btn>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
