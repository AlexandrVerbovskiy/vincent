<script setup>
import {inject, ref} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm} from "@inertiajs/vue3";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import useModels from "@/Components/composables/models/models.js";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";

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
        width="60%"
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
                <v-card-text >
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
                            :items="models.roles"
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
