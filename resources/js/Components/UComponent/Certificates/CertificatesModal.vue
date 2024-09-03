<script setup>
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import useCertificatesButton from "@/Components/composables/buttons/certificates.js";
import useForms from "@/Components/composables/form.js";
import {useForm} from "@inertiajs/vue3";
import useModels from "@/Components/composables/models/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import {ref, watch} from "vue";
import useFormatters from "@/Components/composables/formatter.js";
import ShareByEmailModal from "@/Components/other/ShareByEmailModal.vue";
import UDropFileInput from "@/Components/UComponent/Form/UDropFileInput.vue";
import axios from "axios";
import UDialogHeaderDefault from "@/Components/UComponent/Dialogs/Headers/UDialogHeaderDefault.vue";
import VCustomAlert from "@/Components/VComponent/Alert/VCustomAlert.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";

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
    },
    getLcRoute: {
        type: String,
        required: true,
    }
})

const certificatesForm = useForm({
    items: {},
});

const generateCertificateIDs = ref([]);

//watcher for creating items for generating
watch(generateCertificateIDs, (certificateIDs) => {
    certificateIDs.forEach((item, index) => {
        if (certificatesForm.items && certificatesForm.items[index] && item.length) {
            certificatesForm.items[index].ids = item;
        } else if (!item.length) {
            delete certificatesForm.items[index];
        } else {
            certificatesForm.items[index] = {
                ids: item,
                original: 1,
                copy: null,
                duplicate: null,
                empty: null,
            }
        }
    })
}, {deep: true});

const deleteCertificateForm = useForm({});

const deleteLetterCreditForm = useForm({});

const letterCreditForm = useForm({
    lc: [],
    commercial_invoice_id: props.item.id
});

const certificates = ref([]);

const letterCredits = ref([]);

const open = () => {
    getModels([
        'CertificateType',
    ]);

    // get certificates
    axios.get(props.getCertificatesRoute).then((response) => {
        certificates.value = response.data
    })

    // get lc
    axios.get(props.getLcRoute).then((response) => {
        letterCredits.value = response.data
    })
};

const {dialog, close} = useForms(props, certificatesForm);
const {certificateButton} = useCertificatesButton();

const loading = ref(false);

const submit = () => {
    loading.value = true

    certificatesForm.post(route('commercial.invoice.certificate.generate', {id: props.item.id}), {
        onSuccess: (response) => {
            certificatesForm.reset();
            generateCertificateIDs.value = [];
            panels.value = [];
            loading.value = false;
            certificates.value = response.props.data;
            tab.value = 'certificates';
        },
        onError: (errors) => {
            let panelsWithError = [];
            loading.value = false;
            Object.entries(errors).forEach(([key, value]) => {
                const match = key.match(/\.(\d+)\./);

                if (match) {
                    if (!panelsWithError.includes(match[1])) {
                        panelsWithError.push(match[1]);
                    }
                }
            });

            panels.value = panelsWithError;
        }
    });
}

const submitLC = () => {
    loading.value = true

    letterCreditForm.post(route('lc.store'), {
        onSuccess: (response) => {
            letterCredits.value = [response.props.data];
            loading.value = false
        },
        onError: () => {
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

const selectedCertificates = ref([]);

const certificateHeaders = ref([
    {title: 'Name', value: 'template_name'},
    {title: 'Date', value: 'created_at'},
    {title: 'Actions', value: 'actions', width: 170},
])

const lcHeaders = ref([
    {title: 'Name', value: 'original_name'},
    {title: 'Date', value: 'created_at'},
    {title: 'Actions', value: 'actions', width: 170},
])

const hasAvailableCertificates = () => {
    if (!models.value.certificate_types.length) {
        return false;
    }

    for (let element of models.value.certificate_types) {
        if (element.certificates.length) {
            return true;
        }
    }

    return false;
}

const panels = ref()
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="50%"
        height="80%"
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
            <u-dialog-header-default @on:close="close" :title="certificateButton.headerModal"/>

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
                            <ShareByEmailModal
                                v-if="certificates.length"
                                :certificates="selectedCertificates"
                                @on:share="selectedCertificates = []"
                            />

                            <v-data-table
                                v-if="certificates.length"
                                v-model="selectedCertificates"
                                :items="certificates"
                                :headers="certificateHeaders"
                                return-object
                                show-select
                                hide-default-footer
                            >
                                <template v-slot:[`item.created_at`]="{ item }">
                                    {{ getDateTimeFromISO(item.pivot.created_at) }}
                                </template>

                                <template v-slot:[`item.actions`]="{ item }">
                                    <a target="_blank" :href="item.pivot.pdf_url"
                                       class="btn btn-icon btn-primary mr-3">
                                        <span style="font-size: 21px" class="mdi mdi-file-pdf-box"></span>
                                    </a>
                                    <a target="_blank" :href="item.pivot.docx_url"
                                       class="btn btn-icon btn-primary mr-3">
                                        <span style="font-size: 21px" class="mdi mdi-file-word-box"></span>
                                    </a>
                                    <button @click.prevent="removeCertificate(item.pivot.id)"
                                            class="btn btn-icon btn-danger">
                                                <span style="font-size: 21px"
                                                      class="mdi mdi-file-document-remove"></span>
                                    </button>
                                </template>
                            </v-data-table>

                            <v-custom-alert type="info" v-else>
                                Certificates are not yet available. Please
                                <b
                                    @click.prevent="tab = 'generate-certificates'"
                                    class="alert-link btn-link"
                                    style="cursor: pointer;color: green"
                                >
                                    generate
                                </b>
                                them.
                            </v-custom-alert>
                        </div>
                    </v-window-item>

                    <!-- L\C -->
                    <v-window-item value="lc">
                        <div class="certificate-tab">
                            <div v-if="!letterCredits.length" style="height: 100%">
                                <div style="min-height: 90%" class="d-flex align-center w-full">
                                    <UDropFileInput
                                        @on:load="(file) => letterCreditForm.lc = [file]"
                                        v-model:error="letterCreditForm.errors['lc.0']"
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
                                        :class="{ 'opacity-25': letterCreditForm.processing }"
                                        :disabled="letterCreditForm.processing || !letterCreditForm.lc.length"
                                    >
                                        Save
                                    </v-btn>
                                </div>
                            </div>

                            <div v-else>
                                <v-data-table
                                    v-if="letterCredits.length"
                                    v-model="selectedCertificates"
                                    :items="letterCredits"
                                    :headers="lcHeaders"
                                    item-value="id"
                                    hide-default-footer
                                >
                                    <template v-slot:[`item.created_at`]="{ item }">
                                        {{ getDateTimeFromISO(item.created_at) }}
                                    </template>

                                    <template v-slot:[`item.actions`]="{ item }">
                                        <a
                                            target="_blank" :href="item.original_url"
                                            class="btn btn-icon btn-primary mr-3"
                                        >
                                            <span style="font-size: 21px" class="mdi mdi-file-pdf-box"/>
                                        </a>
                                        <button
                                            @click.prevent="removeLetterCredit(item.id)"
                                            class="btn btn-icon btn-danger">
                                                <span
                                                    style="font-size: 21px"
                                                    class="mdi mdi-file-document-remove"
                                                />
                                        </button>
                                    </template>
                                </v-data-table>
                            </div>
                        </div>
                    </v-window-item>

                    <!-- Generate Certificates -->
                    <v-window-item value="generate-certificates">
                        <v-custom-alert v-if="!letterCredits.length">
                            You haven't uploaded any L/C yet. Please
                            <b
                                @click.prevent="tab = 'lc'"
                                class="alert-link btn-link"
                                style="cursor: pointer"
                            >
                                switch to the L/C
                            </b>
                            tab and upload it, or 'Skip' to proceed without L/C information
                        </v-custom-alert>

                        <div class="certificate-tab">
                            <div v-if="hasAvailableCertificates()">
                                <v-expansion-panels v-model="panels" class="my-4" variant="popout">
                                    <v-expansion-panel
                                        v-for="(certificateType, index) in models.certificate_types"
                                        :key="index"
                                        :title="certificateType.name"
                                        :color="generateCertificateIDs[index] && generateCertificateIDs[index].length > 0 ? 'green' : null"
                                    >
                                        <template #text>
                                            <UAutocomplete
                                                class="col-sm-12"
                                                v-model="generateCertificateIDs[index]"
                                                :items="certificateType.certificates"
                                                item-value="id"
                                                item-title="template_name"
                                                hide-details
                                                multiple
                                                :hide-selected="false"
                                            >
                                                Templates
                                            </UAutocomplete>

                                            <div
                                                v-if="
                                                    certificatesForm.items[index] &&
                                                    generateCertificateIDs[index] &&
                                                    generateCertificateIDs[index].length
                                                "
                                                class="d-flex justify-between"
                                            >
                                                <UInput
                                                    class="col-sm-2"
                                                    type="number"
                                                    v-model="certificatesForm.items[index].original"
                                                    v-model:error="certificatesForm.errors[`items.${index}.original`]"
                                                >
                                                    Original
                                                </UInput>

                                                <UInput
                                                    class="col-sm-2"
                                                    type="number"
                                                    v-model="certificatesForm.items[index].copy"
                                                    v-model:error="certificatesForm.errors[`items.${index}.copy`]"
                                                >
                                                    Copy
                                                </UInput>

                                                <UInput
                                                    class="col-sm-2"
                                                    type="number"
                                                    v-model="certificatesForm.items[index].duplicate"
                                                    v-model:error="certificatesForm.errors[`items.${index}.duplicate`]"
                                                >
                                                    Duplicate
                                                </UInput>

                                                <UInput
                                                    class="col-sm-2"
                                                    type="number"
                                                    v-model="certificatesForm.items[index].empty"
                                                    v-model:error="certificatesForm.errors[`items.${index}.empty`]"
                                                >
                                                    Empty
                                                </UInput>
                                            </div>
                                        </template>
                                    </v-expansion-panel>
                                </v-expansion-panels>

                                <div class="d-flex">
                                    <v-btn
                                        :loading="loading"
                                        style="height: 40px;border-radius: 7px;"
                                        class="btn btn-primary btn-lg ml-auto mr-3"
                                        height="48"
                                        variant="tonal"
                                        @click.prevent="submit"
                                        :class="{ 'opacity-25': certificatesForm.processing }"
                                        :disabled="certificatesForm.processing"
                                    >
                                        Generate
                                    </v-btn>
                                </div>
                            </div>

                            <v-custom-alert v-else type="info">
                                Certificate templates are not yet available. Please
                                <b><a href="/no-radiation-certificates">create</a></b> them
                            </v-custom-alert>
                        </div>
                    </v-window-item>
                </v-window>
            </div>
        </v-card>
    </v-dialog>
</template>

<style scoped>

</style>
