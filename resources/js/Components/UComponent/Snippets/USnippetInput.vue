<script setup>
import {onMounted, ref, watch} from "vue";
import UMultipleInput from "@/Components/UComponent/Form/UMultipleInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditBank from "@/Components/Table/Snippets/Bank/EditBank.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";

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

const items = ref(props.items);

const updatedItem = ref({});

const create = (item) => {
    // if multiple snippet
    if (props.multiple) {
        modalValue.value.push(item);
    } else {
        modalValue.value = item;
    }

    items.value.push(item);
}

const update = (item) => {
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
    // set updated selected
    if (modalValue.value && modalValue.value.length === 1) {
        // if multiple
        updatedItem.value = modalValue.value[0];
    } else if (modalValue.value && typeof modalValue.value === "object") {
        //if single
        updatedItem.value = modalValue.value;
    }
}

watch(modalValue, (newValue) => {
    onUpdate();
    emits('update:modelValue', newValue);

    // if (newValue && typeof newValue === "object" && props.returnId) {
    //     emits('update:modelValue', newValue.id); // return id
    // } else {
    //     console.log('object')
    //     emits('update:modelValue', newValue); // return object
    // }
}, {immediate: true, deep: true})

// update items in list
watch(() => props.items, (newItems) => {
    if (typeof modalValue.value === "number" && props.items) {
        //if just element id
        const foundItem = newItems.find(item => item.id === modalValue.value);

        updatedItem.value = foundItem ? foundItem : null;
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

            :error-messages="error"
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
                <slot name="update" :onUpdate="update" :updatedItem="updatedItem"/>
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
