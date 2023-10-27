<script setup>
import {inject, ref, watch} from "vue";
import UDialogPersistent from "@/Components/Dialogs/UDialogPersistent.vue";
import {useForm} from "@inertiajs/vue3";
import UInput from "@/Components/Form/UInput.vue";
import UCombobox from "@/Components/Form/UCombobox.vue";
import InputError from "@/Components/other/InputError.vue";
import useModels from "@/Components/composables/models.js";
import UDatePickerRange from "@/Components/Form/UDatePickerRange.vue";
import UAutocomplete from "@/Components/Form/UAutocomplete.vue";

const {models, getModels} = useModels();
const loadFromServer = inject("loadFromServer");

const saveButton = ref('Get Headers');

const emit = defineEmits();

const currentHeaders = ref(null);
const closeDialog = ref(false);

const form = useForm({
    file: null,
    header_offset: null,
    validity: null,
    default_currency: 'USD',

    headers: {
        shipping_company: null,

        amount: null,
        quote_contract_reference: null,
        routing_party: null,
        origin_country: null,
        load_port_code: null,
        load_port_name: null,
        transshipment_port_code: null,
        transshipment_port_name: null,
        destination_port_code: null,
        destination_port_name: null,
        destination_country: null,
        free_time_port_of_loading: null,
        commodity: null,
        container_size: null,
        container_type: null,
        rate_types: null,
        per_container_shipment: null
    }
})
const submit = () => {
    if (saveButton.value === 'Get Headers') {
        form.post(route('get.headers.excel'), {
            onSuccess: (response) => {
                currentHeaders.value = response.props.data;
                saveButton.value = 'Save';

                for (let key in form.headers) {
                    let header = key.replace(/_/g, ' ').toLowerCase(); // Заменить "_" на пробелы и привести к нижнему регистру
                    let matchingHeader = currentHeaders.value.find(item => item.toLowerCase() === header);
                    if (matchingHeader) {
                        form.headers[key] = matchingHeader;
                    }
                }
            }
        });
    } else {
        form.post(route('shipping.line.quote.import'), {
            onSuccess: () => {
                form.reset();
                closeDialog.value = true;
                loadFromServer();
            }
        });
    }
}

watch(form.headers, (newValue) => {
    currentHeaders.value = updateHeaders(currentHeaders.value, newValue)
})
const updateHeaders = (array, objectToRemove) => {
    return array.filter((item) => {
        if (typeof item === 'string') {
            for (const key in objectToRemove) {
                if (objectToRemove.hasOwnProperty(key) && item === objectToRemove[key]) {
                    return false;
                }
            }
        }
        return true;
    });
}

const openForm = () => {
    getModels([
            'ShippingCompany',
            'Currency'
        ]);
}
</script>

<template>
    <UDialogPersistent
        :button-title="'Import From Excel'"
        :button-icon="'mdi mdi-application-import'"
        @openDialog="openForm"
        :close-dialog="closeDialog"
    >
        <form @submit.prevent="submit">
            <v-card>
                <div class="p-6">
                    <div
                        v-if="currentHeaders"
                        class="d-inline-flex row g-3 mb-4 w-100"
                    >
                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.shipping_company"
                            :items="models.shipping_companies"
                            :error="form.errors['headers.shipping_company']"
                        >
                            Shipping Company
                        </UCombobox>

                        <UDatePickerRange
                            v-model="form.validity"
                            :error="form.errors.validity"
                        >
                            Validity
                        </UDatePickerRange>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.default_currency"
                            :items="models.currencies"
                            :item-title="'code'"
                            :item-value="'code'"
                            :error="form.errors.default_currency"
                        >
                            Default Currency
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.amount"
                            :items="currentHeaders"
                        >
                            Amount
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.quote_contract_reference"
                            :items="currentHeaders"
                        >
                            Quote Contract Reference
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.routing_party"
                            :items="currentHeaders"
                        >
                            Routing Party
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.origin_country"
                            :items="currentHeaders"
                        >
                            Origin Country
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.load_port_code"
                            :items="currentHeaders"
                        >
                            Load Port Code
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.load_port_name"
                            :items="currentHeaders"
                        >
                            Load Port Name
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.transshipment_port_code"
                            :items="currentHeaders"
                        >
                            Transshipment Port Code
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.transshipment_port_name"
                            :items="currentHeaders"
                        >
                            Transshipment Port Name
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.destination_port_code"
                            :items="currentHeaders"
                        >
                            Destination Port Code
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.destination_port_name"
                            :items="currentHeaders"
                        >
                            Destination Port Name
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.destination_country"
                            :items="currentHeaders"
                        >
                            Destination Country
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.free_time_port_of_loading"
                            :items="currentHeaders"
                        >
                            Free Time Port of Loading
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.commodity"
                            :items="currentHeaders"
                            :error="form.errors['headers.commodity']"
                        >
                            Commodity
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.container_size"
                            :items="currentHeaders"
                        >
                            Container Size
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.container_type"
                            :items="currentHeaders"
                        >
                            Container Type
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.rate_types"
                            :items="currentHeaders"
                        >
                            Rate Types
                        </UAutocomplete>

                        <UAutocomplete
                            class="col-sm-12"
                            v-model="form.headers.per_container_shipment"
                            :items="currentHeaders"
                        >
                            Per Container Shipment
                        </UAutocomplete>
                    </div>

                    <div v-else>
                        <UInput
                            v-model="form.header_offset"
                            type="number"
                        >Header Offset
                        </UInput>
                    </div>

                    <v-file-input
                        v-model="form.file"
                        style="margin-right: 15px;margin-top: 24px;"
                        variant="outlined"
                        accept=".xlsx"
                        label="Excel File"
                        prepend-icon="mdi mdi-file-excel"
                    ></v-file-input>
                    <InputError
                        class="mt-2"
                        :message="form.errors.file"
                    />

                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <button class="btn btn-primary btn-lg" :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing">{{ saveButton }}
                        </button>
                    </v-card-actions>
                </div>
            </v-card>
        </form>
    </UDialogPersistent>
</template>

<style scoped>

</style>
