<script setup>
import InputError from "@/Components/other/InputError.vue";
import {computed, ref, watch} from "vue";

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
    itemTitle: {
        type: String,
        default: 'name',
    },
    itemValue: {
        type: String,
        default: 'name'
    },
    error: {
        type: [String, undefined],
    },
    returnObject: {
        type: Boolean,
        default: false,
    },
    multiple:{
        type: Boolean,
        default: false,
    },
    hideSelected:{
        type: Boolean,
        default: true,
    },
    autoSelectFirst: {
        type: Boolean,
        default: false,
    },
    customTitleUpperCase:{
        type: Boolean,
        default: false,
    },
    customTitle : {
        type: [Object,Boolean],
        default: false,
    },
    defaultItem:{
        type: [Number,Boolean],
        default: false,
    }
});

let value = ref(props.modelValue);

watch(value, () => {
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
});

// auto-select-first element
watch(() => props.items, (items) => {

    if (props.defaultItem){
        value.value = props.items.find(item => item.id === props.defaultItem)
    }

    if (items && items.length > 0 && props.autoSelectFirst && !props.modelValue) {
        value.value = items[0];
    }
});

const getItemText = (item) => {
    return props.customTitle.map(title => {
        let keys = title.split('.');
        let value = item;

        for (let key of keys) {
            if (value[key]){
                value = value[key];
            }
        }

        if (props.customTitleUpperCase && value) {
            value = value.toUpperCase();
        }

        return value;
    }).join(', ');
}
</script>

<template>
    <div v-if="customTitle">
        <label class="form-input-label">
            <slot></slot>
        </label>
        <v-autocomplete
            class="nifty-autocomplete"
            v-model="value"
            :items="items"
            :item-title="getItemText"
            :item-value="itemValue"
            variant="outlined"
            hide-details
            clearable
            :hide-selected="hideSelected"
            :return-object="returnObject"
            :multiple="multiple"
        >
            <template v-slot:selection="{ item }">
                {{ item.title.length > 40 ? item.title.trim().slice(0, 40) + '... ' : item.title }}
            </template>
        </v-autocomplete>
        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
    <div v-else>
        <label class="form-input-label">
            <slot></slot>
        </label>
        <v-autocomplete
            class="nifty-autocomplete"
            v-model="value"
            :items="items"
            :item-title="itemTitle"
            :item-value="itemValue"
            variant="outlined"
            hide-details
            clearable
            :hide-selected="hideSelected"
            :return-object="returnObject"
            :multiple="multiple"
        >
            <template v-slot:selection="{ item }">
                {{ item.title.length > 40 ? item.title.trim().slice(0, 40) + '... ' : item.title }}
            </template>
        </v-autocomplete>
        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
