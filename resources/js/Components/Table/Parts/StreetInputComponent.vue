<script setup>
import {onMounted, ref, watch} from "vue";

const props = defineProps({
    errors: Object,
    streets: {
        type: Object,
        default: [],
    },
    onUpdateStreets: Function,
})

const streets = ref([
    '',
]);

const addStreet = () => {
    streets.value.push(""); // Добавление пустой строки для новой формы
};

const removeStreet = index => {
    streets.value.splice(index, 1); // Удаление строки из списка улиц
};

watch(streets, (newStreets) => {
    props.onUpdateStreets(newStreets);
}, {deep: true});

onMounted(() => {
    if (props.streets.length > 0){
        streets.value = props.streets.map(obj => obj.name);
    }
})
</script>

<template>
    <div class="col-sm-12">
        <div style="display: flex;justify-content: space-between;">
            <label class="form-input-label">Streets</label>
            <span v-if="streets.length < 15" @click.prevent="addStreet" class="mdi mdi-plus add-street">Add new street</span>
        </div>

        <div class="mt-4">
            <div style="display: flex;margin-bottom: 15px;align-items: center;" v-for="(street, index) in streets"
                 :key="index">

                <v-text-field
                    v-model="streets[index]"

                    hide-details
                    clearable
                    variant="outlined"
                    class="nifty-input"
                    :label="`Street ${index + 1}`"
                />

                <button
                    class="btn btn-danger remove-street-btn"
                    @click.prevent="removeStreet(index)">Remove
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
