<script setup>
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import {ref, watch} from "vue";

const emits = defineEmits([
    'update:dialog',
])

const props = defineProps({
    dialog: Boolean,
    button: {
        type: Object,
        required: true,
    },
    width: {
        type: String,
        default: '80',
    },
    disabled: Boolean,
    buttonTooltip: String,
})

const dialog = ref(props.dialog);

watch(dialog, () => {
    emits('update:dialog', dialog.value);
})

watch(() => props.dialog, (newValue) => {
    dialog.value = newValue;
});
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        :width="width + '%'"
    >
        <template v-slot:activator="{ props }">
            <OperationButton
                v-bind="props"
                :icon="button.icon"
                :style="button.styles"
                :class="button.class"
                :disabled="disabled"
                :tooltip="buttonTooltip"
            >
                {{ button.title }}
            </OperationButton>
        </template>

        <slot></slot>
    </v-dialog>
</template>

<style scoped>

</style>
