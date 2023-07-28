<script setup>
import {useForm} from "@inertiajs/vue3";
import {inject} from "vue";
const clearSelectedItems = inject("clearSelectedItems");

const props = defineProps({
    selectedUsers: {
        type: Object,
    }
})

const form = useForm({
    users: {},
});

const sendMails = () => {
    form.users = props.selectedUsers;

    form.post(route('mail.users.invitation'), {
        onSuccess: () => {
            clearSelectedItems();
        },
    });
};
</script>

<template>
    <button
        :disabled="selectedUsers.length < 1"
        @click="sendMails"
        style="margin: 25px 25px 10px 0px;"
        class="btn btn-secondary hstack gap-2 align-self-center"
    >
        <i style="height: 16px;" class="mdi mdi-email-fast-outline"></i>
        <span class="vr"></span>
        Send Mails
    </button>
</template>

<style scoped>

</style>
