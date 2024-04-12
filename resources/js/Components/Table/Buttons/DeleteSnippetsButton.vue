<script setup>
import {useForm} from "@inertiajs/vue3";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import {watch} from "vue";

const emits = defineEmits([
    'on:delete',
])

const props = defineProps({
    selectedItems: {
        type: [Object, Number, undefined],
    },
    routeName: {
        type: String,
        required: true,
    },
    disabled: Boolean,
    tooltip: {
        type: String,
        default: 'Need to select items',
    }
})

let form = useForm({
    items_id: [],
});

const destroy = () => {
    if (confirm("Are you sure you want to Delete")) {
        form.delete(route(props.routeName), {
            onSuccess: () => {
                emits('on:delete', form.items_id)
            }
        })
    }
}

//watch for update selected id
watch(() => props.selectedItems, (newValue) => {
    if (newValue && newValue.length) {
        form.items_id = newValue.map(item => item.id);
    } else if (newValue) {
        if (typeof newValue === "object"){
            form.items_id = [newValue.id];
        }else {
            form.items_id = [newValue];
        }
    } else {
        form.items_id = [];

    }
}, {immediate: true})
</script>

<template>
    <OperationButton
        @click="destroy()"
        :disabled="disabled"
        :tooltip="tooltip"
        icon="mdi mdi-trash-can-outline"
    >
        Delete
    </OperationButton>
</template>

<style scoped>

</style>
