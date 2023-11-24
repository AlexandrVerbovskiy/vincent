<script setup>
import {ref, watch} from "vue";
import CustomizeTableColumns from "@/Components/Table/Parts/CustomizeTableColumns.vue";

const props = defineProps({
    searchItems: {
        type: Object,
    },
    onUpdateSearchField: {
        type: Function,
    },
});

const isUpdating = ref(false);
const searchField = ref([]);

const updateSearchField = (fields) => {
    props.onUpdateSearchField(fields);
};

watch(searchField, (newValue) => {
    updateSearchField(newValue);
});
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
                                clearable
                                hide-details
                            >
                                <template v-slot:selection="{ item, index }">
                                    <span v-if="index <= 4">{{ item.title }},</span>
                                    <span v-else-if="index === 5"> ... </span>
                                </template>

<!--                                <template v-slot:item="{ props, item }">-->
<!--                                    <v-list-item-->
<!--                                        v-bind="props"-->
<!--                                        :title="item?.raw?.name"-->
<!--                                    ></v-list-item>-->
<!--                                </template>-->
                            </v-autocomplete>
                        </div>
                    </div>
                </div>
            </v-expansion-panel-text>
        </v-expansion-panel>
    </v-expansion-panels>
</template>

<style scoped>

</style>
