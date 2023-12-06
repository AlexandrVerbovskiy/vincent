<script setup>
import UDialog from "@/Components/UComponent/Dialogs/UDialog.vue";
import { ref, watch} from "vue";
import UMultipleInput from "@/Components/UComponent/Form/Inputs/UMultipleInput.vue";

const emits = defineEmits([
    'update:modelValue',
    'close:dialog',
    'open:dialog',
    'save:button'
]);

const props = defineProps({
    titleModal: {
        type: String,
        required: true,
        default: 'Title Modal',
    },
    label: {
        type: String,
        required: true,
        default: 'Label',
    },
    modelValue: [Object],
    error: String,
    closeFormDialog: {
        type: Boolean,
        required: true,
    },
    items: {
        type: Array,
        default: [],
        required: true,
    },
    itemTitle:{
        type: String,
        default:'title',
    },
    multiple: {
        type: Boolean,
        default: false,
    }
})

const value = ref(props.modelValue);

watch(value, () => {
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
});
</script>

<template>
    <UMultipleInput
        :label="label"
        :error="error"
    >
        <!-- select -->
        <v-autocomplete
            class="nifty-autocomplete multi-input-first"
            v-model="value"
            :items="items"
            :item-title="itemTitle"
            variant="outlined"
            hide-details
            clearable
            return-object
            :multiple="multiple"
        >
            <template ref="containerRef" v-slot:selection="{ item, index }">
<!--                <span v-if="index <= 0">1 item selected</span>-->
                <span v-if="index <= 0">{{ value.length }} item(s) selected</span>
            </template>
        </v-autocomplete>

        <!-- add new-->
        <UDialog
            :modal-title="titleModal"
            @save:button="emits('save:button',true)"
            @close-dialog="emits('close:dialog',true)"
            :close-dialog="closeFormDialog"
            save-button
            width="70%"
            button-icon="mdi mdi-plus"
            button-classes="btn btn-secondary create-input-btn"
        >
            <slot></slot>
        </UDialog>
    </UMultipleInput>
</template>

<style scoped>

</style>
