<script setup>
import InputError from "@/Components/other/InputError.vue";
import {computed, ref, watch} from "vue";
import VInfinityAutocomplete from "@/Components/VComponent/Lists/VInfinityAutocomplete.vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: [Object, String, Number, null],
    items: {
        type: [Object, Array],
        required: true,
        default: [],
    },
    filterKeys: {
        type: Array,
    },
    itemTitle: {
        type: String,
    },
    error: {
        type: [String, undefined],
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    autoSelectFirst: {
        type: Boolean,
        default: false,
    },
    itemTitleUpperCase: {
        type: Boolean,
        default: false,
    },
    apiRouteName: {
        type: String,
        required: true,
    },
    limit: {
        type: Number,
    }
});

let value = ref(props.modelValue);

watch(value, () => {
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
}, {immediate: true});
</script>

<template>
    <div>
        <label class="form-input-label">
            <slot></slot>
        </label>

        <VInfinityAutocomplete
            v-model="value"
            :item-title="itemTitle"
            :itemTitleUpperCase="itemTitleUpperCase"
            :api-route-name="apiRouteName"
            :items="items"
            :limit="limit"
            :multiple="multiple"
            :filter-keys="filterKeys"
        />

        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
