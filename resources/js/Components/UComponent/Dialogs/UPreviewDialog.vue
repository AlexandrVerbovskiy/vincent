<script setup>
import {ref, inject, watch} from "vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import usePreviewButton from "@/Components/composables/buttons/preview.js";

const routes = inject('routes');
const props = defineProps({
    itemId: {
        type: Number,
    },
    width: {
        type: Number,
        default: 40,
    }
})

const dialog = ref(false);

const view = ref('');

const open = () => {
    axios.get(`${routes.preview}/${props.itemId}`)
        .then(response => {
            view.value = response.data.view;
        })
        .catch(error => {
        });
};

const {previewButton} = usePreviewButton()
</script>

<template>
    <v-dialog
        v-model="dialog"
        :width="`${width}%`"
    >
        <template v-slot:activator="{ props }">
            <OperationButton
                @click="open"
                v-bind="props"
                :icon="previewButton.icon"
                :style="previewButton.styles"
                :class="previewButton.class"
            >
                {{ previewButton.title }}
            </OperationButton>
        </template>

        <v-card style="padding: 7px;min-height: 95vh">
            <v-card-text class="edit-modal-body">
                <div id="preview-container" style="position: relative; min-height: 100%;" v-html="view"></div>
            </v-card-text>
        </v-card>

    </v-dialog>
</template>

<style scoped>

</style>
