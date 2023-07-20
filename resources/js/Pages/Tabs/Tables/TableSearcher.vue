<script setup>
import {ref} from "vue";

const { onUpdateSearchValue } = defineProps(['onUpdateSearchValue']);

const searchValue = ref('');

const updateSearchValue = (event) => {
    searchValue.value = event.target.value;
    onUpdateSearchValue(searchValue.value); // Вызываем функцию переданную через пропс
};

</script>

<template>
    <div class="table-searcher">
        <div class="form-group">
            <input
                style="width: 250px; margin-left: 24px;"
                type="text"
                @input="updateSearchValue"
                v-model="searchValue"
                placeholder="Search in table..."
                class="form-control"
                autocomplete="off"
            >
        </div>
    </div>
</template>

<style scoped>

</style>
