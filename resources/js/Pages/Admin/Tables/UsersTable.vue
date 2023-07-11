<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";
import Vue3EasyDataTable from "vue3-easy-data-table";
import {onMounted, ref, watch} from "vue";
import ScrollableSelect from "@/Components/Modal/ScrollableRoleSelect.vue";
import HeaderTable from "@/Pages/Admin/Tables/HeaderTable.vue";
import CreateNewUserModal from "@/Components/Modal/CreateNewUserModal.vue";

const props = defineProps({
    users: {
        type: Object,
    },
    roles: {
        type: Object,
    }
});

const itemsSelected = ref([]);

let form = useForm({
    id: '',
});

const headers = [
    {text: "ID", value: "id"},
    {text: "First Name", value: "first_name", sortable: true},
    {text: "Last Name", value: "last_name", sortable: true},
    {text: "Email", value: "email"},
    {text: "Role", value: "role.title", sortable: true},
    {text: "Approve", value: "approved", sortable: true},
    {text: "Delete", value: "delete"},
];

function destroy(id) {
    if (confirm("Are you sure you want to Delete")) {
        form.delete(route('user.delete', {id}));
    }
}

function approve(id) {
    if (confirm("Are you sure you want to Approve")) {
        form.put(route('user.admin.approve', {id}));
    }
}


watch(itemsSelected.value, (array) => {
    console.log(array);
});
</script>

<template>
    <Head title="Users"/>

    <AdminLayout>
        <HeaderTable :title="`users`">
            <CreateNewUserModal :roles="roles"/>
        </HeaderTable>
        <Vue3EasyDataTable
            v-model:items-selected="itemsSelected"
            style="padding: 17px"
            buttons-pagination
            :headers="headers"
            :items="users"
            :rows-per-page="15"
            :rows-items="[15,30,45]"
        >
            <template #item-role.title="item">
                <div style="gap: 15px" class="cell-content">
                    <div style="width: 230px;">
                        <div v-if="item.role">{{ item.role.title }}</div>
                        <div v-else>------</div>
                    </div>
                    <div>
                        <ScrollableSelect :user_id="item.id" :user_role="item.role" :roles="roles"/>
                    </div>
                </div>
            </template>

            <template #item-approved="item">
                <button
                    v-if="!item.approved"
                    style="width: 85px;padding: 5px;"
                    class="btn btn-info"
                    @click="approve(item.id)"
                >
                    Approve
                </button>
                <button
                    v-else
                    class="btn btn-success"
                    style="width: 85px;padding: 5px;"
                    disabled
                >
                    Approved
                </button>
            </template>

            <template #item-delete="item">
                <button
                    class="mdi mdi-trash-can-outline"
                    style="font-size: 25px"
                    @click="destroy(item.id)"
                >
                </button>

            </template>
        </Vue3EasyDataTable>
    </AdminLayout>
</template>
