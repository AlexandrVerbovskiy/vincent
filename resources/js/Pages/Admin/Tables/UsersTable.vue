<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ScrollableSelect from "@/Components/Modal/ScrollableRoleSelect.vue";
import TableComponent from "@/Components/Table/TableComponent.vue";
import CreateNewUserModal from "@/Components/Modal/CreateNewUserModal.vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";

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

let selectedUser = useForm({
    users: {},
});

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
                        <ScrollableSelect
                            :user_id="item.item.id"
                            :user_role="item.role"
                            :roles="roles"
                        />
                    </div>
                </div>
            </template>

            <template #item-approved="item">
                <v-switch
                    hide-details
                    @change="approve(item.item.id,item.item.approved)"
                    :model-value="item.item.approved === 1" color="success"
                ></v-switch>
            </template>

            <template #item-delete="item">
                <DeleteButton
                    :path="`user.delete`"
                    :id="item.item.id"
                ></DeleteButton>
            </template>
        </TableComponent>
    </AdminLayout>
</template>
