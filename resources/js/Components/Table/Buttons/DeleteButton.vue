<script setup>
import {inject, provide, ref} from "vue";
import {useForm} from "@inertiajs/vue3";

const loadFromServer = inject("loadFromServer");

const props = defineProps({
    path: String,
    id: {
        type: Number,
        required: true,
    },
    loadFromServer: Function,
})

let form = useForm({
    id: props.id,
});

const destroy = (id) => {
    if (confirm("Are you sure you want to Delete")) {
        form.delete(route(props.path, {id}), {
            onSuccess: () => {
                loadFromServer();
            }
        })
    }
}
</script>

<template>
    <button
        class="mdi mdi-trash-can-outline hover-item"
        style="font-size: 25px"
        @click="destroy(id)"
    >
    </button>
</template>

<style scoped>

</style>
