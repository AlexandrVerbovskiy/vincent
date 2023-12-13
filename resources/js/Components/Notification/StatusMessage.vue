<script setup>
import {Link} from "@inertiajs/vue3";
import Success from "@/Components/Notification/Status/Success.vue";
import Alert from "@/Components/Notification/Status/Alert.vue";

defineProps({
    status:{
        type: String,
    },
    user:{
        type: Object,
    }
})
</script>

<template>
    <div v-if="$page.props.auth.user_approved">
        <Success v-if="status" :text="status"/>
    </div>

    <div v-else-if="$page.props.auth.user || user">
        <Success v-if="status" :text="status"/>
    </div>
</template>

<style scoped>

</style>
