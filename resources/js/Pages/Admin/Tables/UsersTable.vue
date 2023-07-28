<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ScrollableSelect from "@/Pages/Admin/Modal/ScrollableRoleSelect.vue";
import TableComponent from "@/Components/Table/TableComponent.vue";
import CreateNewUserModal from "@/Pages/Admin/Modal/CreateNewUserModal.vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import ApproveButton from "@/Pages/Admin/Buttons/ApproveButton.vue";
import SendMailsButton from "@/Components/Buttons/SendMailsButton.vue";
import {ref, watch} from "vue";
import UpdateUserModal from "@/Pages/Admin/Modal/UpdateUserModal.vue";

const props = defineProps({
    roles: {
        type: Object,
    },
    countries: {
        type: Object,
        required: true,
    }
});

const headers = [
    {text: "ID", value: "id"},
    {text: "First Name", value: "first_name", sortable: true},
    {text: "Last Name", value: "last_name", sortable: true},
    {text: "Email", value: "email"},
    {text: "Role", value: "role.title", sortable: true},
    {text: "Active", value: "approved", sortable: true},
    {text: "--/--", value: "operation"},
];

const searchItems = [
    {name: 'ID', value: 'id'},
    {name: 'First Name', value: 'first_name'},
    {name: 'Last Name', value: 'last_name'},
    {name: 'Email', value: 'email'},
    {name: 'Role', value: 'role'},
];

const routes = {
    get: 'users.get',
    export: '/user/export/excel',
};

const customTableSlots = [
    'item-approved',
    'item-operation',
];

const itemsSelected = ref([]);

function handleItemsSelectedChange(newValue) {
    itemsSelected.value = newValue;
}
</script>

<template>
    <Head title="Users"/>

    <AdminLayout>
        <TableComponent
            :table-title="`users`"
            :headers="headers"
            :custom-slots="customTableSlots"
            :routes="routes"
            :search-items="searchItems"
            :onItemsSelectedChange="handleItemsSelectedChange"
        >
            <template #header-table>
                <SendMailsButton :selected-users="itemsSelected"></SendMailsButton>
                <CreateNewUserModal :roles="roles"/>
            </template>

            <template #item-approved="item">
                <ApproveButton :item="item.item"></ApproveButton>
            </template>

            <template #item-operation="item">
                <UpdateUserModal :roles="roles" :item="item.item"> </UpdateUserModal>
                <DeleteButton
                    :path="`user.delete`"
                    :id="item.item.id"
                ></DeleteButton>
            </template>
        </TableComponent>
    </AdminLayout>
</template>
