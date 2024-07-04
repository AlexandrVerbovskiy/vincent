<script setup>
import {ref} from "vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import UTable from "@/Components/UComponent/UTable.vue";
import UDialogHeaderDefault from "@/Components/UComponent/Dialogs/Headers/UDialogHeaderDefault.vue";

const emits = defineEmits([
    'clickRow'
])

const props = defineProps({
    title: {
        type: String,
        default: 'Title',
    },
    headers: {
        type: Object,
        required: true,
    },
    searchItems: {
        type: Object,
        required: true,
    },
    customTableSlots: {
        type: Array,
        default: [],
    },
    checkboxesOptions: {
        type: Array,
        default: [],
    },
    routeGet: {
        type: String,
        required: true,
    }
})

const dialog = ref(false);

const onSelectRow = (item) => {
    dialog.value = false;
    emits('clickRow', item);
}

</script>

<template>
    <v-dialog
        v-model="dialog"
        width="80%"
        height="80%"
        persistent="persistent"
    >
        <template v-slot:activator="{ props }">
            <OperationButton
                v-bind="props"
                icon="mdi mdi-tab-search"
            >
                Look Up
            </OperationButton>
        </template>

        <v-card>
            <u-dialog-header-default @on:close="dialog = false" :title="title"/>

            <v-card-text style="padding:15px;height: 100vh;">
                <UTable
                    class="selectable-table"
                    :checkboxes-options="checkboxesOptions"
                    :route-get="routeGet"
                    :headers="headers"
                    table-title="test"
                    :custom-slots="customTableSlots"
                    :search-items="searchItems"
                    @click-row="onSelectRow"
                >
                    <template v-for="slotName in customTableSlots" v-slot:[slotName]="{item}">
                        <slot :name="slotName" :item="item"></slot>
                    </template>
                </UTable>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<style scoped>

</style>
