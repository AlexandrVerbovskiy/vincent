<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import Vue3EasyDataTable from "vue3-easy-data-table";
import {computed, inject, onMounted, provide, ref, watch} from "vue";
import HeaderTable from "@/Pages/Admin/Tables/HeaderTable.vue";
import CreateNewPartyModal from "@/Pages/Tabs/Tables/Modal/CreateNewPartyModal.vue";
import TableSearcher from "@/Pages/Tabs/Tables/TableSearcher.vue";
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
const updateFromServer = inject('updateFromServer');

const timer = ref(false);
const loading = ref(false);
const itemsSelected = ref([])
const searchField = ref({});
const searchValue = ref('');
const items = ref([]);

const sortOptions = ref([]);
const serverItemsLength = ref(0);
const serverOptions = ref({
    page: 1,
    rowsPerPage: 15,
    sortBy: 'id',
    sortType: 'asc',
    searchValue: {}
});

const loadFromServer = async () => {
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
    serverOptions.value.searchValue = newValue;

    let arrayFields = Object.values(searchField.value);

    let formattedObject = arrayFields.reduce((obj, key) => {
        let parts = key.split(".");
        obj[key] = serverOptions.value.searchValue || parts[0] + "." + serverOptions.value.searchValue;
        return obj;
    }, {});

    serverOptions.value.searchValue = formattedObject

    if (timer.value) {
        clearTimeout(timer.value)
    }

    timer.value = setTimeout(loadFromServer, 2000)
};
const onSearchFieldUpdated = (newValue) => {
    searchField.value = newValue;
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

watch(updateFromServer, (value) => {
    if (value) {
        loadFromServer();
    }
    updateFromServer.value = false;
});

watch(serverOptions, (value) => {
    serverOptions.value = value;
    loadFromServer();
});

watch(itemsSelected, (value) => {
    console.log(value)
});

provide('exportExcel', handleExportExcel);

// initial load
loadFromServer();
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
