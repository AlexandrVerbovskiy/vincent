<script setup>
import InputError from "@/Components/other/InputError.vue";
import {useForm, router} from "@inertiajs/vue3";
import {computed, onMounted, ref, watch} from "vue";

const props = defineProps({
    errors: {
        type: [String, Object],
        default: '',
    },
    onUpdateNote: Function,
    onUpdateAttachment: Function,
    note: {
        type: Object,
    },
    attachments: Object,
})

const attachments = ref([]);

const form = useForm({
    id: null,
    company_number: '',
    taxation_number: '',
    authority_number: '',
    other_note: '',
});

watch(attachments, (val) => {
    props.onUpdateAttachment(val)
})

watch(form, (val) => {
    props.onUpdateNote(val)
})

const filteredAttachmentErrors = computed(() => {
    return Object.entries(props.errors).filter(([key, _]) => key.startsWith('attachment')).map(([key, message]) => ({
        key,
        message
    }));
});

onMounted(() => {
    if (props.note) {
        form.id = props.note.id;
        form.company_number = props.note.company_number;
        form.taxation_number = props.note.taxation_number;
        form.authority_number = props.note.authority_number;
        form.other_note = props.note.other_note;
    }
})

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
        router.delete(`delete/file/${id}`,({
            onSuccess: () => {
                let indexToDelete = (props.attachments.findIndex(item => item.id === id));

                if (indexToDelete !== -1) {
                    (props.attachments.splice(indexToDelete, 1));
                }
                console.log(props.attachments)
            }
        }));
    }
}

</script>

<template>
    <v-expansion-panels>
        <v-expansion-panel>
            <v-expansion-panel-title>
                <template v-slot:default="{ expanded }">
                    <v-row no-gutters>
                        <v-col cols="4" class="d-flex justify-start"
                               style="font-size: 14px;font-family: Ubuntu, sans-serif">
                            Internal notes
                        </v-col>
                    </v-row>
                </template>
            </v-expansion-panel-title>
            <v-expansion-panel-text>
                <div class="d-inline-flex row g-3" style="width: 100%">
                    <div class="col-sm-4">
                        <label class="form-input-label">Company number</label>
                        <input
                            v-model="form.company_number"
                            type="text" class="form-control"
                            placeholder="Company number"
                            aria-label="Company number"
                        >
                        <InputError
                            class="mt-2"
                            :message="errors['internal_note.company_number']"
                        />
                    </div>
                    <div class="col-sm-4">
                        <label class="form-input-label">Taxation number</label>
                        <input
                            v-model="form.taxation_number"
                            type="text" class="form-control"
                            placeholder="Taxation number"
                            aria-label="Taxation number"
                        >
                        <InputError
                            class="mt-2"
                            :message="errors['internal_note.taxation_number']"
                        />
                    </div>
                    <div class="col-sm-4">
                        <label class="form-input-label">Authority number</label>
                        <input
                            v-model="form.authority_number"
                            type="text" class="form-control"
                            placeholder="Authority number"
                            aria-label="Authority number"
                        >
                        <InputError
                            class="mt-2"
                            :message="errors['internal_note.authority_number']"
                        />
                    </div>

                    <div class="col-sm-16 min-h-50">
                        <label class="form-input-label">Other Note</label>
                        <textarea
                            v-model="form.other_note"
                            maxlength="10000"
                            type="text"
                            class="form-control min-h-180 h-180"
                            placeholder="Other Note"
                            aria-label="Other Note"
                            style="min-height: 180px"
                        ></textarea>
                        <InputError
                            class="mt-2"
                            :message="errors['internal_note.other_note']"
                        />
                    </div>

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
                                <button class="btn btn-danger delete-attachment" @click.prevent="deleteFile(attachment.id)">delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </v-expansion-panel-text>
        </v-expansion-panel>
    </v-expansion-panels>
</template>

<style scoped>

</style>
