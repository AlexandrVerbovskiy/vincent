<script setup>
import InputError from '@/Components/other/InputError.vue';
import InputLabel from '@/Components/other/InputLabel.vue';
import PrimaryButton from '@/Components/other/PrimaryButton.vue';
import TextInput from '@/Components/other/TextInput.vue';
import {useForm} from '@inertiajs/vue3';
import {ref} from 'vue';
import Checkbox from "@/Components/other/Checkbox.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <div>
        <form @submit.prevent="updatePassword" class="mt-6 space-y-6">
            <!-- Current Password -->
            <UInput
                label="Current Password"
                v-model="form.current_password"
                type="password"
                :error="form.errors.current_password"
            />

            <!-- Current Password -->
            <UInput
                label="New Password"
                v-model="form.password"
                type="password"
                :error="form.errors.password"
            />

            <!-- Confirm Password -->
            <UInput
                label="New Password"
                v-model="form.password_confirmation"
                type="password"
                :error="form.errors.password_confirmation"
            />

            <div class="mt-5 reset-password-footer">
                <button class="btn btn-success btn-lg reset-password-save" :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing">Save
                </button>

                <div v-if="form.recentlySuccessful" class="alert alert-info form-message" role="alert">
                    <p style="margin: 0">Your password was saved.</p>
                </div>

            </div>
        </form>
    </div>
</template>
