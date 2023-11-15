<script setup>
import {computed, inject, ref, watch, watchEffect} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import AttachmentsComponent from "@/Pages/Tabs/Tables/Parts/AttachmentsComponent.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";
import useModels from "@/Components/composables/models.js";
import CustomizeTableColumns from "@/Components/Table/Parts/CustomizeTableColumns.vue";
import ExpansionPanel from "@/Components/UComponent/ExpansionPanels/ExpansionPanel.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);
const settings = inject('settings');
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
});

const dialog = ref(false);

const rateStartDate = computed(() => form.rate_start_date);
const totalRateBeforeAuGst = computed(() => form.total_rate_before_au_gst);
const totalRateCoefficient = Number(settings.TOTAL_RATE_COEFFICIENT);

const form = useForm({
    quote_number: null,
    transport_company: null,
    rate_start_date: null,
    rate_end_date: null,
    supporting_documents: null,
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
    total_rate_before_au_gst: null,
    total_rate_after_au_gst: null,
    note: {
        other_note: null,
    },
    attachments: [],
});

const handleValidateError = (value) => {
    if (value){
        form.processing = true;
    }else{
        form.processing = false;
    }
};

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
    getModels(['TransportCompany']);
    prepareForm();
}

const close = () => {
    form.errors = '';
    form.reset();
    dialog.value = false
}

const prepareForm = () => {
    if (props.item) {
        form.quote_number = props.item.quote_number;
        form.rate_start_date = props.item.rate_start_date;
        form.rate_end_date = props.item.rate_end_date;
        form.supporting_documents = props.item.supporting_documents;

        form.site = props.item.site;
        form.suburb = props.item.suburb;
        form.equipment = props.item.equipment;

        form.transport_rate = props.item.transport_rate;
        form.wharf_fee = props.item.wharf_fee;
        form.fuel_surcharge = props.item.fuel_surcharge;
        form.energy_surcharge = props.item.energy_surcharge;
        form.booking_fee = props.item.booking_fee;
        form.container_chain_fee = props.item.container_chain_fee;
        form.other_fee = props.item.other_fee;
        form.total_rate_before_au_gst = props.item.total_rate_before_au_gst;
        form.total_rate_after_au_gst = props.item.total_rate_before_au_gst * totalRateCoefficient;

        if (props.item.note) {
            form.note =  props.item.note
        }

        if (props.item.transport_company) {
            form.transport_company = props.item.transport_company.name;
        }

        if (props.item.attachments) {
            form.attachments = props.attachments
        }
    }
}

const updateAttachment = (attachment) => {
    form.supporting_documents = attachment;
}

watch(rateStartDate, (value) => {
    form.rate_end_date = value;
});

watch(totalRateBeforeAuGst, (newValue) => {
    form.total_rate_after_au_gst = (newValue * totalRateCoefficient).toFixed(2);
})

watchEffect(() => {
    const wharfFeeValue = form.wharf_fee;
    const fuelSurchargeValue = form.fuel_surcharge;
    const energySurchargeValue = form.energy_surcharge;
    const containerChainFeeValue = form.container_chain_fee;
    const bookingFeeValue = form.booking_fee;
    const otherFeeValue = form.other_fee;

    form.total_rate_before_au_gst = (
        Number(wharfFeeValue) +
        Number(fuelSurchargeValue) +
        Number(energySurchargeValue) +
        Number(containerChainFeeValue) +
        Number(bookingFeeValue) +
        Number(otherFeeValue)
    ).toFixed(2);
});
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="1000px"
    >
        <template v-slot:activator="{ props }">
            <button
                @click="open"
                v-bind="props"
                :style="button.styles"
                :class="button.classes"
            >
                <slot name="button-icon"></slot>
                {{ button.title }}
            </button>
        </template>

        <form @submit.prevent="submit">
            <v-card>
                <div class="modal-create-user">
                    <h1> {{ button.headerModal }}</h1>
                    <v-btn
                        style="font-size: 35px"
                        class="mdi mdi-close"
                        variant="text"
                        @click="close"
                    ></v-btn>
                </div>

                <v-card-text class="edit-modal-body">
                    <div class="d-inline-flex row g-3 mb-4">
                        <!-- Quote Number -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.quote_number"
                            :error="form.errors.quote_number"
                        >
                            Quote Number
                        </UInput>

                        <!-- Transport Company -->
                        <UCombobox
                            class="col-sm-6"
                            v-model="form.transport_company"
                            :items="models.transport_companies"
                            :error="form.errors.transport_company"
                        >
                            Transport Company
                        </UCombobox>

                        <!-- Rate Start Date -->
                        <UDatePicker
                            v-model="form.rate_start_date"
                            :error="form.errors.rate_start_date"
                            class="col-sm-6"
                        >
                            Rate Start Date
                        </UDatePicker>

                        <!-- Rate End Date -->
                        <UDatePicker
                            v-model="form.rate_end_date"
                            :min-date="form.rate_start_date"
                            :error="form.errors.rate_end_date"
                            class="col-sm-6"
                        >
                            Rate End Date
                        </UDatePicker>

                        <!-- Item -->

                        <!-- Site -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.site"
                            :error="form.errors['item.site']"
                        >
                            Site
                        </UInput>

                        <!-- Suburb -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.suburb"
                            :error="form.errors['item.suburb']"
                        >
                            Suburb
                        </UInput>

                        <!-- Equipment -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.equipment"
                            :error="form.errors['item.equipment']"
                        >
                            Equipment
                        </UInput>

                        <!-- RATE -->

                        <!-- Total Rate Before AU gst -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.total_rate_before_au_gst"
                            :error="form.errors['item.total_rate_before_au_gst']"
                            :step="'0.01'"
                            :type="'number'"
                        >
                            Total Rate Before AU gst (
                        </UInput>

                        <!-- Total Rate After AU gst -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.total_rate_after_au_gst"
                            :error="form.errors['item.total_rate_after_au_gst']"
                            :step="'0.01'"
                            :type="'number'"
                        >
                            Total Rate After AU gst
                        </UInput>

                        <ExpansionPanel
                            :title="'RATE PER QTY'"
                        >
                            <div class="d-inline-flex row g-3 mb-4">
                                <!-- Wharf Fee-->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.wharf_fee"
                                    :error="form.errors['item.wharf_fee']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Wharf Fee
                                </UInput>

                                <!-- Fuel Surcharge -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.fuel_surcharge"
                                    :error="form.errors['item.fuel_surcharge']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Fuel Surcharge
                                </UInput>

                                <!-- Energy Surcharge -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.energy_surcharge"
                                    :error="form.errors['item.energy_surcharge']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Energy Surcharge
                                </UInput>

                                <!-- Booking Fee -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.booking_fee"
                                    :error="form.errors['item.booking_fee']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Booking Fee
                                </UInput>

                                <!-- Container Chain Fee -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.container_chain_fee"
                                    :error="form.errors['item.container_chain_fee']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Container Chain Fee
                                </UInput>

                                <!-- Other Fee -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.other_fee"
                                    :error="form.errors['item.other_fee']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Other Fee
                                </UInput>
                            </div>
                        </ExpansionPanel>

                        <!-- note -->
                        <UInput
                            class="col-sm-12"
                            :type="'textarea'"
                            v-model="form.note.other_note"
                            :error="form.errors['item.note']"
                        >
                            Note
                        </UInput>

                        <hr>

                        <!-- Supporting Document -->
                        <div class="col-sm-12">
                            <label class="form-input-label">Supporting Documents</label>

                            <AttachmentsComponent
                                @validate-error="handleValidateError"
                                :attachments="form.attachments"
                                :on-update-attachment="updateAttachment"
                                :errors="form.errors"
                            />
                        </div>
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
