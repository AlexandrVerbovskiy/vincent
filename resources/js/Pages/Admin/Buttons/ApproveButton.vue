<script setup>
import {onMounted, ref} from "vue";
import {useForm} from "@inertiajs/vue3";
import {el} from "vuetify/locale";

const props = defineProps({
    item: {
        type: Object,
        required: true,
    }
})

const form = useForm({});

const isActive = ref(false);

const approve = (id) => {
    if (isActive.value) {
        form.put(route('user.admin.not.approve', {id}), {
            onSuccess: () => {
                isActive.value = false;
            }
        });
    } else {
        form.put(route('user.admin.approve', {id}), {
            onSuccess: () => {
                isActive.value = true;
            }
        });
    }
}

onMounted(() => {
    if (props.item.approved === 1){
        isActive.value = true;
    }else {
        isActive.value = false;
    }
})
</script>

<template>
    <v-switch
        hide-details
        @change="approve(item.id)"
        :model-value="isActive"
        color="success"
    ></v-switch>
</template>

<style scoped>

</style>
