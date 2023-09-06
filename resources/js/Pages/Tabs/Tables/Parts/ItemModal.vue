<script setup>
import {ref} from "vue";
import InputError from "@/Components/other/InputError.vue";

const props = defineProps({
    item: Object,
    title: {
        type: String,
        default: 'Item',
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
                        <!-- Item Number -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Item Number</label>
                            <input
                                v-model="props.item.item.item_number"
                                type="text"
                                class="form-control"
                                placeholder="Item Number"
                                readonly
                            >
                        </div>
                        <!-- Site -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Site</label>
                            <input
                                v-model="props.item.item.site"
                                type="text"
                                class="form-control"
                                placeholder="Site"
                                readonly
                            >
                        </div>
                        <!-- Suburb -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Suburb</label>
                            <input
                                v-model="props.item.item.suburb"
                                type="text"
                                class="form-control"
                                placeholder="Suburb"
                                readonly
                            >
                        </div>
                        <!-- Equipment -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Equipment</label>
                            <input
                                v-model="props.item.item.equipment"
                                type="text"
                                class="form-control"
                                placeholder="Equipment"
                                readonly
                            >
                        </div>

                        <!-- Transport Rate -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Transport Rate</label>
                            <input
                                v-model="props.item.item.transport_rate"
                                type="number"
                                class="form-control"
                                placeholder="Transport Rate"
                                readonly
                            >
                        </div>
                        <!-- Wharf Fee-->
                        <div class="col-sm-4">
                            <label class="form-input-label">Wharf Fee</label>
                            <input
                                v-model="props.item.item.wharf_fee"
                                type="number"
                                class="form-control"
                                placeholder="Wharf Fee"
                                readonly
                            >
                        </div>
                        <!-- Fuel Surcharge -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Fuel Surcharge</label>
                            <input
                                v-model="props.item.item.fuel_surcharge"
                                type="number"
                                class="form-control"
                                placeholder="Fuel Surcharge"
                                readonly
                            >
                        </div>
                        <!-- Fuel Surcharge -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Fuel Surcharge</label>
                            <input
                                v-model="props.item.item.fuel_surcharge"
                                type="number"
                                class="form-control"
                                placeholder="Fuel Surcharge"
                                readonly
                            >
                        </div>
                        <!-- Energy Surcharge -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Energy Surcharge</label>
                            <input
                                v-model="props.item.item.energy_surcharge"
                                type="number"
                                class="form-control"
                                placeholder="Energy Surcharge"
                                readonly
                            >
                        </div>
                        <!-- Booking Fee -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Booking Fee</label>
                            <input
                                v-model="props.item.item.booking_fee"
                                type="number"
                                class="form-control"
                                placeholder="Booking Fee"
                                readonly
                            >
                        </div>
                        <!-- Container Chain Fee -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Container Chain Fee</label>
                            <input
                                v-model="props.item.item.container_chain_fee"
                                type="number"
                                class="form-control"
                                placeholder="Container Chain Fee"
                                readonly
                            >
                        </div>
                        <!-- Other Fee -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Other Fee</label>
                            <input
                                v-model="props.item.item.other_fee"
                                type="number"
                                class="form-control"
                                placeholder="Other Fee"
                                readonly
                            >
                        </div>
                        <!-- Total Rate Before AU gst -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Total Rate Before AU gst</label>
                            <input
                                v-model="props.item.item.total_rate_before_au_gst"
                                type="number"
                                class="form-control"
                                placeholder="Total Rate Before AU gst"
                                readonly
                            >
                        </div>
                        <!-- Total Rate After AU gst -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Total Rate After AU gst</label>
                            <input
                                v-model="props.item.item.total_rate_after_au_gst"
                                type="number"
                                class="form-control"
                                readonly
                            >
                        </div>

                        <!-- note -->
                        <div class="col-sm-12">
                            <label class="form-input-label">Note</label>
                            <textarea
                                readonly
                                style="min-height: 130px"
                                v-model="props.item.item.note.other_note"
                                type="text" class="form-control"
                                placeholder="Note"
                            ></textarea>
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
