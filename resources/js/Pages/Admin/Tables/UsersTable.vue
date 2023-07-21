<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ScrollableSelect from "@/Components/Modal/ScrollableRoleSelect.vue";
import TableComponent from "@/Components/Table/TableComponent.vue";
import {inject, provide, ref} from "vue";
import CreateNewPartyModal from "@/Pages/Tabs/Tables/Modal/CreateNewPartyModal.vue";
import CreateNewUserModal from "@/Components/Modal/CreateNewUserModal.vue";

const props = defineProps({
    roles: {
        type: Object,
    },
    countries: {
        type: Object,
        required: true,
    }
});
const updateFromServer = ref(null);

const headers = [
    {text: "ID", value: "id"},
    {text: "First Name", value: "first_name", sortable: true},
    {text: "Last Name", value: "last_name", sortable: true},
    {text: "Email", value: "email"},
    {text: "Role", value: "role.title", sortable: true},
    {text: "Active", value: "approved", sortable: true},
    {text: "Delete", value: "delete"},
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
    'item-role.title',
    'item-approved',
    'item-delete',
];

let form = useForm({
    id: 1,
});

let selectedUser = useForm({
    users: {},
});

function destroy(id) {
    if (confirm("Are you sure you want to Delete")) {
        form.delete(route('user.delete', {id}), {
            onSuccess: () => {
                console.log('deleted')
                handleUpdateFromServer();
            }
        })
    }
}

function approve(id, isActive) {
    if (isActive === 1) {
        form.put(route('user.admin.not.approve', {id}));
    } else {
        form.put(route('user.admin.approve', {id}));
    }
}

const remove = (item) => {
    const index = searchField.value.indexOf(item.name);
    if (index >= 0) {
        searchField.value.splice(index, 1);
    }
};
const handleSendMails = () => {
    selectedUser.users = itemsSelected['_rawValue']; // Update the value of `users`

    selectedUser.post(route('mail.users.invitation'), {
        onSuccess: () => {

        },
    });
};

function handleUpdateFromServer() {
    updateFromServer.value = true;
}

provide('updateFromServer', updateFromServer);
</script>

<template>
    <Head title="Users"/>

    <AdminLayout>
        <TableComponent
            :table-title="`users`"
            :handleUpdateFromServer="handleUpdateFromServer"
            :headers="headers"
            :custom-slots="customTableSlots"
            :routes="routes"
            :search-items="searchItems"
            :countries="countries"
        >
            <template #header-table>
                <CreateNewUserModal :roles="roles"/>
            </template>

            <template #item-role.title="item">
                <div style="gap: 15px" class="cell-content">
                    <div style="width: 230px;">
                        <div v-if="item.item.role">{{ item.item.role.title }}</div>
                        <div v-else>------</div>
                    </div>
                    <div>
                        <ScrollableSelect :user_id="item.item.id" :user_role="item.role" :roles="roles"/>
                    </div>
                </div>
            </template>

            <template #item-approved="item">
                <v-switch hide-details @change="approve(item.item.id,item.item.approved)"
                          :model-value="item.item.approved === 1" color="success"></v-switch>
            </template>

            <template #item-delete="item">
                <button
                    class="mdi mdi-trash-can-outline"
                    style="font-size: 25px"
                    @click="destroy(item.item.id)"
                >
                </button>
            </template>
        </TableComponent>
    </AdminLayout>
</template>
