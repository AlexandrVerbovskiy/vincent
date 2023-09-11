<script setup>
import {ref} from "vue";

const props = defineProps({
    rate_information: Object,
    title: {
        type: String,
        default: 'Rate Information',
    },
});

const dialog = ref(false);
</script>

<template>
    <div class="text-center">
        <v-dialog
            v-model="dialog"
            width="40%"
        >
            <template v-slot:activator="{ props }">
                <button
                    v-bind="props"
                    style="font-size: 24px;"
                    class="mdi mdi-information-slab-circle-outline hover-item"
                ></button>
            </template>

            <v-card class="p-2">
                <v-card-title> {{ title }} </v-card-title>
                <v-card-text>
                    <div class="d-inline-flex row g-3 mb-4">
                        <!-- Shipping Line Code -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Shipping Line Code</label>
                            <input
                                readonly
                                v-model="rate_information.shipping_line_code"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Shipping Line Name -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Shipping Line Name</label>
                            <input
                                readonly
                                v-model="rate_information.shipping_line_name"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Rate Start Date -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Rate Start Date</label>
                            <input
                                readonly
                                v-model="rate_information.rate_start_date"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Rate End Date -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Rate End Date</label>
                            <input
                                readonly
                                v-model="rate_information.rate_end_date"
                                type="text"
                                class="form-control"
                            >
                        </div>

                        <!-- Quote Contract Reference -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Quote Contract Reference</label>
                            <input
                                readonly
                                v-model="rate_information.quote_contract_reference"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Routing Party -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Routing Party</label>
                            <input
                                readonly
                                v-model="rate_information.routing_party"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Origin Country -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Origin Country</label>
                            <input
                                readonly
                                v-model="rate_information.origin_country"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Load Port Code -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Load Port Code</label>
                            <input
                                readonly
                                v-model="rate_information.load_port_code"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Load Port Name -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Load Port Name</label>
                            <input
                                readonly
                                v-model="rate_information.load_port_name"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Transshipment Port Code -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Transshipment Port Code</label>
                            <input
                                readonly
                                v-model="rate_information.transshipment_port_code"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Transshipment Port Name -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Transshipment Port Name</label>
                            <input
                                readonly
                                v-model="rate_information.transshipment_port_name"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Destination Port Code -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Destination Port Code</label>
                            <input
                                readonly
                                v-model="rate_information.destination_port_code"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Destination Country -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Destination Country</label>
                            <input
                                readonly
                                v-model="rate_information.destination_country"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Free Time Port of Loading -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Free Time Port of Loading</label>
                            <input
                                readonly
                                v-model="rate_information.free_time_port_of_loading"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Commodity -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Commodity</label>
                            <input
                                readonly
                                v-model="rate_information.commodity"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Container Size -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Container Size</label>
                            <input
                                readonly
                                v-model="rate_information.container_size"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Container Type -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Container Type</label>
                            <input
                                readonly
                                v-model="rate_information.container_type"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Rate Types -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Rate Types</label>
                            <input
                                readonly
                                v-model="rate_information.rate_types"
                                type="text"
                                class="form-control"
                                placeholder="Rate Types"
                            >
                        </div>
                        <!-- Per Container Shipment -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Per Container Shipment</label>
                            <input
                                readonly
                                v-model="rate_information.per_container_shipment"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Currency -->
                        <div class="col-sm-3">
                            <label class="form-input-label">Currency</label>
                            <input
                                readonly
                                v-model="rate_information.currency"
                                type="text"
                                class="form-control"
                            >
                        </div>
                        <!-- Amount -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Amount</label>
                            <input
                                readonly
                                v-model="rate_information.amount"
                                type="number"
                                step="1"
                                class="form-control"
                            >
                        </div>
                    </div>
                </v-card-text>
                <v-card-actions
                    class="info-modal-footer"
                >
                    <button type="button" @click="dialog = false" class="btn btn-primary">Close</button>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<style scoped>

</style>
