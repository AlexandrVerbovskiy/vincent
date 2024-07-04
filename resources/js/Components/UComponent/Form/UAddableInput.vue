<script setup>
import {ref, watch} from "vue";
import pluralize from "pluralize";
import useModelValue from "@/Components/composables/modelValue.js";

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
if (items.value) {
    countItems.value = items._rawValue.length;
} else {
    items.value = [{...props.form}];
}
//

watch(items, () => {
    if (items.value && items.value.length) {
        countItems.value = items._rawValue.length;
    } else {
        items.value = [{...props.form}];
    }
})

const addItemToForm = () => {
    countItems.value++;
    items.value[countItems.value - 1] = {...props.form};
    hasError.value[countItems.value] = false;
};

const removeItem = (id) => {
    if (confirm('Are you sure you want to Delete')) {
        items.value.splice(id, 1);
        countItems.value--;
    }
};

const hasError = ref({
    0: false,
});

const itemAccordionTitle = ref([]);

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
                    :id="`_dm-transAccHeading-${index - 1}`"
                >
                    <button
                        class="accordion-button bg-transparent px-0"
                        :class="{'collapsed': !hasError[index - 1]}"
                        type="button"
                        data-bs-toggle="collapse"
                        :data-bs-target="`#_dm-transAccCollapse-${index - 1}`"
                        :aria-expanded="hasError[index - 1]"
                        :aria-controls="`_dm-transAccCollapse-${index - 1}`"
                        @click="hasError[index - 1] = false"
                    >
                        <div class="accordion-button-title">{{ modelTitle }} #{{ index }}</div>
                    </button>
                </div>
                <div
                    :id="`_dm-transAccCollapse-${index - 1}`"
                    class="accordion-collapse bg-transparent collapse"
                    :class="{'show': hasError[index - 1]}"
                    :aria-labelledby="`_dm-transAccHeading-${index - 1}`"
                    data-bs-parent="#_dm-transAccordion"
                >
                    <div class="accordion-body py-0 px-0 addable-body">
                        <div class="d-inline-flex row w-full p-3">
                            <slot
                                v-if="items"
                                :index="index - 1"
                                :form="items"
                            ></slot>

                            <div class="d-flex justify-end">
                                <button @click.prevent="removeItem(index - 1)" class="btn btn-danger">Remove</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
