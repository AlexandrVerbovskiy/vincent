<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";
import Vue3EasyDataTable from "vue3-easy-data-table";

const props = defineProps({
    users: {
        type: Object,
    },
});
const form = useForm({
    id: '',
});

const headers = [
    {text: "ID", value: "id"},
    {text: "First Name", value: "first_name", sortable: true},
    {text: "Last Name", value: "last_name", sortable: true},
    {text: "Email", value: "email"},
    {text: "Role", value: "role.title", sortable: true },
    {text: "Approve", value: "approved"},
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
</script>

<template>
    <Head title="Users"/>

    <AdminLayout>
        <Vue3EasyDataTable
            buttons-pagination
            :headers="headers"
            :items="users"
            :rows-per-page="5"
            :rows-items="[5,10,15]"
        >
            <template #item-approved="item" >
                <button
                    v-if="!item.approved"
                    style="width: 85px"
                    class="btn btn-info"
                    @click="approve(item.id)"
                >
                    Approve
                </button>
                <button
                    v-else
                    class="btn btn-success"
                    style="width: 85px"
                    disabled
                >
                    Approved
                </button>
            </template>

            <template #item-delete="item" >
                <button
                    class="btn btn-danger"
                    @click="destroy(item.id)"
                >
                    Delete
                </button>
            </template>
        </Vue3EasyDataTable>
    </AdminLayout>
</template>
