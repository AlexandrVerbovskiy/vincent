<script setup>
import {onMounted, ref, watch} from "vue";
import useTypes from "@/Components/composables/types.js";
import CustomizeTableColumns from "@/Components/Table/Parts/CustomizeTableColumns.vue";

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
    onUpdateCheckboxesValue: {
        type: Function,
    },
    checkbox: Boolean,
    expectedTypes:{
        type: Array,
        required: true,
    }
});

const {types, getTypes} = useTypes();

const isUpdating = ref(false);
const searchValue = ref('');
const searchField = ref([]);
const checkBoxes = ref({});

const updateSearchValue = (event) => {
    searchValue.value = event.target.value;
    props.onUpdateSearchValue(searchValue.value); // Вызываем функцию переданную через пропс
};

const updateSearchField = (fields) => {
    props.onUpdateSearchField(fields);
};

const updateCheckBoxes = () => {
    props.onUpdateCheckboxesValue(checkBoxes.value); // Вызываем функцию переданную через пропс
};

watch(searchField, (newValue) => {
    updateSearchField(newValue);
});

watch(checkBoxes.value, (newValue) => {
    updateCheckBoxes(newValue)
});

onMounted(() => {
    getTypes(props.expectedTypes);
})
</script>

<template>
    <v-expansion-panels style="margin-bottom: 10px">
        <v-expansion-panel>
            <v-expansion-panel-title
                expand-icon="mdi mdi-filter-cog-outline"
                collapse-icon="mdi-minus"
            />
            <v-expansion-panel-text>
                <div class="table-searcher">
                    <div class="type-select">
                        <CustomizeTableColumns/>
                        <div class="table-check-box" v-if="checkbox">
                            <div style="font-family: 'Ubuntu', sans-serif; font-size: 14px;font-weight: bold">
                                Selection:
                            </div>
                            <v-checkbox
                                v-for="type in types"
                                :key="type.id"
                                v-model="checkBoxes[type.title]"
                                :label="type.title"
                                hide-details
                            ></v-checkbox>
                        </div>
                    </div>

                    <div class="table-search-container">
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
                                label="search by ..."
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
                        <div class="input-searcher">
                            <input
                                type="text"
                                @input="updateSearchValue"
                                v-model="searchValue"
                                placeholder="Search in table..."
                                class="form-control"
                                autocomplete="off"
                            >
                        </div>
                    </div>
                </div>
            </v-expansion-panel-text>
        </v-expansion-panel>
    </v-expansion-panels>

</template>

<style scoped>

</style>
