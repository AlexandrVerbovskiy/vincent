<script setup>
import {ref, computed, inject, watch} from 'vue';

const columns = inject('tableColumns');
const update = inject('updateHeaders');

const items = ref(columns.value.map((item, index) => ({ ...item, position: index })));

const selectedColumns = ref([...items.value]);

const likesAllItem = computed(() => selectedColumns.value.length === items.value.length);
const likesSomeItem = computed(() => selectedColumns.value.length > 0);

const toggle = () => {
    if (likesAllItem.value) {
        selectedColumns.value = [];
    } else {
        selectedColumns.value = [...items.value];
    }
};

watch(selectedColumns, (value) => {

    let sorted = value.sort(function(a, b) {
        return a.position - b.position;
    });

    update(sorted);
})
</script>

<template>
    <div style="width: 185px;">
        <v-select
            class="nifty-autocomplete"
            v-model="selectedColumns"
            :items="items"
            item-title="text"
            label="Customize row"
            variant="outlined"
            return-object
            multiple
            hide-details
        >
            <template v-slot:selection=""></template>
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
