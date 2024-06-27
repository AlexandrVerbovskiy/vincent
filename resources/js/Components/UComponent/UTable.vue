<script setup>
import Vue3EasyDataTable from "vue3-easy-data-table";
import {onMounted, ref, watch} from "vue";
import debounce from "lodash.debounce";
import {isArray} from "lodash";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";

const emits = defineEmits([
    'clickRow',
])

const props = defineProps({
    routeGet: {
        type: String,
        required: true,
    },
    clearSelectedItems: {
        type: Boolean,
        default: false,
    },
    selectedItems: {
        type: Array,
        default: [],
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
    checkboxesOptions: {
        type: Array,
        default: [],
    }
});

const updatedTableColumns = ref(props.headers);
const loading = ref(false);
const searchField = ref([]);
const filters = ref(props.filters)
const searchValue = ref('');
const checkBoxes = ref(props.checkboxesOptions);
const items = ref([]);
const serverItemsLength = ref(0);
const serverFilters = ref({});

const serverOptions = ref({
    page: 1,
    rowsPerPage: 15,
    sortBy: 'id',
    sortType: 'desc',
    searchValue: {},
    checkBoxes: [],
});

const loadFromServer = async () => {

    updateServerOptions();

    if (searchValue.value === null) {
        serverOptions.value.searchValue = {};
    }

    loading.value = true;

    try {
        let response = await axios.post(route(props.routeGet), serverOptions.value);
        items.value = response.data.data;
        serverItemsLength.value = response.data.total;
    } catch (error) {
        console.error("Error loading data from the server:", error);
    }

    loading.value = false;
};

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

const previousRow = ref();
const selectedItem = ref(null);

const clickRow = (item, event) => {
    const clickedRow = event.currentTarget;

    if (previousRow.value) {
        previousRow.value.classList.remove('selected-table-row');
    }

    clickedRow.classList.add('selected-table-row');
    previousRow.value = clickedRow;

    selectedItem.value = item;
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

// watcher for search field
watch(searchField, debounce((newValue) => {
    searchField.value = newValue;

    if (searchValue.value) {
        loadFromServer();
    }
}, 1000))

// watcher for search value
watch(searchValue, debounce(() => {
    loadFromServer();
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

// initial load
onMounted(() => {
    loadFromServer();
})
</script>

<template>
    <div>
        <div class="table-top d-flex">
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

            <div class="d-flex ml-auto mr-3 align-center">
                <OperationButton
                    class="btn btn-light operation-btn"
                    icon="mdi mdi-content-save-check-outline"
                    tooltip="select some row"
                    :disabled="!selectedItem"
                    @click.prevent="emits('clickRow',selectedItem)"
                >
                    Select
                </OperationButton>
            </div>
        </div>

        <Vue3EasyDataTable
            v-model:server-options="serverOptions"
            :server-items-length="serverItemsLength"
            :loading="loading"
            :items="items"
            :headers="updatedTableColumns"
            :rows-per-page="10"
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

<style scoped>

</style>
