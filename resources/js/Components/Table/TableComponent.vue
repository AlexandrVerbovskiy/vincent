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
    countries: {
        type: Object,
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
    sortType: 'asc',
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
const handleExportExcel = () => {
    let url = `${props.routes.export}?sortType=${serverOptions.value.sortType}&sortBy=${serverOptions.value.sortBy}`;

    axios.get(url, {
        responseType: 'blob', // Указываем, что ожидаем ответ в виде Blob
    })
        .then(response => {
            let fileName = props.tableTitle + Date.now() + '.xlsx';
            // Создаем ссылку для скачивания файла
            let downloadUrl = window.URL.createObjectURL(new Blob([response.data]));

            // Создаем ссылку для скачивания
            let link = document.createElement('a');
            link.href = downloadUrl;

            link.setAttribute('download', fileName); // Устанавливаем имя файла для скачивания
            document.body.appendChild(link);

            // Кликаем по ссылке для скачивания файла
            link.click();

            // Удаляем ссылку после скачивания
            link.remove();
        })
        .catch(error => {
            console.error('Ошибка при загрузке файла:', error.message);
        });
};

const updateServerOptions = () => {
    let arrayFields = Object.values(searchField.value);

    serverOptions.value.searchValue = arrayFields.reduce((obj, key) => {
        obj[key] = searchValue.value;
        return obj;
    }, {})
}

watch(serverOptions, (value) => {
    serverOptions.value = value;
    loadFromServer();
});

watch(itemsSelected, (value) => {
    console.log(value)
});

// initial load
loadFromServer();

provide('exportExcel', handleExportExcel);
provide('loadFromServer', loadFromServer);
</script>

<template>
    <HeaderTable :title="tableTitle">
        <ExportTableButton @exportExcel="handleExportExcel"></ExportTableButton>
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
