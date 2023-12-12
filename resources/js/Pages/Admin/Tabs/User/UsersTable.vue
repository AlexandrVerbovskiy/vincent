<script setup>
import {Head} from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";
import TableComponent from "@/Components/Table/TableComponent.vue";
import CreateNewUserModal from "@/Pages/Admin/Tabs/User/Modal/CreateNewUserModal.vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import ApproveButton from "@/Pages/Admin/Buttons/ApproveButton.vue";
import SendMailsButton from "@/Components/Table/Buttons/SendMailsButton.vue";
import {ref, provide, watch} from "vue";
import UpdateUserModal from "@/Pages/Admin/Tabs/User/Modal/UpdateUserModal.vue";
import OperationUserModal from "@/Pages/Admin/Tabs/User/Modal/OperationUserModal.vue";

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
    {text: "-/-", value: "operation"},

    {text: "ID", value: "id"},
    {text: "First Name", value: "first_name", sortable: true},
    {text: "Last Name", value: "last_name", sortable: true},
    {text: "Email", value: "email"},
    {text: "Role", value: "role.title", sortable: true},
    {text: "Active", value: "approved", sortable: true},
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
    delete: 'user.delete',
    export: '/user/export/excel',
};

const customTableSlots = [
    'item-approved',
    'item-operation',
];

const itemsSelected = ref([]);
const clearSelectedItems = ref(false);

const handleSendMails = (condition) => {
    if (condition) {
        clearSelectedItems.value = true;
    }
}

provide('routes', routes)
</script>

<template>
    <Head title="Users"/>

    <AdminLayout>
        <TableComponent
            :table-title="`users`"
            :headers="headers"
            :custom-slots="customTableSlots"
            :search-items="searchItems"
            v-model:selected-items="itemsSelected"
            v-model:clear-selected-items="clearSelectedItems"
        >
            <template #header-table>
                <SendMailsButton
                    @send-mails="handleSendMails"
                    :selected-users="itemsSelected"
                />

                <CreateNewUserModal :roles="roles"/>
            </template>

            <template #item-approved="item">
                <ApproveButton :item="item.item"/>
            </template>

            <template #item-operation="item">
                <OperationUserModal :item="item.item"/>
            </template>
        </TableComponent>
    </AdminLayout>
</template>
