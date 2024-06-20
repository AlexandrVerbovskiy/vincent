<script setup>
import {useForm} from "@inertiajs/vue3";
import {inject} from "vue";

const emits = defineEmits([
    'sendMails'
])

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
            emits('sendMails', true)
        },
    });
};
</script>

<template>
    <button
        :disabled="selectedUsers.length < 1"
        @click="sendMails"
        style="margin-right: 15px"
        class="btn btn-secondary hstack gap-2 align-self-center"
    >
        <i style="height: 16px;" class="mdi mdi-email-fast-outline"></i>
        <span class="vr"></span>
        Send Mails
    </button>
</template>

<style scoped>

</style>
