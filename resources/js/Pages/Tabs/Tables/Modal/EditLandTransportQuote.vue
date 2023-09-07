<script setup>
import {computed, inject,ref, watch} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm} from "@inertiajs/vue3";

import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css'
import AttachmentsComponent from "@/Pages/Tabs/Tables/Parts/AttachmentsComponent.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);

const props = defineProps({
    item: {
        type: Object,
        default: {
            item: {
                attachments: [],
            }
        }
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

const form = useForm({
    quote_number: '',
    transport_company: '',
    rate_start_date: '',
    rate_end_date: '',
    supporting_documents: '',
    item: {
        item_number: '',
        site: '',
        suburb: '',
        equipment: '',
        transport_rate: '',
        wharf_fee: '',
        fuel_surcharge: '',
        energy_surcharge: '',
        booking_fee: '',
        container_chain_fee: '',
        other_fee: '',
        total_rate_before_au_gst: '',
        total_rate_after_au_gst: '',
        note: {
            id:'',
            text: '',
        },
    },
});

const totalRateCoefficient = 1.1;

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
        form.transport_company = props.item.transport_company;
        form.rate_start_date = props.item.rate_start_date;
        form.rate_end_date = props.item.rate_end_date;
        form.supporting_documents = props.item.supporting_documents;

        form.item.item_number = props.item.item.item_number;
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

        if (props.item.item.note){
            form.item.note.id = props.item.item.note.id;
            form.item.note.text = props.item.item.note.other_note;
        }
    }
}

const updateAttachment = (attachment) => {
    form.supporting_documents = attachment;
}

watch(rateStartDate, (value) => {
    form.rate_end_date = value;
});

watch(totalRateBeforeAuGst, (value) => {
    form.item.total_rate_after_au_gst = (value * totalRateCoefficient).toFixed(2);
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
                        <div class="col-sm-6">
                            <label class="form-input-label">Quote Number</label>
                            <input
                                v-model="form.quote_number"
                                type="text" class="form-control"
                                placeholder="Quote Number"
                                aria-label="Quote Number"
                                autofocus=""
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.quote_number"
                            />
                        </div>
                        <!-- Transport Company -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Transport Company</label>
                            <input
                                v-model="form.transport_company"
                                type="text" class="form-control"
                                placeholder="Transport Company"
                                aria-label="Transport Company"
                                autofocus=""
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.transport_company"
                            />
                        </div>
                        <!-- Rate Start Date -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Rate Start Date</label>
                            <vue-date-picker
                                v-model="form.rate_start_date"
                                week-numbers="iso"
                                teleport-center
                                :enable-time-picker="false"
                                :min-date="new Date()"
                            ></vue-date-picker>
                            <InputError
                                class="mt-2"
                                :message="form.errors.rate_start_date"
                            />
                        </div>
                        <!-- Rate End Date -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Rate End Date</label>
                            <vue-date-picker
                                v-model="form.rate_end_date"
                                week-numbers="iso"
                                teleport-center
                                :min-date="form.rate_start_date"
                                :enable-time-picker="false"
                            ></vue-date-picker>
                            <InputError
                                class="mt-2"
                                :message="form.errors.rate_end_date"
                            />
                        </div>

                        <!-- Item -->
                        <hr>
                            <div class="item-header"> Item </div>

                            <!-- Item Number -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Item Number</label>
                                <input
                                    v-model="form.item.item_number"
                                    type="text" class="form-control"
                                    placeholder="Item Number"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.item_number']"
                                />
                            </div>
                            <!-- Site -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Site</label>
                                <input
                                    v-model="form.item.site"
                                    type="text" class="form-control"
                                    placeholder="Site"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.site']"
                                />
                            </div>
                            <!-- Suburb -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Suburb</label>
                                <input
                                    v-model="form.item.suburb"
                                    type="text" class="form-control"
                                    placeholder="Suburb"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.suburb']"
                                />
                            </div>
                            <!-- Equipment -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Equipment</label>
                                <input
                                    v-model="form.item.equipment"
                                    type="text" class="form-control"
                                    placeholder="Equipment"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.equipment']"
                                />
                            </div>

                        <div class="rate-per-qty">RATE PER QTY</div>
                            <!-- Transport Rate -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Transport Rate</label>
                                <input
                                    v-model="form.item.transport_rate"
                                    type="number"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Transport Rate"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.transport_rate']"
                                />
                            </div>
                            <!-- Wharf Fee-->
                            <div class="col-sm-4">
                                <label class="form-input-label">Wharf Fee</label>
                                <input
                                    v-model="form.item.wharf_fee"
                                    type="number"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Wharf Fee"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.wharf_fee']"
                                />
                            </div>
                            <!-- Fuel Surcharge -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Fuel Surcharge</label>
                                <input
                                    v-model="form.item.fuel_surcharge"
                                    type="number"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Fuel Surcharge"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.fuel_surcharge']"
                                />
                            </div>
                            <!-- Fuel Surcharge -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Fuel Surcharge</label>
                                <input
                                    v-model="form.item.fuel_surcharge"
                                    type="number"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Fuel Surcharge"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.fuel_surcharge']"
                                />
                            </div>
                            <!-- Energy Surcharge -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Energy Surcharge</label>
                                <input
                                    v-model="form.item.energy_surcharge"
                                    type="number"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Energy Surcharge"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.energy_surcharge']"
                                />
                            </div>
                            <!-- Booking Fee -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Booking Fee</label>
                                <input
                                    v-model="form.item.booking_fee"
                                    type="number"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Booking Fee"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.booking_fee']"
                                />
                            </div>
                            <!-- Container Chain Fee -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Container Chain Fee</label>
                                <input
                                    v-model="form.item.container_chain_fee"
                                    type="number"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Container Chain Fee"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.container_chain_fee']"
                                />
                            </div>
                            <!-- Other Fee -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Other Fee</label>
                                <input
                                    v-model="form.item.other_fee"
                                    type="number"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Other Fee"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.other_fee']"
                                />
                            </div>
                            <!-- Total Rate Before AU gst -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Total Rate Before AU gst</label>
                                <input
                                    v-model="form.item.total_rate_before_au_gst"
                                    type="number"
                                    step="0.01"
                                    class="form-control"
                                    placeholder="Total Rate Before AU gst"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.total_rate_before_au_gst']"
                                />
                            </div>
                            <!-- Total Rate After AU gst -->
                            <div class="col-sm-4">
                                <label class="form-input-label">Total Rate After AU gst</label>
                                <input
                                    v-model="form.item.total_rate_after_au_gst"
                                    type="number"
                                    readonly
                                    class="form-control"
                                >
                                <InputError
                                    class="mt-2"
                                    :message="form.errors['item.total_rate_after_au_gst']"
                                />
                            </div>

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
                                :attachments="props.item.attachments"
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
