<script setup>
import {Head, Link, useForm, usePage} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";

defineProps({
    status: {
        type: String,
    },
    roles: {
        type: Object,
    }
});


const { props } = usePage();

const form = useForm({
    role_id: null,
    first_name: null,
    last_name: null,
    email: null,
    password: null,
    password_confirmation: null,
});

const icons = {
    google: {
        icon: 'mdi-google',
        route: 'login.google',
    },
};

const submit = () => {
    form.post(route('register'), {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <Head title="Register"/>

    <MainLayout>
        <div class="custom-center">
            <div
                class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg"
            >
                <div class="text-center">
                    <h1 class="h3">Create a New Account</h1>
                </div>

                <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
                    {{ status }}
                </div>

                <form @submit.prevent="submit">
                    <div class="d-inline-flex row g-3 mb-4 mt-4" style="color: #373c43;">
                        <!--  First Name -->
                        <UInput
                            class="col-sm-6"
                            label="First Name"
                            v-model="form.first_name"
                            v-model:error="form.errors.first_name"
                        />

                        <!--  First Name -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.last_name"
                            v-model:error="form.errors.last_name"
                            label="Last Name"
                        />

                        <!--  Email -->
                        <UInput
                            class="col-sm-12"
                            type="email"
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

                        <!--  Confirm Password -->
                        <UInput
                            class="col-sm-12"
                            type="password"
                            v-model="form.password_confirmation"
                            v-model:error="form.errors.password_confirmation"
                            label="Confirm Password"
                        />

                        <!--  Choose your role -->
                        <UAutocomplete
                            :items="roles"
                            item-title="title"
                            item-value="id"
                            v-model="form.role_id"
                            v-model:error="form.errors.role_id"
                            label="Choose your role"
                        />
                    </div>

                    <div class="d-grid mt-5">
                        <button class="btn btn-primary btn-lg" :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing">Register
                        </button>
                    </div>

                    <div class="d-flex justify-content-between mt-10">
                        <h5 class="m-0">Already have an account ?</h5>

                        <Link :href="route('login')"> Sign In</Link>
                    </div>

                    <div class="d-flex align-items-center justify-content-between border-top mt-3">
                        <h5 class="m-0">Sign Up with</h5>

                        <!-- Social media buttons -->
                        <div class="social-sing-in-links">
                            <v-btn
                                style="text-decoration: none"
                                v-for="item in icons"
                                :key="item.icon"
                                :icon="item.icon"
                                variant="text"
                                :href="route(item.route)"
                            ></v-btn>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </MainLayout>
</template>
