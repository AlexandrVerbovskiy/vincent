<script setup>
import {inject, ref, useModel} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm} from "@inertiajs/vue3";
import OperationButton from "@/Components/Buttons/OperationButton.vue";
import useModels from "@/Components/composables/models.js";

const {models,getModels} = useModels();

const loadFromServer = inject("loadFromServer");

const props = defineProps({
    button: {
        title: {
            type: String,
        },
        headerModal: {
            type: String,
        },
        icon: {
            type: String,
            default: 'mdi mdi-radiobox-blank',
        },
        classes: {
            type: String,
            default() {
                return this.icon;
            },
        },
        styles: {
            type: String,
        }
    },
    item: Object,
});

const dialog = ref(false);

const form = useForm({
    role_id: props.item.role_id,
    first_name: props.item.first_name,
    last_name: props.item.last_name,
    email: props.item.email,
});
const submit = () => {
    form.post(route('admin.update.user', {user: props.item.id}), {
        onSuccess: () => {
            form.reset();
            loadFromServer();
            dialog.value = false;
        }
    });
};

const prepareForm = () => {
    form.role_id = props.item.role_id;
    form.first_name = props.item.first_name;
    form.last_name = props.item.last_name;
    form.email = props.item.email;
};

const open = () => {
    getModels(['Role']);
    prepareForm();
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="auto"
    >
        <template v-slot:activator="{ props }">
            <OperationButton
                @click="open"
                v-bind="props"
                :icon="button.icon"
                :style="button.styles"
                :class="button.class"
            >
                {{ button.title }}
            </OperationButton>
        </template>

        <form @submit.prevent="submit">
            <v-card>
                <div class="modal-create-user">
                    <h1> Update User</h1>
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

                        <div class="col-sm-12">
                            <div class="form-floating mb-3">
                                <select v-model="form.role_id" class="form-select" id="floatingSelect"
                                        aria-label="Floating label select example">
                                    <option v-for="role in models.roles" :value="role.id">{{ role.title }}</option>
                                </select>
                                <label for="floatingSelect">Choose role</label>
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
