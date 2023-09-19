<script setup>
import InputError from "@/Components/other/InputError.vue";
import {useForm, router} from "@inertiajs/vue3";
import {computed, onMounted, ref, watch} from "vue";

const props = defineProps({
    errors: {
        type: [String, Object],
        default: '',
    },
    onUpdateAttachment: Function,
    attachments: {
        type:Object,
        default: [],
    },
})

const attachments = ref([]);

watch(attachments, (val) => {
    props.onUpdateAttachment(val)
})

const filteredAttachmentErrors = computed(() => {
    return Object.entries(props.errors).filter(([key, _]) => key.startsWith('attachment')).map(([key, message]) => ({
        key,
        message
    }));
});

const getFileName = (path) => {
    let urlParts = path.split("/");

    return urlParts[urlParts.length - 1];
}

const prepareAttachmentLink = (path) => {
    let fileName = path.substring(path.lastIndexOf("/") + 1);

    let pathWithoutFile = path.substring(0, path.lastIndexOf("/"));

    let pathSegments = pathWithoutFile.split("/");

    let id = pathSegments[pathSegments.length - 1];

    let model = pathSegments[pathSegments.length - 2];

    return `download/file?model=${model}&id=${id}&file_name=${fileName}`;
}

const deleteFile = (id) => {
    if (confirm("Are you sure you want to Delete")) {
        router.delete(`delete/file/${id}`, ({
            onSuccess: () => {
                let indexToDelete = (props.attachments.findIndex(item => item.id === id));

                if (indexToDelete !== -1) {
                    (props.attachments.splice(indexToDelete, 1));
                }
            }
        }));
    }
}

</script>

<template>
    <div class="col-sm-16">
        <v-file-input
            v-model="attachments"
            show-size
            multiple
            label="Attachments"
            variant="underlined"
        ></v-file-input>

        <div v-for="error in filteredAttachmentErrors" :key="error.key">
            <InputError class="mt-2" :message="error.message"/>
        </div>
    </div>

    <div class="col-sm-16 d-flex flex-column">
        <div v-for="attachment in props.attachments" class="d-flex flex-row mb-2">
            <a :href="prepareAttachmentLink(attachment.path)">
                {{ getFileName(attachment.path) }} </a>
            <div>
                <button class="btn btn-danger delete-attachment" @click.prevent="deleteFile(attachment.id)">delete
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
