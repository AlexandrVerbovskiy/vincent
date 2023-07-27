<script setup>
import {ref} from "vue";

const props = defineProps({
    text: String,
    title: String,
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
                    class="mdi mdi-information-slab-circle-outline"
                ></button>
            </template>

            <v-card class="p-2">
                <v-card-title> Other Information </v-card-title>
                <v-card-text>
                    {{ text }}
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
