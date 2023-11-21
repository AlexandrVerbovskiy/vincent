<script setup>
import {ref, computed, inject, watch, onMounted} from 'vue';

const tableHeaders = inject('headers');
const updatedColumns = inject('updatedTableColumns');
const update = inject('updateHeaders');

const headers = ref(tableHeaders.value.map((item, index) => ({...item, position: index})));
const selectedColumns = ref([]);

const staticItems = ref([]);

const staticColumns = ref([
    '-/-',
]);


const likesAllItem = computed(() => selectedColumns.value.length === headers.value.length);
const likesSomeItem = computed(() => selectedColumns.value.length > 0);

const toggle = () => {
    if (likesAllItem.value) {
        selectedColumns.value = [headers.value[0]];
    } else {
        selectedColumns.value = [...headers.value];
    }
};

watch(selectedColumns, (value) => {
    console.log(value);

    let sorted = value.sort(function (a, b) {
        return a.position - b.position;
    });

    update(sorted);
})

onMounted(() => {

    if (headers.value.length > updatedColumns.value.length){
        selectedColumns.value = updatedColumns.value;
    }else{
        selectedColumns.value = headers.value;
    }

    // selectedColumns.value.shift();

    // items.value.forEach((item, index) => {
    //     // Проверка наличия значения в массиве staticColumns
    //     if (staticColumns.value.includes(item.text) && staticItems.value.some(staticItem => staticItem.text === item.text)) {
    //         // Удаление элемента из items.value
    //         items.value.splice(index, 1);
    //
    //         // Добавление элемента в staticItems
    //         staticItems.value.push(item);
    //     };
    // });
});
</script>

<template>
    <div style="width: 185px;">
        <v-select
            class="nifty-autocomplete"
            v-model="selectedColumns"
            :items="headers"
            item-title="text"
            label="Customize row"
            variant="outlined"
            return-object
            multiple
            hide-details
        >
            <template v-slot:selection="data">
                <div v-if="headers.length < 2">
                    {{ data.item }}
                </div>

                <div v-else-if="data.index === 0">
                    {{ `${selectedColumns.length} colums selected` }}
                </div>
            </template>

            <template v-slot:prepend-item>
                <v-list-item
                    title="Select All"
                    @click="toggle"
                >
                    <template v-slot:prepend>
                        <v-checkbox-btn
                            :color="likesSomeItem ? 'indigo-darken-4' : undefined"
                            :indeterminate="likesSomeItem && !likesAllItem"
                            :model-value="likesAllItem"
                        ></v-checkbox-btn>
                    </template>
                </v-list-item>

                <v-divider class="mt-2"></v-divider>
            </template>
        </v-select>
    </div>
</template>

<style scoped>

</style>
