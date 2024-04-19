<script setup>
import {useForm} from "@inertiajs/vue3";
import {ref, watch} from "vue";

const emits = defineEmits([
    'on:response',
    'on:errors',
    'close:form',
    'update:form',
])

const props = defineProps({
    item: Object,
    form: {
        type: Object,
        required: true,
    },
    action: {
        type: String,
        required: true,
    },
    routeName: {
        type: String,
        required: true,
    },
    headerForm: {
        type: String,
        required: true,
    },
})

let form = useForm(props.form.data());

const response = ref();

const submit = () => {
    switch (props.action) {
        case 'create':
            return post();
        case 'update':
            return put();
    }
}

const post = () => {
    form.post(route(props.routeName), {
        onError: (response) => {
            emits('on:errors', response)
        },
        onSuccess: (response) => {
            emits('on:response', response.props.data)
            closeForm();
        }
    });
};

const put = () => {
    form.put(route(props.routeName, {id: props.item.id}), {
        onError: (response) => {
            emits('on:errors', response)
        },
        onSuccess: (response) => {
            emits('on:response', response.props.data)
            closeForm();
        }
    });
};
const resetForm = () => {
    form.reset();
    form.errors = {};
    emits('on:errors', {})
}
const closeForm = () => {
    resetForm();
    emits('close:form', true);
}

watch(() => props.form, (newForm) => {
    form = newForm
}, {deep: true});
</script>

<template>
    <form @submit.prevent="submit">
        <v-card min-height="500px">
            <div class="modal-create-user">
                <h1> {{ headerForm }}</h1>
                <v-btn
                    style="font-size: 35px"
                    class="mdi mdi-close"
                    variant="text"
                    @click="closeForm"
                ></v-btn>
            </div>

            <v-card-text class="edit-modal-body">
                <div class="d-inline-flex row w-full">
                    <slot></slot>
                </div>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <button class="btn btn-primary btn-lg" :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing">Save
                </button>
            </v-card-actions>
        </v-card>
    </form>
</template>

<style scoped>

</style>
