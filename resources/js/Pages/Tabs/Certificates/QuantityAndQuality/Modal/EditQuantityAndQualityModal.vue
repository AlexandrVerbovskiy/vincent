<script setup>
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import useModels from "@/Components/composables/models.js";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import DocumentHeadingSnippetInput from "@/Components/Table/Snippets/DocumentHeading/DocumentHeadingSnippetInput.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import useForms from "@/Components/composables/form.js";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UEditorInput from "@/Components/UComponent/Form/UEditorInput.vue";

const {models, getModels} = useModels();

const props = defineProps({
    item: {
        type: Object,
    },
    action: {
        type: String,
        required: true,
    },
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
    autoClose: {
        type: Boolean,
        default: true,
    },
});

const form = useForm({
    certificate_type:'certificate of quantity and quality',
    document_title_id: null,
    template_name: null,
    title: null,
    content: '',
    footer: '',
    type: null,
});

const {dialog, close, submit} = useForms(props,form);

const open = () => {
    getModels([
        'DocumentTitle',
    ]);

    prepareForm();
}

const prepareForm = () => {
    if (props.item) {
        form.document_title_id = props.item.document_title_id;
        form.template_name = props.item.template_name;
        form.title = props.item.title;
        form.content = props.item.content;
        form.footer = props.item.footer;
        form.type = props.item.type;
    }
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        :persistent="true"
        width="80%"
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
                    <h1> {{ button.headerModal }}</h1>
                    <v-btn
                        style="font-size: 35px"
                        class="mdi mdi-close"
                        variant="text"
                        @click.prevent="close"
                    ></v-btn>
                </div>

                <v-card-text class="edit-modal-body">
                    <div class="d-inline-flex row g-3 mb-4 w-100">
                        <!-- Template Name -->
                        <UInput
                            class="col-sm-12"
                            :error="form.errors.template_name"
                            v-model="form.template_name"
                        >
                            Template Name
                        </UInput>

                        <!-- Heading -->
                        <DocumentHeadingSnippetInput
                            class="col-sm-6"
                            :error="form.errors.document_title_id"
                            :items="models.document_titles"
                            v-model="form.document_title_id"
                            return-id
                        />

                        <!-- Type -->
                        <UAutocomplete
                            class="col-sm-6"
                            v-model="form.type"
                            :error="form.errors.type"
                            :items="[
                                'ORIGINAL',
                                'COPY',
                                'DUPLICATE',
                                'EMPTY',
                            ]"
                        >
                            Type
                        </UAutocomplete>

                        <!-- No Radiation Title -->
                        <UInput
                            class="col-sm-12"
                            :error="form.errors.title"
                            v-model="form.title"
                        >
                            Title
                        </UInput>

                        <!-- No Radiation Content -->
                        <UEditorInput
                            class="col-sm-12"
                            :error="form.errors.content"
                            v-model="form.content"
                        >
                            Content
                        </UEditorInput>

                        <!-- Footer -->
                        <UEditorInput
                            class="col-sm-12"
                            :error="form.errors.footer"
                            v-model="form.footer"
                        >
                            Footer
                        </UEditorInput>
                    </div>
                </v-card-text>

                <v-card-actions>
                    <button
                        v-if="!autoClose"
                        class="btn btn-primary btn-lg mr-auto ml-3"
                        @click.prevent="close()"
                    >
                        Close
                    </button>

                    <button
                        class="btn btn-primary btn-lg ml-auto mr-3"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Save
                    </button>
                </v-card-actions>
            </v-card>
        </form>
    </v-dialog>
</template>

<style scoped>

</style>
