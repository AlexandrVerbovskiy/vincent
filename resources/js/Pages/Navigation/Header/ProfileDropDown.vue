<script setup>
import LogoutButton from "@/Components/Table/Buttons/LogoutButton.vue";
import {Link, usePage} from "@inertiajs/vue3";
import {onMounted, ref} from "vue";

const page = usePage();
const user = ref({});

onMounted(() => {
    user.value = page.props.auth.user;
});
</script>

<template>
    <!-- Toggler -->
    <button
        class="header__btn btn btn-icon btn-sm"
        data-bs-toggle="dropdown"
        aria-label="User dropdown"
        aria-expanded="false"
    >
        <i style="font-size: 32px" class="mdi mdi-account"></i>
    </button>

    <!-- User dropdown menu -->
    <div class="dropdown-menu dropdown-menu-end w-md-450px" style="">

        <!-- User dropdown header -->
        <div class="d-flex align-items-center border-bottom px-3 py-2">
            <div class="flex-grow-1 ms-3">
                <h5 class="mb-0">{{ user.first_name + ' ' + user.last_name }}</h5>
                <span class="text-muted fst-italic">{{ user.email }}</span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-5">

                <!-- User menu link -->
                <div class="list-group list-group-borderless h-100 py-3">
                    <Link
                        class="list-group-item list-group-item-action"
                        :href="route('profile.edit')"
                    >
                        <i class="demo-pli-male fs-5 me-2"></i> Profile
                    </Link>

                    <Link
                        v-if="page.props.ability.isAdmin && page.props.auth.user_approved"
                        class="list-group-item list-group-item-action"
                        :href="route('admin.index')"
                    >
                        <i class="mdi mdi-security fs-5 me-2"></i> Admin Panel
                    </Link>

                    <LogoutButton/>
                </div>

            </div>
        </div>

    </div>
</template>

<style scoped>

</style>
