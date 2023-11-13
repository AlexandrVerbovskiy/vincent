<script setup>
import Vue3EasyDataTable from "vue3-easy-data-table";
import {inject, onMounted, provide, ref, watch} from "vue";
import HeaderTab from "@/Components/Table/Parts/HeaderTab.vue";
import TableConfig from "@/Components/Table/Parts/TableConfig.vue";
import ExportTableButton from "@/Components/Buttons/ExportTableButton.vue";
import useTypes from "@/Components/composables/types.js";

const routes = inject('routes');
const {types, getTypes} = useTypes();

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

// watcher for checkbox change
watch(checkBoxes, (newValue) => {
    checkBoxes.value = newValue;
    loadFromServer();
});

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

// watcher for change server options ( filtering or sorting)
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

onMounted(() => {
    // // initial load
    loadFromServer();
    getTypes(props.expectedTypes);
})

provide('loadFromServer', loadFromServer);
provide('tableColumns', tableColumns);
provide('updateHeaders', updateHeaders);
</script>

<template>
<!--    <HeaderTab :title="tableTitle">-->
<!--        <ExportTableButton-->
<!--            v-model:server-options="serverOptions"-->
<!--            :table-title="tableTitle"-->
<!--        />-->
<!--        <slot name="header-table"></slot>-->
<!--    </HeaderTab>-->

<!--    <div class="custom-table">-->
<!--        <TableConfig-->
<!--            :checkbox="checkbox"-->
<!--            :search-items="searchItems"-->
<!--            :on-update-search-field="onSearchFieldUpdated"-->
<!--            :expected-types="expectedTypes"-->
<!--        />-->

<!--        <div class="table-top d-flex">-->
<!--            <div v-if="checkbox" class="d-flex">-->
<!--                <v-checkbox-->
<!--                    color="indigo"-->
<!--                    v-for="type in types"-->
<!--                    :key="type.id"-->
<!--                    v-model="checkBoxes"-->
<!--                    :value="type.title"-->
<!--                    hide-details-->
<!--                >-->
<!--                    <template v-slot:label>-->
<!--                        <span style="color: black">{{type.title}}</span>-->
<!--                    </template>-->
<!--                </v-checkbox>-->
<!--            </div>-->

<!--            <div class="input-searcher ml-auto p-2">-->
<!--                <input-->
<!--                    type="text"-->
<!--                    v-model="searchValue"-->
<!--                    placeholder="Search in table..."-->
<!--                    class="form-control"-->
<!--                >-->
<!--            </div>-->
<!--        </div>-->

<!--        &lt;!&ndash;   With multiselect   &ndash;&gt;-->
<!--        <Vue3EasyDataTable-->
<!--            v-if="multiselect"-->
<!--            v-model:server-options="serverOptions"-->
<!--            v-model:items-selected="itemsSelected"-->
<!--            :server-items-length="serverItemsLength"-->
<!--            :loading="loading"-->
<!--            :items="items"-->
<!--            :headers="tableColumns"-->
<!--            :rows-per-page="15"-->
<!--            :rows-items="[15,30,50,75,100]"-->
<!--            buttons-pagination-->
<!--            show-index-->
<!--        >-->
<!--            <template v-for="slotName in customSlots" v-slot:[slotName]="item">-->
<!--                <slot :name="slotName" :item="item"></slot>-->
<!--            </template>-->
<!--        </Vue3EasyDataTable>-->

<!--        &lt;!&ndash;   Without multiselect   &ndash;&gt;-->
<!--        <Vue3EasyDataTable-->
<!--            v-else-->
<!--            v-model:server-options="serverOptions"-->
<!--            :server-items-length="serverItemsLength"-->
<!--            :loading="loading"-->
<!--            :items="items"-->
<!--            :headers="tableColumns"-->
<!--            :rows-per-page="15"-->
<!--            :rows-items="[15,30,50,75,100]"-->
<!--            buttons-pagination-->
<!--            show-index-->
<!--        >-->
<!--            <template #header="header" style="display: flex;">-->
<!--                {{ header.text }}-->
<!--            </template>-->

<!--            <template v-for="slotName in customSlots" v-slot:[slotName]="item">-->
<!--                <slot :name="slotName" :item="item"></slot>-->
<!--            </template>-->
<!--        </Vue3EasyDataTable>-->
<!--    </div>-->
</template>
