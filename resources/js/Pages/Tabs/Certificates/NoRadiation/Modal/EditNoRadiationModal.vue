<script setup>
import {inject, ref} from 'vue';
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import useModels from "@/Components/composables/models.js";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import DocumentHeadingSnippetInput from "@/Components/Table/Snippets/DocumentHeading/DocumentHeadingSnippetInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import NoRadiationTemplateSnippetInput
    from "@/Components/Table/Snippets/Certificates/NoRadiation/Template/NoRadiationTemplateSnippetInput.vue";
import NoRadiationTitleSnippetInput
    from "@/Components/Table/Snippets/Certificates/NoRadiation/Title/NoRadiationTitleSnippetInput.vue";
const loadFromServer = inject("loadFromServer");
const routes = inject('routes');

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

const dialog = ref(false);

const form = useForm({
    document_title_id: null,
    title_id: null,
    content_id: null,
    date: null,
    type: null,
});

const submit = () => {
    switch (props.action) {
        case 'create':
            return post();
        case 'update':
            return put();
    }
}
const post = () => {
    form.post(route(routes.store), {
        onSuccess: () => {
            form.reset();
            dialog.value = false;
            loadFromServer();
        }
    });
};
const put = () => {
    form.post(route(routes.update, {id: props.item.id}), {
        onSuccess: () => {
            dialog.value = false;
            loadFromServer();
        }
    });
};
const open = () => {
    getModels([
        'DocumentTitle',
        'NoRadiationContent',
        'NoRadiationTitle',
    ]);

    prepareForm();
}
const close = () => {
    form.errors = '';
    form.reset();
    dialog.value = false
}
const prepareForm = () => {
    if (props.item) {
        form.document_title_id = props.item.document_title_id;
        form.title_id = props.item.title_id;
        form.content_id = props.item.content_id;
        form.date = props.item.date;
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
                        <!-- Heading -->
                        <DocumentHeadingSnippetInput
                            class="col-sm-12"
                            :error="form.errors.document_title_id"
                            :items="models.document_titles"
                            v-model="form.document_title_id"
                            return-id
                        />

                        <!-- Date -->
                        <UDatePicker
                            class="col-sm-6"
                            v-model="form.date"
                            :error="form.errors.date"
                        >
                            Date
                        </UDatePicker>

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
                        <NoRadiationTitleSnippetInput
                            class="col-sm-12"
                            :error="form.errors.title_id"
                            :items="models.no_radiation_certificate_titles"
                            v-model="form.title_id"
                        />

                        <!-- No Radiation Content -->
                        <NoRadiationTemplateSnippetInput
                            class="col-sm-12"
                            :error="form.errors.content_id"
                            :items="models.no_radiation_certificate_contents"
                            v-model="form.content_id"
                        />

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
