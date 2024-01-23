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
            v-for="(item, index) in items"
            :key="index"
        >
            <div class="d-flex mt-3">
                <div class="ml-8 d-flex align-center"> ETA {{ index }}</div>

                <UInput
                    style="width: 300px"
                    class="ml-8"
                    :type="'number'"
                    v-model="items[index].quantity"
                    :error="error[`ETA.${index}.quantity`]"
                >
                    Quantity
                </UInput>

                <UDatePicker
                    class="ml-8"
                    v-model="items[index].date"
                    :error="error[`ETA.${index}.date`]"
                >
                    Before Date
                </UDatePicker>

                <div class="d-flex align-center">
                    <button
                        class="btn btn-danger ml-8"
                        @click.prevent="removeItem(index)">Remove
                    </button>
                </div>
            </div>

<!--            <div>-->
<!--                <InputError class="error" :message="error[`ETA.${index}.quantity`]"></InputError>-->
<!--                <InputError class="error" :message="error[`ETA.${index}.date`]"></InputError>-->
<!--            </div>-->
        </div>
    </div>
</template>

<style scoped>

</style>
