<script setup>
import useModelValue from "@/Components/composables/modelValue.js";

const props = defineProps({
    modelValue: [String,Number],
    placeholder: {
        type: String,
    },
    type: {
        type: [String],
        default: 'text',
    },
    step:{
        type: String,
        default: null,
    },
    error: {
        type: [String, undefined],
        default: undefined,
    },
    hideDetails:{
        type: Boolean,
        default: false,
    },
    label:{
        type:String,
        default: '',
    },
    withoutLabel:{
        type: Boolean,
        default: false,
    },
    readonly:{
        type: Boolean,
        default: false,
    }
});

const value = useModelValue(props)
</script>

<template>
    <div>
        <label v-if="!label && !withoutLabel" class="form-input-label"> <slot/> </label>

        <v-text-field
            v-if="type !== 'textarea'"
            v-model="value"
            :label="label"
            :type="type"
            :step="step"
            :min="0"
            :hide-details="hideDetails"
            clearable
            variant="outlined"
            class="nifty-input"
            :error-messages="error"
            :disabled="readonly"
            counter
        />

        <v-textarea
            v-else
            clearable
            variant="outlined"
            v-model="value"
            :error-messages="error"
            counter
        />
<!--        <textarea-->
<!--            v-else-->
<!--            class="form-control"-->
<!--            style="min-height: 80%"-->
<!--            v-model="value"-->
<!--        >-->
<!--        </textarea>-->
    </div>
</template>

<style scoped>

</style>
