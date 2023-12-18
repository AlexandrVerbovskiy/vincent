<script setup>

</script>

<template>
    <div class="btn-group">
        <button
            type="button"
            style="height: 36px"
            class="btn btn-secondary create-input-btn"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >
            <i class="mdi mdi-plus"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end">
            <slot></slot>
        </ul>
    </div>
</template>

<style scoped>

</style>
