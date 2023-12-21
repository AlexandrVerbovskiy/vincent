<script setup>
import {ref, watch} from "vue";
import UMultipleInput from "@/Components/UComponent/Form/UMultipleInput.vue";

const emits = defineEmits([
    'update:modelValue',
    'close:dialog',
    'open:dialog',
    'save:button'
]);

const props = defineProps({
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
    itemTitle: {
        type: String,
        default: 'title',
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    item: {
        type: Object,
    },
    filterKeys: {
        type: Array,
        default: [],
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
    >
        <!-- select -->
        <v-autocomplete
            class="nifty-autocomplete multi-input-first error-border"
            v-model="value"
            :items="items"
            :item-title="itemTitle"
            :filter-keys="filterKeys"
            variant="outlined"
            clearable
            return-object
            :multiple="multiple"
            :error-messages="error"
        >
            <template v-if="multiple" ref="containerRef" v-slot:selection="{ item, index }">
                <span v-if="index <= 0">{{ value.length }} item(s) selected</span>
            </template>
        </v-autocomplete>

        <slot></slot>
    </UMultipleInput>
</template>

<style scoped>

</style>
