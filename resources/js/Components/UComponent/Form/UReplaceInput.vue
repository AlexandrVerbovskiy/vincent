<script setup>
import useErrors from "@/Components/composables/errors.js";
import {onMounted, ref, watch} from "vue";
import useModelValue from "@/Components/composables/modelValue.js";

const emits = defineEmits([
    'on:replace',
    'update:modelValue',
])

const props = defineProps({
    modelValue: [Number, null],
    items: {
        type: [Object, Array],
        required: true,
        default: [],
    },
    itemValue: {
        type: String,
        default: 'id'
    },
    itemTitle: {
        type: String,
        default: 'name',
    },
    customTitle: {
        type: [Object, Boolean],
        default: false,
    },
    customTitleSeparator: {
        type: String,
    },
});

const value = useModelValue(props);

const errorMessage = useErrors(props, value)
const getItemText = (item) => {
    return props.customTitle.map(title => {
        let keys = title.split('.');
        let value = item;

        for (let key of keys) {
            if (value[key]) {
                value = value[key];
            } else {
                value = 0;
            }
        }

        return value;
    }).join(props.customTitleSeparator ? props.customTitleSeparator : ', ');
}

const dialog = ref(false);

const onUpdate = (item) => {
    if (item) {
        dialog.value = true;
    }
}

const onReplace = () => {
    dialog.value = false;
    let item = props.items.find(item => item.id === value.value);
    emits('on:replace', item)
}
</script>

<template>
    <div>
        <label class="form-input-label">
            <slot></slot>
        </label>
        <v-autocomplete
            class="nifty-autocomplete"
            v-model="value"
            @update:model-value="onUpdate"
            :items="items"
            :item-title="customTitle ? getItemText : itemTitle"
            :item-value="itemValue"
            variant="outlined"
            hide-selected
            clearable
            :error-messages="errorMessage"
        />
        <v-dialog
            v-model="dialog"
            max-width="400"
            persistent
        >
            <v-card
                prepend-icon="mdi-alert-outline"
                text="Do you want to replace the form based on this entity or continue without changes?"
                title="Confirmation of Replacement"
            >
                <template v-slot:actions>
                    <v-spacer></v-spacer>

                    <v-btn @click="dialog = false">
                        Skip
                    </v-btn>

                    <v-btn @click="onReplace">
                        Confirm Replacement
                    </v-btn>
                </template>
            </v-card>
        </v-dialog>
    </div>
</template>

<style scoped>

</style>
