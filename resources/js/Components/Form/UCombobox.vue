<script setup>
import InputError from "@/Components/other/InputError.vue";
import {onMounted, ref, watch} from "vue";

const emits = defineEmits([
    'update:modelValue',
    'clear',
]);

const props = defineProps({
    modelValue: [Object,String],
    error: {
        type: [String, undefined],
        default: undefined,
    },
    items:{
        type: Object,
        default: [],
    },
    returnObject:{
        type: Boolean,
        default: false,
    },
    itemTitle:{
        type: String,
        default: 'name',
    },
    itemValue:{
        type: String,
        default: 'name',
    },
    multiple:{
        type: Boolean,
        default: false,
    },
    customTitle : {
        type: [Array,Boolean],
        default: false,
    },
    defaultItem:{
        type: [String, Boolean],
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
const getItemText = (item) => {
    return props.customTitle.map(title => {

        const keys = title.split('.');
        let value = item;

        for (const key of keys) {
            if (value[key]){
                value = value[key];
            }
        }
        return value;
    }).join('  -  ');
}

onMounted(()=>{
    if (props.defaultItem && !props.modelValue){
        value.value = props.defaultItem
    }
})
</script>

<template>
    <div v-if="customTitle">
        <label class="form-input-label"><slot></slot></label>
        <v-combobox
            class="nifty-autocomplete"
            v-model="value"
            :items="items"
            :item-title="getItemText"
            :item-value="itemValue"
            variant="outlined"
            :return-object="returnObject"
            :multiple="multiple"
            clearable
            hide-details
            hide-selected
        >
        </v-combobox>
        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
    <div v-else>
        <label class="form-input-label"><slot></slot></label>
        <v-combobox
            class="nifty-autocomplete"
            v-model="value"
            :items="items"
            :item-title="itemTitle"
            :item-value="itemValue"
            variant="outlined"
            clearable
            hide-details
            hide-selected
            :return-object="returnObject"
            :multiple="multiple"
        >
        </v-combobox>
        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
