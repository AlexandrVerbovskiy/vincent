<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";
import Vue3EasyDataTable from "vue3-easy-data-table";
import {onMounted, provide, ref, watch} from "vue";
import ScrollableSelect from "@/Components/Modal/ScrollableRoleSelect.vue";
import HeaderTable from "@/Pages/Admin/Tables/HeaderTable.vue";
import CreateNewUserModal from "@/Components/Modal/CreateNewUserModal.vue";
import SendMailsButton from "@/Components/Buttons/SendMailsButton.vue";

const props = defineProps({
    users: {
        type: Object,
    },
    roles: {
        type: Object,
    }
});

const itemsSelected = ref([]);
const isItemsSelectedEmpty = ref(true);

let form = useForm({
    id: 1,
});

let selectedUser = useForm({
    users: {},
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

const searchField = ref([
    'id',
    'first_name',
    'last_name',
    'email',
    'role',
]);

const searchValue = ref("");

const isUpdating = ref(false);

let timeout = null;

function destroy(id) {
    if (confirm("Are you sure you want to Delete")) {
        form.delete(route('user.delete', {id}));
    }
}

function approve(id, isActive) {
    if (isActive === 1){
        form.put(route('user.admin.not.approve', {id}));
    }else {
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

watch(() => itemsSelected.value < 1, (newValue) => {
    if (!newValue){
        isItemsSelectedEmpty.value = false;
    }else {
        isItemsSelectedEmpty.value = true;
    }
});

provide('sendMails', handleSendMails);
</script>

<template>
    <Head title="Users"/>

    <AdminLayout>
        <HeaderTable :title="`users`">
            <SendMailsButton :disabled="isItemsSelectedEmpty"  @sendMails="handleSendMails"></SendMailsButton>
            <CreateNewUserModal :roles="roles"/>
        </HeaderTable>

        <div class="custom-table">
            <div class="table-searcher">
                <div class="form-group">
                    <input style="width: 250px; margin-left: 24px;" type="text" v-model="searchValue" placeholder="Search in table..." class="form-control" autocomplete="off">
                </div>
            </div>
            <Vue3EasyDataTable
                v-model:items-selected="itemsSelected"
                buttons-pagination
                :headers="headers"
                :items="users"
                :rows-per-page="10"
                :rows-items="[10,20,30,40,50]"
                :search-field="searchField"
                :search-value="searchValue"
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
                    <v-switch hide-details @change="approve(item.id,item.approved)" :model-value="item.approved === 1" color="success"></v-switch>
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
        </div>
    </AdminLayout>
</template>
