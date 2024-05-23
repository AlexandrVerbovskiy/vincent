<script setup>
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import useCertificatesButton from "@/Components/composables/buttons/certificates.js";
import useForms from "@/Components/composables/form.js";
import {useForm} from "@inertiajs/vue3";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import {ref} from "vue";

const {models, getModels} = useModels();

const props = defineProps({
    item: {
        type: [Object, Array],
        required: true,
    },
    deleteRoute: {
        type: String,
        required: true,
    },
})

const form = useForm({
    certificate_ids: [],
});

const deleteCertificateForm = useForm({
    certificate_id: null,
});

const checkBoxItems = ref({});

const open = () => {
    getModels([
        'CertificateType',
    ]);
};

const {dialog, close} = useForms(props, form);
const {certificateButton} = useCertificatesButton();

const certificatesTabIsActive = ref(true);
const generateTabIsActive = ref(false);

const changeTab = () => {
    generateTabIsActive.value = !generateTabIsActive.value;
    certificatesTabIsActive.value = !certificatesTabIsActive.value;
}

const loading = ref(false);

const certificates = ref(props.item.certificates);

const submit = () => {
    loading.value = true

    form.post(route('commercial.invoice.certificate.generate', {id: props.item.id}), {
        onSuccess: (response) => {
            form.reset();
            loading.value = false;
            certificates.value = response.props.data;
            changeTab();
        }
    });
}

const removeCertificate = (certificateId) => {
    if (confirm('Are you sure you want to delete this document?')){
        deleteCertificateForm.certificate_id = certificateId;

        deleteCertificateForm.delete(route(props.deleteRoute), {
            onSuccess: () => {
                deleteCertificateForm.reset();
                // Remove the certificate from the object
                certificates.value = certificates.value.filter(certificate => certificate.pivot.id !== certificateId);
            }
        });
    }
}

</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="50%"
        height="50%"
    >
        <template v-slot:activator="{ props }">
            <OperationButton
                @click="open"
                v-bind="props"
                :icon="certificateButton.icon"
                :style="certificateButton.styles"
                :class="certificateButton.class"
            >
                {{ certificateButton.title }}
            </OperationButton>
        </template>

        <v-card>
            <div class="modal-create-user">
                <h1> {{ certificateButton.headerModal }}</h1>
                <v-btn
                    style="font-size: 35px"
                    class="mdi mdi-close"
                    variant="text"
                    @click.prevent="close"
                ></v-btn>
            </div>

            <div class="tab-base">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link"
                            :class="{'active':certificatesTabIsActive}"
                            :aria-selected="certificatesTabIsActive"
                            @click="changeTab"
                            type="button"
                            role="tab"
                            aria-controls="certificate"
                        >
                            Certificates
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link"
                            :class="{'active':generateTabIsActive,}"
                            :aria-selected="generateTabIsActive"
                            @click="changeTab"
                            type="button"
                            role="tab"
                            aria-controls="generate"
                        >
                            Generate Certificates
                        </button>
                    </li>
                </ul>

                <!-- Tabs content -->
                <div class="tab-content">
                    <div
                        id="_dm-tabsHome"
                        class="tab-pane fade"
                        :class="{'active':certificatesTabIsActive,'show':certificatesTabIsActive,}"
                        role="tabpanel"
                        aria-labelledby="certificate-tab"
                    >
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th class="text-center">Name</th>
                                    <th>Created At</th>
                                    <th class="text-center">Operation</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="certificate in certificates">
                                    <td class="text-center">{{ certificate.template_name }}</td>
                                    <td>{{ certificate.pivot.created_at }}</td>
                                    <td class="text-center">
                                        <a target="_blank" :href="certificate.pivot.pdf_url"
                                           class="btn btn-icon btn-primary mr-3">
                                            <span style="font-size: 21px" class="mdi mdi-file-pdf-box"></span>
                                        </a>
                                        <a target="_blank" :href="certificate.pivot.docx_url"
                                           class="btn btn-icon btn-primary mr-3">
                                            <span style="font-size: 21px" class="mdi mdi-file-word-box"></span>
                                        </a>
                                        <button @click.prevent="removeCertificate(certificate.pivot.id)" class="btn btn-icon btn-danger">
                                            <span style="font-size: 21px" class="mdi mdi-file-document-remove"></span>
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div
                        id="_dm-tabsProfile"
                        class="tab-pane fade"
                        :class="{'active': generateTabIsActive,'show': generateTabIsActive,}"
                        role="tabpanel"
                        aria-labelledby="generate-tab"
                    >
                        <div
                            v-for="(certificateType,index) in models.certificate_types"
                            class="d-inline-flex row g-3 mb-4 w-100"
                        >
                            <template v-if="certificateType.certificates.length">
                                <v-checkbox-btn
                                    class="col-sm-6"
                                    style="margin-top: 0"
                                    v-model="checkBoxItems[certificateType.id]"
                                    :label="certificateType.name"
                                />

                                <UAutocomplete
                                    class="col-sm-6"
                                    without-label

                                    :disabled="!checkBoxItems[certificateType.id]"
                                    v-model="form.certificate_ids[index]"
                                    :items="certificateType.certificates"
                                    item-value="id"
                                    item-title="template_name"
                                    hide-details
                                />
                            </template>
                        </div>

                        <div class="d-flex">
                            <v-btn
                                :loading="loading"
                                style="height: 40px;border-radius: 7px;"
                                class="btn btn-primary btn-lg ml-auto mr-3"
                                height="48"
                                variant="tonal"
                                @click.prevent="submit"
                                :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing || !form.certificate_ids.length"
                            >
                                Generate
                            </v-btn>
                        </div>
                    </div>
                </div>
            </div>
        </v-card>
    </v-dialog>
</template>

<style scoped>

</style>
