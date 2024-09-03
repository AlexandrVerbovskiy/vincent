<script setup>
import {inject, ref} from "vue";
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
    form.delete(route(routes.delete, {id}), {
        onSuccess: () => {
            loadFromServer();
            dialog.value = false;
        }
    })
}

const dialog = ref(false);
</script>

<template>
    <v-dialog
        v-model="dialog"
        max-width="400"
        persistent
    >
        <template v-slot:activator="{ props: activatorProps }">
            <button
                v-bind="activatorProps"
                class="btn btn-light operation-btn"
                @click="dialog = true;"
            >
                Delete
                <span :class="`mdi mdi-trash-can-outline operation-btn-img`"></span>
            </button>
        </template>

        <v-card
            prepend-icon="mdi-alert-outline"
            text="Are you sure you want to delete this item? This action cannot be undone. If you are sure, click 'Delete'. Otherwise, click 'Cancel'."
            title="Confirm Deletion"
        >
            <template v-slot:actions>
                <v-spacer></v-spacer>

                <v-btn @click="dialog = false">
                    Cancel
                </v-btn>

                <v-btn @click="destroy(id)">
                    Delete
                </v-btn>
            </template>
        </v-card>
    </v-dialog>
</template>

<style scoped>

</style>
