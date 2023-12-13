<script setup>
import {inject} from "vue";
import {useForm} from "@inertiajs/vue3";

const loadFromServer = inject("loadFromServer");
const routes = inject('routes');

const props = defineProps({
    id: {
        type: Number,
        required: true,
    },
})

let form = useForm({
    id: props.id,
});

const destroy = (id) => {
    if (confirm("Are you sure you want to Delete")) {
        form.delete(route(routes.delete, {id}), {
            onSuccess: () => {
                loadFromServer();
            }
        })
    }
}
</script>

<template>
    <button
        class="btn btn-light operation-btn"
        @click="destroy(id)"
    >
        Delete
        <span :class="`mdi mdi-trash-can-outline operation-btn-img`"></span>
    </button>
</template>

<style scoped>

</style>
