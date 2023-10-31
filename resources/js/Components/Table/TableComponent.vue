<script setup>
import Vue3EasyDataTable from "vue3-easy-data-table";
import {inject, provide, ref, watch} from "vue";
import HeaderTab from "@/Components/Table/Parts/HeaderTab.vue";
import TableSearcher from "@/Components/Table/Parts/TableSearcher.vue";
import ExportTableButton from "@/Components/Buttons/ExportTableButton.vue";

const routes = inject('routes');

const props = defineProps({
    multiselect: {
        type: Boolean,
        default: true,
    },
    onItemsSelectedChange: {
        type: Function,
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
        type: [ Object, null ],
        default: {},
    },
    customSlots: {
        type: Array,
    },
    updateFromServer: {
        type: Function,
    },
    checkbox: Boolean,
    expectedTypes: Array,
});
const updated = ref(null);

const tableColumns = ref(props.headers);

const timer = ref(false);

const loading = ref(false);
const itemsSelected = ref([]);
const searchField = ref({});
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

    if (searchValue.value.length < 1) {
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

const onSearchFieldUpdated = (newValue) => {
    if (searchField.value.length !== newValue.length && searchValue.value.length >= 1) {
        searchField.value = newValue;
        loadFromServer();
    } else {
        searchField.value = newValue;
    }
};
const onUpdatedCheckboxes = (newValue) => {
    checkBoxes.value = newValue;
    loadFromServer();
};
const updateServerOptions = () => {
    let arrayFields = Object.values(searchField.value);
    let allFields = props.searchItems.map(item => item.value);

    if (arrayFields.length > 0) {
        serverOptions.value.searchValue = arrayFields.reduce((obj, key) => {
            obj[key] = searchValue.value;
            return obj;
        }, {})
    } else {
        serverOptions.value.searchValue = allFields.reduce((obj, key) => {
            obj[key] = searchValue.value;
            return obj;
        }, {})
    }

    serverOptions.value.checkBoxes = checkBoxes.value;
}

const updateHeaders = (val) => {
    tableColumns.value = val;
}

function searchSortByValue(objects, name) {
    for (let i = 0; i < objects.length; i++) {
        if (objects[i].value === name) {
            return objects[i].sortBy;
        }
    }

    return false;
}

// watcher for search value
watch(searchValue,() => {
    if (timer.value) {
        clearTimeout(timer.value)
    }

    timer.value = setTimeout(loadFromServer, 2000)
})

// watcher for filters
watch(filters.value, (value) => {
    serverFilters.value = value;
    serverOptions.value.filters = value;
    loadFromServer();
})

watch(serverOptions, (value) => {
    let sortByValue = searchSortByValue(props.headers, value.sortBy);

    serverOptions.value.filters = serverFilters.value;

    if (sortByValue) {
        serverOptions.value.sortBy = sortByValue;
        serverOptions.value.sortType = value.sortType;
    } else if (value.sortBy && value.sortType){
        serverOptions.value.sortBy = value.sortBy ;
        serverOptions.value.sortType = value.sortType;
    }else {
        serverOptions.value.sortBy = 'id';
        serverOptions.value.sortType = 'desc';
    }

    loadFromServer();
});

// watcher for select item (if set multiselect)
watch(itemsSelected, (value) => {
    if (props.onItemsSelectedChange) {
        props.onItemsSelectedChange(value);
    }
}, {immediate: true});

// initial load
loadFromServer();

provide('loadFromServer', loadFromServer);
provide('tableColumns', tableColumns);
provide('updateHeaders', updateHeaders);
</script>

<template>
    <HeaderTab :title="tableTitle">
        <ExportTableButton
            v-model:server-options="serverOptions"
            :table-title="tableTitle"
        />
        <slot name="header-table"></slot>
    </HeaderTab>

    <div class="custom-table">
        <TableSearcher
            :checkbox="checkbox"
            :search-items="searchItems"
            :on-update-search-field="onSearchFieldUpdated"
            :on-update-checkboxes-value="onUpdatedCheckboxes"
            :expected-types="expectedTypes"
        />

        <div class="table-top">
<!--            <CustomizeTableColumns/>-->
            <div class="input-searcher">
                <input
                    type="text"
                    v-model="searchValue"
                    placeholder="Search in table..."
                    class="form-control"
                    autocomplete="off"
                >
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
            :headers="tableColumns"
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
            :headers="tableColumns"
            :rows-per-page="15"
            :rows-items="[15,30,50,75,100]"
            buttons-pagination
            show-index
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
