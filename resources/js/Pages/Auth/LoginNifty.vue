<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import InputError from "@/Components/other/InputError.vue";
import Checkbox from "@/Components/other/Checkbox.vue";
import MainLayout from "@/Layouts/MainLayout.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";

defineProps({
    status: {
        type: String,
    },
});

const icons = {
    google: {
        icon: 'mdi-google',
        route: 'login.google',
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
    <Head title="Login"/>

    <MainLayout>
        <div class="custom-center">
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                <div class="text-center">
                    <h1 class="h3">Account Login</h1>
                    <p>ADA (Auswaste Digital Assistant)</p>
                </div>

                <div v-if="status" class="mb-4 font-medium text-sm text-red-600">
                    {{ status }}
                </div>

                <form @submit.prevent="submit">
                    <!-- Email -->
                    <UInput
                        v-model="form.email"
                        v-model:error="form.errors.email"
                        label="Email"
                    />

                    <!--  Password -->
                    <UInput
                        class="col-sm-12"
                        type="password"
                        v-model="form.password"
                        v-model:error="form.errors.password"
                        label="Password"
                    />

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
                    <Link v-if="$page.props.ability.canResetPassword" :href="route('password.request')"> Forgot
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
        </div>
    </MainLayout>
</template>
