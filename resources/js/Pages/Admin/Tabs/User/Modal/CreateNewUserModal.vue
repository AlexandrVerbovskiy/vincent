<script setup>
import {inject, ref} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm, usePage} from "@inertiajs/vue3";

const loadFromServer = inject("loadFromServer");

defineProps({
    status: {
        type: String,
    },
    roles: {
        type: Object,
    }
});

const dialog = ref(false);

const {props} = usePage();

const form = useForm({
    role_id: '',
    first_name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
});
const submit = () => {
    form.post(route('admin.create.user'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
        onSuccess: () => {
            form.reset();
            dialog.value = false;
            loadFromServer();
        }
    });
};
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="auto"
    >
        <template v-slot:activator="{ props }">
            <button v-bind="props" style="margin: 25px 25px 10px 0px;"
                    class="btn btn-primary hstack gap-2 align-self-center">
                <i class="demo-psi-add fs-5"></i>
                <span class="vr"></span>
                Add New User
            </button>
        </template>

        <form @submit.prevent="submit">
            <v-card>
                <div class="modal-create-user">
                    <h1> Add New User</h1>
                    <v-btn
                        style="font-size: 35px"
                        class="mdi mdi-close"
                        variant="text"
                        @click="dialog = false"
                    ></v-btn>
                </div>
                <v-card-text>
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
                                <select v-model="form.role_id" class="form-select" id="floatingSelect"
                                        aria-label="Floating label select example">
                                    <option v-for="role in roles" :value="role.id">{{ role.title }}</option>
                                </select>
                                <label for="floatingSelect">Choose your role</label>
                            </div>
                        </div>
                    </div>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <button class="btn btn-primary btn-lg" :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing">Save
                    </button>
                </v-card-actions>
            </v-card>
        </form>
    </v-dialog>
</template>

<style scoped>

</style>
