<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";
import Vue3EasyDataTable from "vue3-easy-data-table";
import {onMounted, provide, ref, watch} from "vue";
import ScrollableSelect from "@/Components/Modal/ScrollableRoleSelect.vue";
import HeaderTable from "@/Pages/Admin/Tables/HeaderTable.vue";
import CreateNewUserModal from "@/Components/Modal/CreateNewUserModal.vue";
import SendMailsButton from "@/Components/Buttons/SendMailsButton.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
    users: {
        type: Object,
    },
    roles: {
        type: Object,
    }
});

const itemsSelected = ref([]);

var form = useForm({
    id: 1,
});

var selectedUser = useForm({
    users: {},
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

const searchItems = [
    {name: 'id'},
    {name: 'first_name'},
    {name: 'last_name'},
    {name: 'email'},
    {name: 'role'},
];

const searchField = ref([]);

const searchValue = ref("");

const isUpdating = ref(false);

let timeout = null;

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

provide('sendMails', handleSendMails);
</script>

<template>
    <Head title="Users"/>

    <AdminLayout>
        <HeaderTable :title="`users`">
            <SendMailsButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing"
                             @sendMails="handleSendMails"></SendMailsButton>
            <CreateNewUserModal :roles="roles"/>
        </HeaderTable>

        <div style="padding: 17px">
            <div class="table-searcher">
                <div>
                    <v-autocomplete
                        hide-details
                        v-model="searchField"
                        :disabled="isUpdating"
                        :items="searchItems"
                        chips
                        closable-chips
                        color="blue-grey-lighten-2"
                        item-title="name"
                        item-value="name"
                        multiple
                    >
                        <template v-slot:item="{ props, item }">
                            <v-list-item
                                v-bind="props"
                                :title="item?.raw?.name"
                            ></v-list-item>
                        </template>
                    </v-autocomplete>
                </div>
                <div>
                    <span>search value: </span>
                    <input type="text" v-model="searchValue">
                </div>
            </div>
            <Vue3EasyDataTable
                v-model:items-selected="itemsSelected"
                buttons-pagination
                :headers="headers"
                :items="users"
                :rows-per-page="15"
                :rows-items="[15,30,45]"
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
        </div>
    </AdminLayout>
</template>
