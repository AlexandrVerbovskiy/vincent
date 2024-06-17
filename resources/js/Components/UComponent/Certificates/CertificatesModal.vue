<script setup>
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import useCertificatesButton from "@/Components/composables/buttons/certificates.js";
import useForms from "@/Components/composables/form.js";
import {useForm} from "@inertiajs/vue3";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import {ref} from "vue";
import useFormatters from "@/Components/composables/formatter.js";

const {models, getModels} = useModels();
const {getDateTimeFromISO} = useFormatters();

const props = defineProps({
    item: {
        type: [Object, Array],
        required: true,
    },
    deleteRoute: {
        type: String,
        required: true,
    },
    getCertificatesRoute: {
        type: String,
        required: true,
    }
})

const form = useForm({
    certificate_ids: [],
});

const deleteCertificateForm = useForm({});

const deleteLetterCreditForm = useForm({});

const letterCreditForm = useForm({
    lc: [],
    commercial_invoice_id: props.item.id
});

const certificates = ref([]);

const letterCredits = ref(props.item.letter_credits);

const checkBoxItems = ref({});

const open = () => {
    getModels([
        'CertificateType',
    ]);

    axios.get(props.getCertificatesRoute).then(response => {
        certificates.value = response.data;
    })
};

const {dialog, close} = useForms(props, form);
const {certificateButton} = useCertificatesButton();

const loading = ref(false);

const submit = () => {
    loading.value = true

    form.post(route('commercial.invoice.certificate.generate', {id: props.item.id}), {
        onSuccess: (response) => {
            form.reset();
            loading.value = false;
            certificates.value = response.props.data;
            checkBoxItems.value = {};
            tab.value = 'certificates';
        }
    });
}

const submitLC = () => {
    loading.value = true

    letterCreditForm.post(route('lc.store'), {
        onSuccess: (response) => {
            letterCredits.value = [response.props.data];
            loading.value = false
        }
    })
}

const removeCertificate = (certificateId) => {
    if (confirm('Are you sure you want to delete this document?')) {
        deleteCertificateForm.delete(route(props.deleteRoute, {id: certificateId}), {
            onSuccess: () => {
                deleteCertificateForm.reset();
                certificates.value = certificates.value.filter(certificate => certificate.pivot.id !== certificateId);
            }
        });
    }
}

const removeLetterCredit = (id) => {
    if (confirm('Are you sure you want to delete this document?')) {
        deleteLetterCreditForm.delete(route('lc.delete', {id: id}), {
            onSuccess: () => {
                deleteLetterCreditForm.reset();
                letterCredits.value = [];
            }
        });
    }
}

const tab = ref(null);
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="50%"
        height="70%"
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
            <!-- header -->
            <div class="modal-create-user">
                <h1> {{ certificateButton.headerModal }}</h1>
                <v-btn
                    style="font-size: 35px"
                    class="mdi mdi-close"
                    variant="text"
                    @click.prevent="close"
                ></v-btn>
            </div>

            <!-- tabs -->
            <div>
                <v-tabs
                    v-model="tab"
                    bg-color="primary"
                    style="background-color: #123147ed !important;"
                >
                    <v-tab value="certificates">Certificates</v-tab>
                    <v-tab value="lc">Letter of Credit</v-tab>
                    <v-tab value="generate-certificates">Generate Certificates</v-tab>
                </v-tabs>

                <v-window v-model="tab">
                    <!-- Certificates -->
                    <v-window-item value="certificates">
                        <div class="certificate-tab">
                            <div v-if="certificates.length" class="table-responsive">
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
                                        <td>{{ getDateTimeFromISO(certificate.pivot.created_at) }}</td>
                                        <td class="text-center">
                                            <a target="_blank" :href="certificate.pivot.pdf_url"
                                               class="btn btn-icon btn-primary mr-3">
                                                <span style="font-size: 21px" class="mdi mdi-file-pdf-box"></span>
                                            </a>
                                            <a target="_blank" :href="certificate.pivot.docx_url"
                                               class="btn btn-icon btn-primary mr-3">
                                                <span style="font-size: 21px" class="mdi mdi-file-word-box"></span>
                                            </a>
                                            <button @click.prevent="removeCertificate(certificate.pivot.id)"
                                                    class="btn btn-icon btn-danger">
                                                <span style="font-size: 21px"
                                                      class="mdi mdi-file-document-remove"></span>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div v-else class="d-flex justify-center align-center h-full fs-2">
                                <span>Certificates are not yet available. Please generate them.</span>
                            </div>
                        </div>
                    </v-window-item>

                    <!-- L\C -->
                    <v-window-item value="lc">
                        <div class="certificate-tab">
                            <div v-if="!letterCredits.length" style="height: 100%">
                                <div style="min-height: 90%" class="d-flex align-center w-full">
                                    <v-file-input
                                        v-model="letterCreditForm.lc"
                                        clearable
                                        show-size
                                        accept="application/pdf"
                                        label="Letter Of Credit"
                                        variant="solo-filled"
                                        prepend-icon="mdi-file-pdf-box"
                                        :error-messages="letterCreditForm.errors['lc.0']"
                                    />
                                </div>

                                <div style="height: 10%" class="d-flex">
                                    <v-btn
                                        :loading="loading"
                                        style="height: 40px;border-radius: 7px;"
                                        class="btn btn-primary btn-lg ml-auto mr-3"
                                        height="48"
                                        variant="tonal"
                                        @click.prevent="submitLC"
                                        :class="{ 'opacity-25': form.processing }"
                                        :disabled="form.processing || !letterCreditForm.lc.length"
                                    >
                                        Save
                                    </v-btn>
                                </div>
                            </div>

                            <div v-else>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                        <tr>
                                            <th class="text-center">L/C Name</th>
                                            <th>Created At</th>
                                            <th class="text-center">Operation</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr v-for="letterCredit in letterCredits">
                                            <td class="text-center">{{ letterCredit.original_name }}</td>
                                            <td>{{ getDateTimeFromISO(letterCredit.created_at) }}</td>
                                            <td class="text-center">
                                                <a
                                                    target="_blank"
                                                    :href="letterCredit.original_url"
                                                    class="btn btn-icon btn-primary mr-3"
                                                >
                                                    <span
                                                        style="font-size: 21px"
                                                        class="mdi mdi-file-pdf-box"
                                                    />
                                                </a>
                                                <button
                                                    @click.prevent="removeLetterCredit(letterCredit.id)"
                                                    class="btn btn-icon btn-danger"
                                                >
                                                <span
                                                    style="font-size: 21px"
                                                    class="mdi mdi-file-document-remove"
                                                />
                                                </button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </v-window-item>

                    <!-- Generate Certificates -->
                    <v-window-item value="generate-certificates">
                        <div v-if="!letterCredits.length" class="alert alert-warning d-flex justify-center" >
                            <span>You haven't uploaded any L/C yet. Please <b @click.prevent="tab = 'lc'" class="alert-link btn-link" style="cursor: pointer">switch to the L/C </b> tab and upload it, or 'Skip' to proceed without L/C information</span>
                        </div>
                        <div class="certificate-tab">
                            <div
                                v-for="(certificateType,index) in models.certificate_types"
                                class="d-inline-flex row g-3 mb-4 w-100"
                            >
                                <template v-if="certificateType.certificates.length >= 1">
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
                                        multiple
                                        :hide-selected="false"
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
                                    :class="{ 'opacity-25': letterCreditForm.processing }"
                                    :disabled="letterCreditForm.processing"
                                >
                                    Generate
                                </v-btn>
                            </div>
                        </div>
                    </v-window-item>
                </v-window>
            </div>
        </v-card>
    </v-dialog>
</template>

<style scoped>

</style>
