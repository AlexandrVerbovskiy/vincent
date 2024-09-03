<script setup>
import InputError from "@/Components/other/InputError.vue";
import {useForm, router} from "@inertiajs/vue3";
import {computed, onMounted, ref, watch} from "vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";

const props = defineProps({
    errors: {
        type: [String, Object],
        default: '',
    },
    onUpdateNote: Function,
    note: {
        type: Object,
    },
})

const form = useForm({
    id: null,
    company_number: '',
    taxation_number: '',
    authority_number: '',
    other_note: '',
});

watch(form, (val) => {
    props.onUpdateNote(val)
})

onMounted(() => {
    if (props.note) {
        form.id = props.note.id;
        form.company_number = props.note.company_number;
        form.taxation_number = props.note.taxation_number;
        form.authority_number = props.note.authority_number;
        form.other_note = props.note.other_note;
    }
})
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
                    <!-- Company number -->
                    <UInput
                        class="col-sm-4"
                        v-model="form.company_number"
                        v-model:error="errors['internal_note.company_number']"
                    >
                        Company number
                    </UInput>

                    <!-- Taxation number -->
                    <UInput
                        class="col-sm-4"
                        v-model="form.taxation_number"
                        v-model:error="errors['internal_note.taxation_number']"
                    >
                        Taxation number
                    </UInput>

                    <!-- Authority number -->
                    <UInput
                        class="col-sm-4"
                        v-model="form.authority_number"
                        v-model:error="errors['internal_note.authority_number']"
                    >
                        Authority number
                    </UInput>

                    <!-- Other Note -->
                    <UInput
                        class="col-sm-4"
                        type="textarea"
                        style="min-height: 200px;width: 100%"
                        v-model="form.other_note"
                        v-model:error="errors['internal_note.other_note']"
                    >
                        Other Note
                    </UInput>

                    <!-- Attachments -->
                    <slot name="attachments"></slot>
                </div>
            </v-expansion-panel-text>
        </v-expansion-panel>
    </v-expansion-panels>
</template>

<style scoped>

</style>
