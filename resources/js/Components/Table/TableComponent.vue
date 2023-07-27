<script setup>
import Vue3EasyDataTable from "vue3-easy-data-table";
import {computed, inject, onMounted, provide, ref, watch} from "vue";
import HeaderTable from "@/Pages/Admin/Tables/HeaderTable.vue";
import TableSearcher from "@/Pages/Tabs/Tables/Parts/TableSearcher.vue";
import ExportTableButton from "@/Components/Buttons/ExportTableButton.vue";

const props = defineProps({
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
    routes: {
        type: Object,
        required: true,
    },
    customSlots: {
        type: Array,
    },
    updateFromServer: {
        type: Function,
    }

});
const updated = ref(null);

const timer = ref(false);
const loading = ref(false);
const itemsSelected = ref([])
const searchField = ref({});
const searchValue = ref('');
const items = ref([]);

const serverItemsLength = ref(0);

const serverOptions = ref({
    page: 1,
    rowsPerPage: 15,
    sortBy: 'id',
    sortType: 'desc',
    searchValue: {}
});

const loadFromServer = async () => {

    if (searchValue.value.length < 1) {
        serverOptions.value.searchValue = {};
    }else {
        updateServerOptions();
    }

    loading.value = true;

    try {
        let response = await axios.post(route(props.routes.get), serverOptions.value);
        items.value = response.data.data;
        serverItemsLength.value = response.data.total;
    } catch (error) {
        console.error("Error loading data from the server:", error);
    }

    loading.value = false;
};
const onSearchValueUpdated = (newValue) => {
    searchValue.value = newValue;

    if (timer.value) {
        clearTimeout(timer.value)
    }

    timer.value = setTimeout(loadFromServer, 2000)
};
const onSearchFieldUpdated = (newValue) => {
    if (searchField.value.length !== newValue.length && searchValue.value.length >= 1) {
        searchField.value = newValue;
        loadFromServer();
    }else {
        searchField.value = newValue;
    }

    if (newValue.length < 1) {
        searchValue.value = '';
    }
};
const updateServerOptions = () => {
    let arrayFields = Object.values(searchField.value);

    serverOptions.value.searchValue = arrayFields.reduce((obj, key) => {
        obj[key] = searchValue.value;
        return obj;
    }, {})
}

watch(serverOptions, (value) => {
    if (value.sortBy && value.sortType){
        serverOptions.value.sortBy = value.sortBy ;
        serverOptions.value.sortType = value.sortType;
    }else {
        serverOptions.value.sortBy = 'id';
        serverOptions.value.sortType = 'desc';
    }

    loadFromServer();
});

watch(itemsSelected, (value) => {
    // console.log(value)
});

// initial load
loadFromServer();

provide('loadFromServer', loadFromServer);
</script>

<template>
    <HeaderTable :title="tableTitle">
        <ExportTableButton
            v-model:server-options="serverOptions"
            :routes="routes"
            :table-title="tableTitle"
        />
        <slot name="header-table"></slot>
    </HeaderTable>

    <div class="custom-table">
        <TableSearcher
            :search-items="searchItems"
            :on-update-search-field="onSearchFieldUpdated"
            :on-update-search-value="onSearchValueUpdated"
        />

        <Vue3EasyDataTable
            v-model:server-options="serverOptions"
            v-model:items-selected="itemsSelected"
            :server-items-length="serverItemsLength"
            :loading="loading"
            :items="items"
            :headers="headers"
            :rows-per-page="15"
            :rows-items="[15,30,50,75,100]"
            buttons-pagination
            show-index
        >
            <template v-for="slotName in customSlots" v-slot:[slotName]="item">
                <slot :name="slotName" :item="item"></slot>
            </template>
        </Vue3EasyDataTable>
    </div>
</template>
