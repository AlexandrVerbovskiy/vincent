<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    users: {
        type: Object,
    },
});
const form = useForm({
    id:'',
});

function destroy(id) {
    if (confirm("Are you sure you want to Delete")) {
        form.delete(route('user.delete',{id}));
    }
}
function approve(id) {
    if (confirm("Are you sure you want to Approve")) {
        form.put(route('user.admin.approve',{id}));
    }
}
</script>

<template>
    <Head title="Users"/>

    <AdminLayout>
        <div class="py-12">
            <div>
                <!--                <div-->
                <!--                    v-if="$page.props.flash.message"-->
                <!--                    class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800"-->
                <!--                    role="alert"-->
                <!--                >-->
                <!--                    <span class="font-medium">-->
                <!--                        {{ $page.props.flash.message }}-->
                <!--                    </span>-->
                <!--                </div>-->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <!--                        <div class="mb-2">-->
                        <!--                            <Link :href="route('blogs.create')">-->
                        <!--                                Add Blog</Link>-->
                        <!--                        </div>-->
                        <div
                            class="relative overflow-x-auto shadow-md sm:rounded-lg"
                        >
                            <table
                                class="w-full text-sm text-left text-gray-500 dark:text-gray-400"
                            >
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"
                                >
                                <tr>
                                    <th scope="col" class="px-6 py-3">#</th>
                                    <th scope="col" class="px-6 py-3">
                                        First Name
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Last Name
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Email
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Approve
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Delete
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                <tr
                                    v-for="user in users"
                                    :key="user.id"
                                    class="bg-white border-b dark:bg-gray-800 dark:border-gray-700"
                                >
                                    <th
                                        scope="row"
                                        class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap"
                                    >
                                        {{ user.id }}
                                    </th>
                                    <th
                                        scope="row"
                                        class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap"
                                    >
                                        {{ user.first_name }}
                                    </th>
                                    <th
                                        scope="row"
                                        class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap"
                                    >
                                        {{ user.last_name }}
                                    </th>
                                    <th
                                        scope="row"
                                        class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap"
                                    >
                                        {{ user.email }}
                                    </th>

                                    <th
                                        scope="row"
                                        class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap"
                                    >
                                        <button
                                            v-if="!user.approved"
                                            style="width: 85px"
                                            class="btn btn-info"
                                            @click="approve(user.id)"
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
                                    </th>

                                    <td class="px-6 py-4">
                                        <button
                                            class="btn btn-danger"
                                            @click="destroy(user.id)"
                                        >
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
