<script setup>
import {inject, ref} from 'vue';
import {useForm} from "@inertiajs/vue3";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import useModels from "@/Components/composables/models/models.js";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import UDialogHeaderDefault from "@/Components/UComponent/Dialogs/Headers/UDialogHeaderDefault.vue";
import useForms from "@/Components/composables/form.js";

const {models,getModels} = useModels();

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
    action: {
        type: String,
        required: true,
    },
});

const form = useForm({
    role_id: null,
    first_name: null,
    last_name: null,
    email: null,
});

const {dialog, close, submit} = useForms(props, form);

const prepareForm = () => {
   if (props.item){
       form.role_id = props.item.role_id;
       form.first_name = props.item.first_name;
       form.last_name = props.item.last_name;
       form.email = props.item.email;
   }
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
                <u-dialog-header-default @on:close="close" :title="button.headerModal"/>

                <v-card-text >
                    <div class="d-inline-flex row g-3 mb-4 w-100">
                        <!-- First Name -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.first_name"
                            v-model:error="form.errors.first_name"
                        >
                            First Name
                        </UInput>

                        <!-- Last Name -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.last_name"
                            v-model:error="form.errors.last_name"
                        >
                            Last Name
                        </UInput>

                        <!-- Email -->
                        <UInput
                            class="col-sm-12"
                            type="email"
                            v-model="form.email"
                            v-model:error="form.errors.email"
                        >
                            Email
                        </UInput>

                        <!-- Role -->
                        <UAutocomplete
                            v-if="!props.item || $page.props.auth.user.id !== props.item.id"
                            :items="models.roles"
                            class="col-sm-12"
                            :item-title="'title'"
                            :item-value="'id'"
                            v-model="form.role_id"
                            v-model:error="form.errors.role_id"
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
