<script setup>
import {computed, inject, ref, watch, watchEffect} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import AttachmentsComponent from "@/Pages/Tabs/Tables/Parts/AttachmentsComponent.vue";
import UInput from "@/Components/Form/UInput.vue";
import UDatePicker from "@/Components/Form/UDatePicker.vue";
import UCombobox from "@/Components/Form/UCombobox.vue";
import useModels from "@/Components/composables/models.js";
import CustomizeTableColumns from "@/Components/Table/Parts/CustomizeTableColumns.vue";
import ExpansionPanel from "@/Components/ExpansionPanels/ExpansionPanel.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);
const settings = inject('settings');

const {models, getModels} = useModels();

const props = defineProps({
    item: {
        type: Object,
    },
    action: {
        method: {
            type: String,
            required: true,
        },
        route: {
            type: String,
            required: true,
        },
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
const totalRateBeforeAuGst = computed(() => form.item.total_rate_before_au_gst);
const totalRateCoefficient = Number(settings.TOTAL_RATE_COEFFICIENT);

const form = useForm({
    transport_company: null,
    rate_start_date: null,
    rate_end_date: null,
    supporting_documents: null,
    item: {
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
            id: null,
            text: null,
        },
        attachments: [],
    },
});

const submit = () => {
    switch (props.action.method) {
        case 'post':
            return post();
        case 'put':
            return put();
    }
}

const post = () => {
    form.post(route(props.action.route), {
        onSuccess: () => {
            form.reset();
            dialog.value = false;
            loadFromServer();
        }
    });
};

const put = () => {
    form.post(route(props.action.route, {id: props.item.id}), {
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
        if (props.item.item) {
            form.rate_start_date = props.item.rate_start_date;
            form.rate_end_date = props.item.rate_end_date;
            form.supporting_documents = props.item.supporting_documents;

            form.item.site = props.item.item.site;
            form.item.suburb = props.item.item.suburb;
            form.item.equipment = props.item.item.equipment;

            form.item.transport_rate = props.item.item.transport_rate;
            form.item.wharf_fee = props.item.item.wharf_fee;
            form.item.fuel_surcharge = props.item.item.fuel_surcharge;
            form.item.energy_surcharge = props.item.item.energy_surcharge;
            form.item.booking_fee = props.item.item.booking_fee;
            form.item.container_chain_fee = props.item.item.container_chain_fee;
            form.item.other_fee = props.item.item.other_fee;
            form.item.total_rate_before_au_gst = props.item.item.total_rate_before_au_gst;
            form.item.total_rate_after_au_gst = props.item.item.total_rate_before_au_gst * totalRateCoefficient;
        }

        if (props.item.item.note) {
            form.item.note.id = props.item.item.note.id;
            form.item.note.text = props.item.item.note.other_note;
        }

        if (props.item.transport_company) {
            form.transport_company = props.item.transport_company.name;
        }

        if (props.item.attachments) {
            form.item.attachments = props.item.attachments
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
    form.item.total_rate_after_au_gst = (newValue * totalRateCoefficient).toFixed(2);
})

watchEffect(() => {
    const wharfFeeValue = form.item.wharf_fee;
    const fuelSurchargeValue = form.item.fuel_surcharge;
    const energySurchargeValue = form.item.energy_surcharge;
    const containerChainFeeValue = form.item.container_chain_fee;
    const bookingFeeValue = form.item.booking_fee;
    const otherFeeValue = form.item.other_fee;

    form.item.total_rate_before_au_gst = (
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
                        <!-- Transport Company -->
                        <UCombobox
                            class="col-sm-12"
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
                            v-model="form.item.site"
                            :error="form.errors['item.site']"
                        >
                            Site
                        </UInput>

                        <!-- Suburb -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.item.suburb"
                            :error="form.errors['item.suburb']"
                        >
                            Suburb
                        </UInput>

                        <!-- Equipment -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.item.equipment"
                            :error="form.errors['item.equipment']"
                        >
                            Equipment
                        </UInput>

                        <!-- RATE -->

                        <!-- Total Rate Before AU gst -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.item.total_rate_before_au_gst"
                            :error="form.errors['item.total_rate_before_au_gst']"
                            :step="'0.01'"
                            :type="'number'"
                        >
                            Total Rate Before AU gst
                        </UInput>

                        <!-- Total Rate After AU gst -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.item.total_rate_after_au_gst"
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
                                    v-model="form.item.wharf_fee"
                                    :error="form.errors['item.wharf_fee']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Wharf Fee
                                </UInput>

                                <!-- Fuel Surcharge -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.item.fuel_surcharge"
                                    :error="form.errors['item.fuel_surcharge']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Fuel Surcharge
                                </UInput>

                                <!-- Energy Surcharge -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.item.energy_surcharge"
                                    :error="form.errors['item.energy_surcharge']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Energy Surcharge
                                </UInput>

                                <!-- Booking Fee -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.item.booking_fee"
                                    :error="form.errors['item.booking_fee']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Booking Fee
                                </UInput>

                                <!-- Container Chain Fee -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.item.container_chain_fee"
                                    :error="form.errors['item.container_chain_fee']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Container Chain Fee
                                </UInput>

                                <!-- Other Fee -->
                                <UInput
                                    class="col-sm-4"
                                    v-model="form.item.other_fee"
                                    :error="form.errors['item.other_fee']"
                                    :step="'0.01'"
                                    :type="'number'"
                                >
                                    Other Fee
                                </UInput>
                            </div>
                        </ExpansionPanel>

                        <!-- note -->
                        <div class="col-sm-12">
                            <label class="form-input-label">Note</label>
                            <textarea
                                style="min-height: 130px"
                                v-model="form.item.note.text"
                                type="text" class="form-control"
                                placeholder="Note"
                            ></textarea>
                            <InputError
                                class="mt-2"
                                :message="form.errors['item.note']"
                            />
                        </div>
                        <hr>

                        <!-- Supporting Documents -->
                        <div class="col-sm-12">
                            <label class="form-input-label">Supporting Documents</label>

                            <AttachmentsComponent
                                :attachments="form.item.attachments"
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
