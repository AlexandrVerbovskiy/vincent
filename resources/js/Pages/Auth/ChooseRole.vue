<script setup>
import {Head, Link, useForm, usePage} from '@inertiajs/vue3';
import MainLayout from "@/Layouts/MainLayout.vue";
import {onMounted} from "vue";

const props = defineProps({
    user:{
        type: Object,
    },
    roles:{
        type: Object,
    },
})

const form = useForm({
    role_id: '',
});

const submit = () => {
    form.post(route('social.select.role',{ user: props.user.id}));
};

</script>

<template>
    <Head title="Choose your role"/>

    <MainLayout>
        <div style="height: 100%;display: flex;justify-content: center;align-items: center;">
            <div
                class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg"
            >
                <div class="text-center">
                    <h1 class="h3">Choose Role</h1>
                    <p>ADA (Auswaste Digital Assistant)</p>
                </div>

                <form @submit.prevent="submit">
                    <div class="mb-3">
                        <select v-model="form.role_id" id="_dm-vTooltipCountry" class="form-select" required="">
                            <option v-for="role in roles" :value="role.id">{{ role.title }}</option>
                        </select>
                    </div>

                    <div class="d-grid mt-5">
                        <button class="btn btn-primary btn-lg" :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing">Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </MainLayout>
</template>

<style scoped>

</style>
