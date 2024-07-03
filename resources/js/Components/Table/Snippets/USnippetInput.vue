<script setup>
import {ref, watch} from "vue";
import UMultipleInput from "@/Components/UComponent/Form/UMultipleInput.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import useSearch from "@/Components/composables/search.js";
import useErrors from "@/Components/composables/errors.js";

const {searchById} = useSearch()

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
        type: [Object, Number],
    },
    filterKeys: {
        type: Array,
        default: [],
    },
    returnId: {
        type: Boolean,
        default: false,
    }
})

const value = ref(props.modelValue);

// update modal value
watch(value, () => {
    emits('update:modelValue', value.value);
})
watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
    modalValue.value = newValue;
});
// ## //

const modalValue = ref(props.modelValue);
const errorMessage = useErrors(props,modalValue)

const items = ref(props.items);

const itemForUpdate = ref({});

const create = (item) => {
    if (props.multiple) {
        // if multiple snippet
        modalValue.value.push(item);
    } else if (props.returnId) {
        // if returnId
        modalValue.value = item.id;
    } else {
        modalValue.value = item;
    }

    items.value.push(item);
}

const updateItemsList = (item) => {
    // search matches
    for (let i = 0; i < props.items.length; i++) {
        if (props.items[i].id === item.id) {
            props.items[i] = item
            modalValue.value = item;
            break;
        }
    }
}

const onDelete = (deletedItems) => {
    items.value = items.value.filter(item => !deletedItems.includes(item.id));
    modalValue.value = [];
}

const onUpdate = () => {
    // set item for update tab

    if (modalValue.value && modalValue.value.length === 1) {
        // if multiple
        itemForUpdate.value = searchById(modalValue.value[0], items.value);
    }else if (modalValue.value && typeof modalValue.value === "object") {
        // if single
        itemForUpdate.value = modalValue.value;
    }else if(props.returnId){
        // if return ID
        itemForUpdate.value = searchById(modalValue.value, items.value);
    }
}

watch(modalValue, (newValue) => {
    onUpdate();
}, {immediate: true, deep: true})

// update items in list
watch(() => props.items, (newItems) => {
    if (typeof modalValue.value === "number" && props.items) {
        //if just element id
        const foundItem = newItems.find(item => item.id === modalValue.value);

        itemForUpdate.value = foundItem ? foundItem : null;
    }

    items.value = newItems;
}, {immediate: true})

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
            :return-object="!returnId "

            :error-messages="errorMessage"
            clearable

        >
            <template v-if="multiple" ref="containerRef" v-slot:selection="{ item, index }">
                <span v-if="index <= 0">{{ value.length }} item(s) selected</span>
            </template>
        </v-autocomplete>


        <OperationSnippetModal>
            <!-- Add new -->
            <OperationItem>
                <slot name="create" :onCreate="create"/>
            </OperationItem>

            <!-- Update -->
            <OperationItem>
                <slot name="update" :onUpdateItemsList="updateItemsList" :itemForUpdate="itemForUpdate"/>
            </OperationItem>

            <!-- Delete-->
            <OperationItem>
                <slot name="delete" :onDelete="onDelete"/>
            </OperationItem>
        </OperationSnippetModal>
    </UMultipleInput>
</template>

<style scoped>

</style>
