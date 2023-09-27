<script setup>
import {ref, watch} from "vue";
import UDialogPersistent from "@/Components/Dialogs/UDialogPersistent.vue";
import {useForm} from "@inertiajs/vue3";
import UInput from "@/Components/Form/UInput.vue";
import UCombobox from "@/Components/Form/UCombobox.vue";
import InputError from "@/Components/other/InputError.vue";
import useModels from "@/Components/composables/models.js";
import UDatePicker from "@/Components/Form/UDatePicker.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import UDatePickerRange from "@/Components/Form/UDatePickerRange.vue";

const {models, getModels} = useModels();

const dialog = ref(false);

const saveButton = ref('Get Headers');

const currentHeaders = ref(null);

const form = useForm({
    file: null,
    header_offset: null,
    headers: {}
})

const submit = () => {
    if (Object.keys(form.headers).length) {
        form.post(route('land.transport.quote.import'), {
            onSuccess: () => {
                // form.reset();
                // dialog.value = false;
                // loadFromServer();
            }
        });
    } else {
        form.post(route('get.headers.excel'), {
            onSuccess: (response) => {
                currentHeaders.value = response.props.data;
                saveButton.value = 'Save';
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
    getModels(['TransportCompany'])
}

</script>

<template>
    <UDialogPersistent
        :button-title="'Import From Excel'"
        :button-icon="'mdi mdi-import'"
        @openDialog="openForm"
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
                            :items="models.transport_companies"
                        >
                            Transport Company
                        </UCombobox>

                        <UDatePickerRange
                            v-model="form.headers.dates"
                        >
                            Validity
                        </UDatePickerRange>

                        <UCombobox
                            class="col-sm-12"
                            v-model="form.headers.port_name"
                            :items="currentHeaders"
                        >
                            Port Name
                        </UCombobox>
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
