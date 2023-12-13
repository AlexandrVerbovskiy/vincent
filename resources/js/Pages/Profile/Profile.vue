<script setup>
import {Head, Link} from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import UpdatePasswordForm from "@/Pages/Profile/Partials/UpdatePasswordForm.vue";
import Alert from "@/Components/Notification/Status/Alert.vue";

defineProps({
    user:{
        type: Object,
    }
});

</script>

<template>
    <Head title="Profile"/>

    <MainLayout>
<!--        <StatusMessage class="status-msg" :status="status" :user="user" />-->

        <div class="profile-header">Profile</div>

        <div class="profile-container">
            <div class="tab-base tab-vertical">

                <!-- Nav tabs -->
                <ul class="nav nav-tabs profile-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#_dm-verTabsHome" type="button" role="tab" aria-controls="info" aria-selected="true">Info</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#_dm-verTabsProfile" type="button" role="tab" aria-controls="reset-password" aria-selected="false">Reset Password</button>
                    </li>
                </ul>

                <!-- Tabs content -->
                <div class="tab-content profile-content">
                    <div id="_dm-verTabsHome" class="tab-pane fade active show" role="tabpanel" aria-labelledby="info-tab">
                        <h5 class="card-title">Info</h5>
                        <div>
                            <div><b>First Name:</b> {{ user.first_name}}</div>
                            <div><b>Last Name:</b> {{user.last_name}}</div>
                            <div><b>Email:</b> {{ user.email }}</div><br>

                            <div v-if="user.role"><b>Chosen role:</b> {{ user.role.title }}</div>

                            <Alert v-if="!$page.props.auth.user_approved" :text="`Awaiting confirmation from admin`" class="mt-5" style="width: 50%"/>
                        </div>
                    </div>
                    <div id="_dm-verTabsProfile" class="tab-pane fade" role="tabpanel" aria-labelledby="reset-password-tab">
                        <h5 class="card-title">Reset Password</h5>
                        <UpdatePasswordForm class="max-w-xl" />
                    </div>
                </div>

            </div>
        </div>
    </MainLayout>
</template>

<style scoped>

</style>
