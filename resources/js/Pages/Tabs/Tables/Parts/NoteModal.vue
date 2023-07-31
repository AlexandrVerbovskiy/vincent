<script setup>
import {ref} from "vue";

const props = defineProps({
    text: String,
});

const dialog = ref(false);
</script>

<template>
    <div class="text-center">
        <v-dialog
            v-model="dialog"
            width="600px"
        >
            <template v-slot:activator="{ props }">
                <button
                    v-bind="props"
                    style="font-size: 24px;"
                    class="mdi mdi-note-text-outline hover-item"
                ></button>
            </template>

            <v-card class="p-2">
                <v-card-title> Internal Note </v-card-title>
                <v-card-text>
                     <textarea
                         readonly
                         type="text"
                         class="form-control min-h-180 h-180"
                         placeholder="Other Information"
                         aria-label="Other Information"
                         style="min-height: 180px"
                     >{{ text }}</textarea>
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
