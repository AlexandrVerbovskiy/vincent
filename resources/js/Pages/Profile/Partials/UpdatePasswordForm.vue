<script setup>
import {useForm} from '@inertiajs/vue3';
import UInput from "@/Components/UComponent/Form/UInput.vue";
import {ref} from "vue";

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        onSuccess: () => form.reset(),
    });
};

const rules = ref({
    required: value => !!value || 'Required.',
    maxLength: value => value.length <= 20 || 'Max 20 characters.',
    minLength8: value => value.length >= 8 || 'Must be at least 8 characters long.',
    mixedCase: value => /[a-z]/.test(value) && /[A-Z]/.test(value) || 'Must contain both upper and lower case letters.',
    numbers: value => /\d/.test(value) || 'Must contain at least one number.',
    symbols: value => /[!@#$%^&*(),.?":{}|<>]/.test(value) || 'Must contain at least one special character.',
    confirmed: (password, password_confirmation) =>
        (!password || !password_confirmation) || (password === password_confirmation) || 'Passwords do not match.',
});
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
                :rules="[
                    rules.required,
                    rules.minLength8,
                    rules.maxLength,
                    rules.mixedCase,
                    rules.numbers,
                    rules.symbols,
                    rules.confirmed(form.password_confirmation,form.password)
                    ]"
                label="New Password"
                v-model="form.password"
                type="password"
                v-model:error="form.errors.password"
            />

            <!-- Confirm Password -->
            <UInput
                :rules="[
                    rules.required,
                    rules.minLength8,
                    rules.maxLength,
                    rules.mixedCase,
                    rules.numbers,
                    rules.symbols,
                    rules.confirmed(form.password,form.password_confirmation)
                    ]"
                label="Confirm Password"
                v-model="form.password_confirmation"
                type="password"
                v-model:error="form.errors.password_confirmation"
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
