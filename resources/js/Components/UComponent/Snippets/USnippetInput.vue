<script setup>
import {onMounted, ref, watch} from "vue";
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
    modelValue: [Object, Number],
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
    itemValue: {
        type: String,
        default: 'id',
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
    <UMultipleInput :label="label">
        <!-- select -->
        <v-autocomplete
            class="nifty-autocomplete multi-input-first error-border"
            variant="outlined"

            v-model="value"
            :items="items"
            :item-title="itemTitle"
            :item-value="itemValue"
            :filter-keys="filterKeys"
            :multiple="multiple"
            :error-messages="error"

            clearable
            return-object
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
