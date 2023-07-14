<script setup>
import {inject, onMounted} from 'vue';

const props = defineProps({
    selectedUsers: {
        type: Object,
    }
})

const handleSendMails = inject('sendMails');

const sendMails = () => {
    handleSendMails();
};
</script>

<template>
    <button @click="sendMails()" style="margin: 25px 25px 10px 0px;"
            class="btn btn-secondary hstack gap-2 align-self-center">
        <i style="height: 16px;" class="mdi mdi-email-fast-outline"></i>
        <span class="vr"></span>
        Send Mails
    </button>
</template>

<style scoped>

</style>
