<script setup>
import InputError from "@/Components/other/InputError.vue";
import {useForm, router} from "@inertiajs/vue3";
import {computed, onMounted, ref, watch} from "vue";

const props = defineProps({
    modelValue: Array,
    errors: {
        type: [String, Object],
        default: '',
    },
    attachments: {
        type: Object,
        default: [],
    },
    formError: Boolean,
})

const emits = defineEmits([
    'validateError',
    'update:modelValue',
    'update:formError',
])

const allowedTypes = [
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // Excel
    'application/pdf', // PDF
    'application/msword', // Word
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // Word (docx)
    'application/zip', // ZIP
    'image/' // Images any type starting with 'image/'
];

const attachments = ref([]);

const files = ref(props.attachments);

const validateError = ref(false);

watch(attachments, () => {
    emits('update:modelValue', attachments.value);
})

watch(validateError, () => {
    emits('update:formError', validateError.value);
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

const rules = [
    value => {
        let totalSize = 0;

        // Calculate the total size of all attachments
        for (const attachment of value) {
            totalSize += attachment.size;
        }

        if (totalSize > 15000000) {
            validateError.value = true;
            return 'Total attachment size should be less than 15 MB!';
        }

        if (value.length && allowedTypes.some(type => value.every(attachment => attachment.type.startsWith(type))) === false) {
            validateError.value = true;
            return 'Invalid file type';
        }

        validateError.value = false;
        return true;
    },
]
</script>

<template>
    <div class="col-sm-16">
        <v-file-input
            v-model="attachments"
            show-size
            accept=".zip,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/*"
            multiple
            :rules="rules"
            label="Attachments"
            variant="underlined"
        ></v-file-input>

        <div v-for="error in filteredAttachmentErrors" :key="error.key">
            <InputError class="mt-2" :message="error.message"/>
        </div>

        <div class="col-sm-16 d-flex flex-column">
            <div v-for="attachment in files" class="d-flex flex-row mb-2">
                <a :href="prepareAttachmentLink(attachment.path)">
                    {{ getFileName(attachment.path) }} </a>
                <div>
                    <button class="btn btn-danger delete-attachment" @click.prevent="deleteFile(attachment.id)">delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
