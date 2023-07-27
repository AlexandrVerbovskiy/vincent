<script setup>
import {ref, watch} from "vue";

const props = defineProps({
    searchItems: {
        type: Object,
    },
    onUpdateSearchValue: {
        type: Function,
    },
    onUpdateSearchField: {
        type: Function,
    },
});

const isUpdating = ref(false);
const searchValue = ref('');
const searchField = ref([]);

const updateSearchValue = (event) => {
    searchValue.value = event.target.value;
    props.onUpdateSearchValue(searchValue.value); // Вызываем функцию переданную через пропс
};

const updateSearchField = (fields) => {
    if (fields.length < 1){
        searchValue.value = '';
    }

    props.onUpdateSearchField(fields);
};

watch(searchField, (newValue) => {
    updateSearchField(newValue);
});
</script>

<template>
    <div class="table-searcher">
        <div class="select-searcher">
            <v-autocomplete
                class="nifty-autocomplete"
                color="blue-grey-lighten-2"
                v-model="searchField"
                :disabled="isUpdating"
                :items="searchItems"
                item-title="name"
                item-value="value"
                variant="outlined"
                multiple
                chips
                clearable
                hide-details
                hide-selected
                closable-chips
            >
                <template v-slot:item="{ props, item }">
                    <v-list-item
                        v-bind="props"
                        :title="item?.raw?.name"
                    ></v-list-item>
                </template>
            </v-autocomplete>
        </div>

        <div class="form-group">
            <input
                style="width: 250px; margin-left: 24px;"
                type="text"
                @input="updateSearchValue"
                v-model="searchValue"
                placeholder="Search in table..."
                class="form-control"
                autocomplete="off"
                :disabled="searchField.length === 0"
            >
        </div>
    </div>
</template>

<style scoped>

</style>
