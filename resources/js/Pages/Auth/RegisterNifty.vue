<script setup>
import InputError from '@/Components/other/InputError.vue';
import {Head, Link, router, useForm, usePage} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import {onMounted} from "vue";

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
    role_id: '',
    first_name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const icons = {
    google: {
        icon: 'mdi-google',
        route: 'login.google',
    },
};

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

onMounted(() => {

});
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
                    <div class="w-md-400px d-inline-flex row g-3 mb-4">
                        <div class="col-sm-6">
                            <input v-model="form.first_name" type="text" class="form-control" placeholder="First name"
                                   aria-label="First name" autofocus="">
                            <InputError class="mt-2" :message="form.errors.first_name"/>
                        </div>
                        <div class="col-sm-6">
                            <input v-model="form.last_name" type="text" class="form-control" placeholder="Last name"
                                   aria-label="Last name">
                            <InputError class="mt-2" :message="form.errors.last_name"/>
                        </div>
                        <div class="col-12">
                            <input v-model="form.email" type="email" class="form-control" placeholder="Email"
                                   aria-label="Email">
                            <InputError class="mt-2" :message="form.errors.email"/>
                        </div>
                        <div class="col-sm-6">
                            <input v-model="form.password" type="password" class="form-control" placeholder="Password"
                                   aria-label="Password">
                            <InputError class="mt-2" :message="form.errors.password"/>
                        </div>
                        <div class="col-sm-6">
                            <input v-model="form.password_confirmation" type="password" class="form-control"
                                   placeholder="Confirm Password" aria-label="Confirm Password">
                            <InputError class="mt-2" :message="form.errors.password_confirmation"/>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-floating mb-3">
                                <select v-model="form.role_id" class="form-select" id="floatingSelect" aria-label="Floating label select example">
                                    <!--                                <option value="" selected > none </option>-->
                                    <option v-for="role in roles" :value="role.id" >{{ role.title }}</option>
                                </select>
                                <label for="floatingSelect">Choose your role</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-5">
                        <button class="btn btn-primary btn-lg" :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing">Register
                        </button>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        Already have an account ?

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
