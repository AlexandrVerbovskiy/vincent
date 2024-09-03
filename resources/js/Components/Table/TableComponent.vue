<script setup>
import Vue3EasyDataTable from "vue3-easy-data-table";
import {inject, onMounted, provide, ref, watch} from "vue";
import HeaderTab from "@/Components/Table/Parts/HeaderTab.vue";
import ExportTableButton from "@/Components/Table/Buttons/ExportTableButton.vue";
import useTypes from "@/Components/composables/types.js";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import CustomizeTableColumns from "@/Components/Table/Parts/CustomizeTableColumns.vue";
import debounce from "lodash.debounce";
import {isArray} from "lodash";

const routes = inject('routes');
const {types, getTypes} = useTypes();

const emits = defineEmits([
    'update:selectedItems',
    'update:clearSelectedItems',
    'clickRow',
])

const props = defineProps({
    clearSelectedItems: {
        type: Boolean,
        default: false,
    },
    selectedItems: {
        type: Array,
        default: [],
    },
    multiselect: {
        type: Boolean,
        default: true,
    },
    tableTitle: {
        type: String,
        required: true,
    },
    headers: {
        type: Array,
        required: true,
    },
    searchItems: {
        type: Array,
        required: true,
    },
    filters: {
        type: [Object, null],
        default: {},
    },
    customSlots: {
        type: Array,
    },
    checkbox: Boolean,
    expectedTypes: Array,
});

const headers = ref(props.headers);
const updatedTableColumns = ref(props.headers);

const loading = ref(false);
const itemsSelected = ref([]);
const searchField = ref([]);
const filters = ref(props.filters)
const searchValue = ref('');
const checkBoxes = ref([]);
const items = ref([]);

const serverItemsLength = ref(0);

const serverFilters = ref({});

const serverOptions = ref({
    page: 1,
    rowsPerPage: 15,
    sortBy: 'id',
    sortType: 'desc',
    searchValue: {},
    checkBoxes: {},
});

const loadFromServer = async () => {

    updateServerOptions();

    if (searchValue.value === null) {
        serverOptions.value.searchValue = {};
    }

    loading.value = true;

    try {
        let response = await axios.post(route(routes.get), serverOptions.value);
        items.value = response.data.data;
        serverItemsLength.value = response.data.total;
    } catch (error) {
        console.error("Error loading data from the server:", error);
    }

    loading.value = false;
};

watch(searchField, debounce((newValue) => {
    searchField.value = newValue;

    if (searchValue.value) {
        loadFromServer();
    }
}, 1000))

const updateServerOptions = () => {
    let arrayFields = Object.values(searchField.value);
    let allFields = props.searchItems.map(item => item.value);

    if (arrayFields.length > 0) {
        serverOptions.value.searchValue = prepareSearchValues(arrayFields);
    } else if (searchValue.value) {
        serverOptions.value.searchValue = prepareSearchValues(allFields);
    }

    serverOptions.value.checkBoxes = checkBoxes.value;
}

const prepareSearchValues = (array) => {

    return array.reduce((obj, key) => {
        if (!Array.isArray(obj.multipleColumns)) {
            obj.multipleColumns = [];
        }

        if (isArray(key)) {
            obj.multipleColumns.push({
                search: searchValue.value,
                columns: key,
            });
        } else {
            obj[key] = searchValue.value;
        }

        return obj;
    }, {})

}

const updateHeaders = (val) => {
    updatedTableColumns.value = val;
}

const previousRow = ref();

const clickRow = (item, event) => {
    const clickedRow = event.currentTarget;

    if (previousRow.value) {
        previousRow.value.classList.remove('selected-table-row');
    }

    clickedRow.classList.add('selected-table-row');
    previousRow.value = clickedRow;

    emits('clickRow', item)
};

const resetClickedRow = () => {
    if (previousRow.value) {
        previousRow.value.classList.remove('selected-table-row');
        previousRow.value = null;
    }
}

function searchSortByValue(objects, name) {
    for (let i = 0; i < objects.length; i++) {
        if (objects[i].value === name) {
            return objects[i].sortBy;
        }
    }

    return false;
}

// watcher for checkbox change
watch(checkBoxes, debounce((newValue) => {
    checkBoxes.value = newValue;
    loadFromServer();
}, 1000));

// watcher for search value
watch(searchValue, debounce((val) => {
    if (searchValue.value){
        if (searchValue.value.trim().length){
            loadFromServer();
        }
    }else {
        loadFromServer();
    }
}, 1000))

// watcher for filters
watch(filters.value, (value) => {
    serverFilters.value = value;
    serverOptions.value.filters = value;
    loadFromServer();
})

// watcher for change server options ( filtering or sorting)
watch(serverOptions, (value) => {
    let sortByValue = searchSortByValue(props.headers, value.sortBy);

    serverOptions.value.filters = serverFilters.value;

    if (sortByValue) {
        serverOptions.value.sortBy = sortByValue;
        serverOptions.value.sortType = value.sortType;
    } else if (value.sortBy && value.sortType) {
        serverOptions.value.sortBy = value.sortBy;
        serverOptions.value.sortType = value.sortType;
    } else {
        serverOptions.value.sortBy = 'id';
        serverOptions.value.sortType = 'desc';
    }

    loadFromServer();
});

// watcher for select item (if set multiselect)
watch(itemsSelected, (value) => {
    emits('update:selectedItems', value)
}, {immediate: true});

// clear selected items by props
watch(() => props.clearSelectedItems, (condition) => {
    if (condition) {
        itemsSelected.value = [];
        emits('update:clearSelectedItems', false)
    }
});

// initial load
onMounted(() => {
    loadFromServer();
    getTypes(props.expectedTypes);
})

provide('loadFromServer', loadFromServer);

// update customize header
provide('headers', headers);
provide('updatedTableColumns', updatedTableColumns);
provide('updateHeaders', updateHeaders);
</script>

<template>
    <HeaderTab :title="tableTitle">
        <slot v-if="previousRow" name="item-information"></slot>
    </HeaderTab>

    <div class="custom-table">
        <div class="table-top d-flex">
            <CustomizeTableColumns/>

            <div style="padding-right: 0px !important;"
                 class="input-searcher p-2">
                <v-autocomplete
                    class="nifty-autocomplete"
                    v-model="searchField"
                    :items="searchItems"
                    item-title="name"
                    item-value="value"
                    variant="outlined"
                    label="Search by..."
                    multiple
                    clearable
                    hide-details
                >
                    <template v-slot:selection="{ item, index }">
                        <span v-if="index <= 0">{{ searchField.length }} item(s) selected</span>
                    </template>
                </v-autocomplete>
            </div>

            <div class="input-searcher p-2">
                <UInput
                    class="nifty-autocomplete"
                    v-model="searchValue"
                    label="Search in table..."
                    hide-details
                >
                </UInput>
            </div>

            <div v-if="checkbox" class="d-flex" style="margin-left: auto">
                <v-checkbox
                    color="#1f3c5a"
                    v-for="type in types"
                    :key="type.id"
                    v-model="checkBoxes"
                    :value="type.title"
                    hide-details
                >
                    <template v-slot:label>
                        <span style="color: black">{{ type.title }}</span>
                    </template>
                </v-checkbox>
            </div>

            <div class="d-flex ml-auto">
                <ExportTableButton
                    v-model:server-options="serverOptions"
                    :table-title="tableTitle"
                />
                <slot name="header-table"></slot>
            </div>
        </div>

        <!--   With multiselect   -->
        <Vue3EasyDataTable
            v-if="multiselect"
            v-model:server-options="serverOptions"
            v-model:items-selected="itemsSelected"
            :server-items-length="serverItemsLength"
            :loading="loading"
            :items="items"
            :headers="updatedTableColumns"
            :rows-per-page="15"
            :rows-items="[15,30,50,75,100]"
            buttons-pagination
            show-index
        >
            <template v-for="slotName in customSlots" v-slot:[slotName]="item">
                <slot :name="slotName" :item="item"></slot>
            </template>
        </Vue3EasyDataTable>

        <!--   Without multiselect   -->
        <Vue3EasyDataTable
            v-else
            v-model:server-options="serverOptions"
            :server-items-length="serverItemsLength"
            :loading="loading"
            :items="items"
            :headers="updatedTableColumns"
            :rows-per-page="15"
            :rows-items="[15,30,50,75,100]"
            buttons-pagination
            show-index
            @click-row="clickRow"
            @update-page-items="resetClickedRow"
        >
            <template #header="header" style="display: flex;">
                {{ header.text }}
            </template>

            <template v-for="slotName in customSlots" v-slot:[slotName]="item">
                <slot :name="slotName" :item="item"></slot>
            </template>
        </Vue3EasyDataTable>
    </div>
</template>
