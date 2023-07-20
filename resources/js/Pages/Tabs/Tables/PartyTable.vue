<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import Vue3EasyDataTable from "vue3-easy-data-table";
import {computed, onMounted, provide, ref, watch} from "vue";
import HeaderTable from "@/Pages/Admin/Tables/HeaderTable.vue";
import CreateNewPartyModal from "@/Pages/Tabs/Tables/Modal/CreateNewPartyModal.vue";
import TableSearcher from "@/Pages/Tabs/Tables/TableSearcher.vue";
import ExportTableButton from "@/Components/Buttons/ExportTableButton.vue";

const props = defineProps({
    parties: {
        type: Object,
    },
    countries: {
        type: Object,
        required: true,
    }
});

const headers = [
    {text: "Code", value: "code", sortable: true},
    {text: "Name", value: "name", sortable: true, width: 140},
    {text: "City", value: "city.name", sortable: true, width: 140},
    {text: "Country", value: "country.name", sortable: true, width: 140},
    {text: "Street", value: "street.name", sortable: true, width: 140},
    {text: "Email", value: "email", sortable: true, width: 140},
    {text: "Phone", value: "phone", sortable: true, width: 140},
    {text: "Fax", value: "fax", width: 140},
    {text: "Sales Term", value: "sales_term", width: 120},
    {text: "Other info", value: "other_information", width: 120},
    {text: "Notes", value: "internal_note", width: 75},
];

const searchField = ref([
    'code',
    'name',
    'city.name',
    'country.name',
    'street.name',
    'email',
    'phone',
    'fax',
    'sales_term',
]);

const searchValue = ref('');

const sortOptions = ref('');

const onSearchValueUpdated = (newValue) => {
    searchValue.value = newValue;
};

const onUpdateSort = (options) => {
    sortOptions.value = options;
};

const handleExportPdf = () => {
    let url = `/party/export/excel?sortType=${sortOptions.value.sortType}&sortBy=${sortOptions.value.sortBy}`;

    axios.get(url, {
        responseType: 'blob', // Указываем, что ожидаем ответ в виде Blob
    })
        .then(response => {
            let fileName = 'party_' + Date.now() + '.xlsx';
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
}

const handleExportExcel = () => {
    let url = `/party/export/excel?sortType=${sortOptions.value.sortType}&sortBy=${sortOptions.value.sortBy}`;

    axios.get(url, {
        responseType: 'blob', // Указываем, что ожидаем ответ в виде Blob
    })
        .then(response => {
            let fileName = 'party_' + Date.now() + '.xlsx';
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


provide('exportPdf', handleExportPdf);
provide('exportExcel', handleExportExcel);

</script>

<template>
    <HeaderTable :title="`party`">
        <ExportTableButton @exportPdf="handleExportPdf" @exportExcel="handleExportExcel"></ExportTableButton>
        <CreateNewPartyModal :countries="countries"/>
    </HeaderTable>

    <div class="custom-table">
        <TableSearcher :onUpdateSearchValue="onSearchValueUpdated"></TableSearcher>
        <Vue3EasyDataTable
            table-class-name="customize-table"
            show-index
            buttons-pagination
            :headers="headers"
            :items="parties"
            :rows-per-page="15"
            :rows-items="[15,30,45,65]"
            :search-field="searchField"
            :search-value="searchValue"
            @update-sort="onUpdateSort"
        >
            <template #item-other_information="item">
                --
            </template>

            <template #item-internal_note="item">
                --
            </template>
        </Vue3EasyDataTable>
    </div>
</template>
