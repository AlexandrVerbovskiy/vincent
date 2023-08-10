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
    console.log(newStreets)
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
            <span @click.prevent="addStreet" class="mdi mdi-plus add-street">Add new street</span>
        </div>

        <div>
            <div style="display: flex;margin-bottom: 15px;align-items: center;" v-for="(street, index) in streets"
                 :key="index">

                <input
                    v-model="streets[index]"
                    type="text" class="form-control"
                    :placeholder="`Street ${index + 1}`"
                    aria-label="Street"
                >
                <button
                    class="btn btn-danger remove-street-btn"
                    @click.prevent="removeStreet(index)">Remove
                </button>
            </div>
        </div>

        <!--        <InputError-->
        <!--            class="mt-2"-->
        <!--            :message="form.errors.street_names"-->
        <!--        />-->

    </div>
</template>

<style scoped>

</style>
