<script setup>
import {ref} from "vue";

const props = defineProps({
    note: {
        type: Object,
    },
    attachments: Object,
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
                    class="mdi mdi-notebook-outline"
                ></button>
            </template>

            <v-card class="p-2">
                <v-card-title> Note </v-card-title>
                <v-card-text>
                    <div class="d-inline-flex row g-3" style="width: 100%">
                        <textarea
                            :value="props.note.other_note"
                            maxlength="10000"
                            type="text"
                            class="form-control min-h-180 h-180"
                            style="min-height: 180px"
                            readonly
                        ></textarea>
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
