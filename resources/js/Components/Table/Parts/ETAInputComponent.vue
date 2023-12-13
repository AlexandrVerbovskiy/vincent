<script setup>
import {onMounted, ref, watch} from "vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import InputError from "@/Components/other/InputError.vue";

const emits = defineEmits([
    'updateItem',
])

const props = defineProps({
    error: [Object, String],
    items: {
        type: Object,
        default: [],
    },
})

const items = ref({
    1: {
        title: "",
        date: "",
    },
});

const addItem = () => {
    const newIndex = Object.keys(items.value).length + 1;
    items.value[newIndex] = {
        title: "",
        date: "",
    };
};

const removeItem = (index) => {
    delete items.value[index];

    // После удаления элемента, пересчитываем ключи
    const newItems = {};
    let newIndex = 1;
    for (const key in items.value) {
        newItems[newIndex] = items.value[key];
        newIndex++;
    }
    items.value = newItems;
};

watch(items, (newItem) => {
    emits('updateItem', items);
}, {deep: true});


onMounted(() => {
    if (props.items && Object.keys(props.items).length > 0) {
        items.value = {...props.items};
    }
})
</script>

<template>
    <div class="col-sm-12">
        <div style="display: flex;justify-content: space-between;">
            <h3>ETA</h3>
            <span @click.prevent="addItem" class="mdi mdi-plus add-street">Add new ETA</span>
        </div>

        <div
            style="display: flex;align-items: flex-end"
            v-for="(item, index) in items"
            :key="index"
            class="mt-3"
        >
            <div class="ml-8 mb-2"> ETA {{ index }}</div>

            <UInput
                class="ml-8"
                :type="'number'"
                :hide-details="true"
                v-model="items[index].quantity"
            >
                Quantity
            </UInput>

            <UDatePicker
                class="ml-8"
                v-model="items[index].date"
            >
                Before Date
            </UDatePicker>

            <button
                class="btn btn-danger ml-8"
                @click.prevent="removeItem(index)">Remove
            </button>
        </div>
        <InputError
            class="mt-2 error"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
