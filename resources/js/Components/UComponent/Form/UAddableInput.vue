<script setup>
import {onMounted, ref, watch} from "vue";
import pluralize from "pluralize";
import useModelValue from "@/Components/composables/modelValue.js";
import {el} from "vuetify/locale";

const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
    modelValue: {
        type: [Object, Array, null],
    },
    modelTitle: {
        type: String,
        default: 'Item'
    },
    openWhenError: {
        type: Boolean,
        default: false,
    },
    errors: {
        type: [Object],
    },
    errorKey: {
        type: String,
        required: true,
    }
})

const items = useModelValue(props);
const countItems = ref(1);

// will change
if (items.value){
    countItems.value = items._rawValue.length;
}else {
    items.value = {
        0: {...props.form},
    }
}
//

const addItemToForm = () => {
    countItems.value++;
    items.value[countItems.value - 1] = {...props.form};
    hasError.value[countItems.value - 1] = false;
};

const hasError = ref({
    0: false,
});

watch(() => props.errors, (newValue) => {
    let keys = Object.keys(props.errors);

    let filteredKeys = keys.filter(key => key.startsWith(props.errorKey));

    let regex = new RegExp(`${props.errorKey}\.(\\d+)\\.`);

    let errorKeys = filteredKeys.map(error => {
        const match = error.match(regex);
        return match ? match[1] : null;
    });

    let uniqueNumbers = errorKeys.filter((v, i, a) => a.indexOf(v) === i && v !== null);

    for (let i = 0; i < Object.keys(hasError.value).length; i++) {
        if (uniqueNumbers.includes(String(i))) {
            hasError.value[i] = true;
        } else {
            hasError.value[i] = false;
        }
    }
})

</script>

<template>
    <div style="width: 100%;">
        <!-- Add items -->
        <div style="display:flex;justify-content: space-between;align-items: center;margin-bottom: 7px">
            <h3 style="color: black">{{ pluralize(modelTitle) }}</h3>
            <button
                @click.prevent="addItemToForm()"
                class="btn btn-outline-primary"
                type="button"
            >
                Add {{ modelTitle }}
            </button>
        </div>

        <div class="accordion accordion-flush col-sm-12" id="_dm-transAccordion">
            <div v-for="index in countItems" class="accordion-item bg-transparent">
                <div
                    class="accordion-header"
                    :id="`_dm-transAccHeading-${index}`"
                >
                    <button
                        class="accordion-button bg-transparent px-0"
                        :class="{'collapsed': !hasError[index]}"
                        type="button"
                        data-bs-toggle="collapse"
                        :data-bs-target="`#_dm-transAccCollapse-${index}`"
                        :aria-expanded="hasError[index]"
                        :aria-controls="`_dm-transAccCollapse-${index}`"
                        @click="hasError[index] = false"
                    >
                        <div class="accordion-button-title">{{ modelTitle }} #{{ index }}</div>
                    </button>
                </div>
                <div
                    :id="`_dm-transAccCollapse-${index}`"
                    class="accordion-collapse bg-transparent collapse"
                    :class="{'show': hasError[index]}"
                    :aria-labelledby="`_dm-transAccHeading-${index}`"
                    data-bs-parent="#_dm-transAccordion"
                >
                    <div class="accordion-body px-0">
                        <div class="d-inline-flex row w-full">
                            <slot v-if="items" :index="index - 1" :form="items"></slot>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
