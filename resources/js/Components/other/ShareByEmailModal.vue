<script setup>
import {ref} from "vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import {useForm} from "@inertiajs/vue3";

const emits = defineEmits([
    'on:share',
])

const props = defineProps({
    certificates: {
        type: [Array, Object, undefined],
    }
});

const form = useForm({
    certificate_ids: [],
    email: null,
})

const dialog = ref(false);

const loading = ref(false);

const submit = () => {
    loading.value = true;
    form.certificate_ids = props.certificates.map(certificate => certificate.pivot.id);

    form.post(route('mail.share.certificate'), {
        onSuccess: () => {
            form.reset();
            emits('on:share');
            loading.value = false;
            dialog.value = false;
        },
        onError: () =>{
            loading.value = false;
        }
    })
}

const back = () =>{
    dialog.value = false;
    form.reset();
    form.errors = {};
}
</script>

<template>
    <div class="text-right">
        <v-dialog
            v-model="dialog"
            max-width="700"
            persistent
        >
            <template v-slot:activator="{ props: activatorProps }">
                <v-btn
                    :disabled="!certificates || !certificates.length"
                    v-bind="activatorProps"
                    class="btn btn-primary flex-grow-1"
                    height="36"
                    variant="tonal"
                    prepend-icon="mdi mdi-email-outline"
                >
                    Send To Email
                </v-btn>
            </template>

            <v-card
                prepend-icon="mdi mdi-email-outline"
                title="Send Certificates to Email"
            >
                <template v-slot:text>
                    <div>
                        <div><b>Certificates:</b></div>
                        <div
                            v-if="certificates"
                            v-for="certificate in certificates"
                            class="ml-5"
                        >
                            {{ certificate.template_name }}
                        </div>
                    </div>
                    <div>
                        <div class="mt-3"><b>To:</b></div>
                        <div class="mt-3">
                            <UInput
                                v-model="form.email"
                                v-model:error="form.errors.email"
                                label="Email"
                            />
                        </div>
                    </div>
                </template>

                <template v-slot:actions>
                    <v-spacer></v-spacer>

                    <v-btn @click="back()">
                        BACK
                    </v-btn>

                    <v-btn :loading="loading" @click="submit">
                        SEND
                    </v-btn>
                </template>
            </v-card>
        </v-dialog>
    </div>
</template>

<style scoped>

</style>
