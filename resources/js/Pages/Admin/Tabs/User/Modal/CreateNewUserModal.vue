<script setup>
import {inject, ref} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm, usePage} from "@inertiajs/vue3";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";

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

const close = () => {
    form.errors = '';
    form.reset();
    dialog.value = false
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="60%"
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
                        @click="close"
                    ></v-btn>
                </div>
                <v-card-text>
                    <div class="d-inline-flex row g-3 mb-4 w-100">
                        <!-- First Name -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.first_name"
                            :error="form.errors.first_name"
                        >
                            First Name
                        </UInput>

                        <!-- Last Name -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.last_name"
                            :error="form.errors.last_name"
                        >
                            Last Name
                        </UInput>

                        <!-- Email -->
                        <UInput
                            class="col-sm-12"
                            type="email"
                            v-model="form.email"
                            :error="form.errors.email"
                        >
                            Email
                        </UInput>

                        <!-- Email -->
                        <UAutocomplete
                            :items="roles"
                            class="col-sm-12"
                            :item-title="'title'"
                            :item-value="'id'"
                            v-model="form.role_id"
                            :error="form.errors.role_id"
                        >
                            Choose role
                        </UAutocomplete>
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
