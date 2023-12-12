<script setup>
import {ref, watch} from "vue";
import debounce from "lodash.debounce";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: [Object, null],
    items: {
        type: Array,
        default: [],
    },
    limit: {
        type: Number,
        default: 30,
    },
    multiple: {
        type: Boolean,
        default: false,
    },
    apiRouteName: {
        type: String,
        required: true,
    },
    itemTitle: {
        type: String,
        default: 'name',
    },
    label: {
        type: String,
    },
    returnObject: {
        type: Boolean,
        default: true,
    },
    filterKeys: {
        type: Array,
    },
    error: {
        type: String
    }
})

const fetchData = async (params) => {
    try {
        const response = await axios.get(route(props.apiRouteName), {params});

        if (response.data.length) {
            for (const item of response.data) {
                let issetItem = items.value.find(obj => obj.id === item.id);

                if (!issetItem) {
                    items.value.push(item);
                }
            }

            form.offset += props.limit;
        }

        isSearching.value = false;
    } catch (error) {
        console.error('Error fetching data:', error);
    }
};

const items = ref(props.items);

const value = ref([]);

const form = {
    limit: props.limit,
    offset: props.limit,
    like: null,
};

const isSearching = ref(false);

const onInputSearch = debounce((event) => {
    isSearching.value = true;

    form.like = event.target.value;
    form.offset = 0;

    fetchData(form);
    resetAfterSearch();
}, 1000);

const onIntersect = debounce((entries, observer) => {
    if (entries && !isSearching.value) {
        fetchData(form);
    }
}, 1000);

const resetAfterSearch = () => {
    form.like = null;
    form.offset = props.limit;
    items.value = props.items;
};

watch(() => props.items, (newVal) => {
    items.value = newVal;
});

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
}, {immediate: true});

watch(value, () => {
    emits('update:modelValue', value.value);
})
</script>

<template>
    <v-autocomplete
        class="nifty-autocomplete"
        variant="outlined"
        clearable
        v-model="value"
        :filter-keys="filterKeys"
        :items="items"
        :item-title="itemTitle"
        :label="label"
        :multiple="multiple"
        :return-object="returnObject"

        :error-messages="error"
        @input.native="onInputSearch"
    >
        <template v-slot:selection="{ item }">
            {{ item.title.length > 40 ? item.title.trim().slice(0, 40) + '... ' : item.title }}
        </template>

        <template v-slot:append-item>
            <div v-if="!isSearching.value" v-intersect="onIntersect"/>
        </template>
    </v-autocomplete>
</template>

<style scoped>

</style>
