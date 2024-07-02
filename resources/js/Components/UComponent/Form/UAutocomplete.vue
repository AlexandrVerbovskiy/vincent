<script setup>
import {ref, watch} from "vue";
import InputError from "@/Components/other/InputError.vue";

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
        default: 'id'
    },
    error: {
        type: [String, undefined],
    },
    returnObject: {
        type: Boolean,
        default: false,
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    hideSelected: {
        type: Boolean,
        default: true,
    },
    autoSelectFirst: {
        type: Boolean,
        default: false,
    },
    defaultItem: {
        type: [Number, Boolean],
        default: false,
    },
    label: {
        type: String,
        default: '',
    },
    clearable: {
        type: Boolean,
        required: false,
    },
    customTitle: {
        type: [Object, Boolean],
        default: false,
    },
    customTitleSeparator:{
        type: String,
    },
    withoutLabel: {
        type: Boolean,
        default: false,
    },
    disabled:{
        type:Boolean,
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
    if (props.defaultItem) {
        value.value = props.items.find(item => item.id === props.defaultItem)
    }

    if (items && items.length > 0 && props.autoSelectFirst && !props.modelValue) {
        value.value = items[0];
    }
},{immediate:true});

//
const getItemText = (item) => {
    return props.customTitle.map(title => {
        let keys = title.split('.');
        let value = item;

        for (let key of keys) {
            if (value[key]) {
                value = value[key];
            } else {
                value = 0;
            }
        }

        return value;
    }).join(props.customTitleSeparator ? props.customTitleSeparator : ', ');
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
            :hide-selected="hideSelected"
            :return-object="returnObject"
            :multiple="multiple"
            :disabled="disabled"
            clearable
        />
        <InputError
            class="mt-2"
            :message="error"
        />
    </div>

    <div v-else>
        <label
            v-if="!label && !withoutLabel"
            class="form-input-label"
        >
            <slot></slot>
        </label>

        <v-autocomplete
            class="nifty-autocomplete"
            v-model="value"
            :items="items"
            :item-title="itemTitle"
            :item-value="itemValue"
            variant="outlined"
            :label="label"
            :error-messages="error"
            clearable
            :hide-selected="hideSelected"
            :return-object="returnObject"
            :multiple="multiple"
            :disabled="disabled"
        >
            <template v-if="multiple" v-slot:selection="{ item, index }">
                <span v-if="index <= 0">{{ value.length }} item(s) selected</span>
            </template>
        </v-autocomplete>
    </div>
</template>

<style scoped>

</style>
