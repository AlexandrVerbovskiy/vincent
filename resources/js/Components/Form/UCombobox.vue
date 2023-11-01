<script setup>
import InputError from "@/Components/other/InputError.vue";
import {computed, onMounted, ref, watch} from "vue";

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
    defaultItem:{
        type: [String, Boolean],
        default: false,
    },
    trimSelectedTitle:{
        type: Boolean,
        default: false,
    }
});

const value = ref(props.modelValue);

// watcher on update modal value
watch(value, () => {
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
});
//

onMounted(()=>{
    if (props.defaultItem && !props.modelValue){
        value.value = props.defaultItem
    }
})
</script>

<template>
    <div>
        <label class="form-input-label"><slot></slot></label>
        <v-combobox
            class="nifty-autocomplete"
            no-filter
            v-model="value"
            :items="items"
            :item-title="itemTitle"
            :item-value="itemValue"
            variant="outlined"
            clearable
            hide-details
            :return-object="returnObject"
            :hide-selected="multiple ? false : true"
            :multiple="multiple"
        >
            <template v-if="value && trimSelectedTitle" v-slot:selection="{ item }">
                {{ item.title.length > 15 ? item.title.trim().slice(0, 15) + '... ' : item.title }}
            </template>
        </v-combobox>
        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
