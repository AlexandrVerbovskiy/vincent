<script setup>
import {inject, ref, watch} from "vue";
import {useForm} from "@inertiajs/vue3";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";
import InputError from "@/Components/other/InputError.vue";
import useModels from "@/Components/composables/models.js";
import UDatePickerRange from "@/Components/UComponent/Form/UDatePickerRange.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import UDialog from "@/Components/UComponent/Dialogs/UDialog.vue";

const {models, getModels} = useModels();
const loadFromServer = inject("loadFromServer");
const routes = inject('routes');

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
        transport_company: null,

        site: null,
        suburb: null,
        equipment: null,
        transport_rate: null,
        wharf_fee: null,
        fuel_surcharge: null,
        energy_surcharge: null,
        booking_fee: null,
        container_chain_fee: null,
        other_fee: null,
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
        form.post(route(routes.import), {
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
        'Currency',
        'ShippingCompany',
    ])
}
</script>

<template>
    <UDialog
        :save-button="false"
        modal-title="Import From Excel"
        button-title="Import From Excel"
        button-icon="mdi mdi-application-import"
        button-classes="btn btn-primary hstack gap-2 align-self-center header-buttons"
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
                            v-model="form.headers.transport_company"
                            :items="models.shipping_companies"
                            :error="form.errors['headers.transport_company']"
                        >
                            Transport Company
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
                            return-object
                        >
                            Default Currency
                        </UAutocomplete>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.site"
                            :items="currentHeaders"
                        >
                            Site
                        </UCombobox>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.suburb"
                            :items="currentHeaders"
                        >
                            Suburb
                        </UCombobox>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.equipment"
                            :items="currentHeaders"
                        >
                            Equipment
                        </UCombobox>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.transport_rate"
                            :items="currentHeaders"
                        >
                            Transport Rate
                        </UCombobox>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.wharf_fee"
                            :items="currentHeaders"
                        >
                            Wharf Fee
                        </UCombobox>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.fuel_surcharge"
                            :items="currentHeaders"
                        >
                            Fuel Surcharge
                        </UCombobox>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.energy_surcharge"
                            :items="currentHeaders"
                        >
                            Energy Surcharge
                        </UCombobox>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.booking_fee"
                            :items="currentHeaders"
                        >
                            Booking Fee
                        </UCombobox>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.container_chain_fee"
                            :items="currentHeaders"
                        >
                            Container Chain Fee
                        </UCombobox>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.other_fee"
                            :items="currentHeaders"
                        >
                            Other Fee
                        </UCombobox>
                    </div>

                    <div v-else>
                        <UInput
                            v-model="form.header_offset"
                            type="number"
                            :error="form.errors.header_offset"
                        >
                            Header Offset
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
    </UDialog>
</template>

<style scoped>

</style>
