<script setup>

const props = defineProps({
    item: {
        type: [Array, Object, null],
        required: true,
    },
    timeLineParts: {
        type: Array,
        required: true,
    }
})

const setCircleColor = (part) => {
    if (props.item && props.item[part]){
        return 'green';
    }

    return 'grey';
}

const setTitleColor = (part) => {
    if (props.item && props.item[part]){
        return 'black';
    }

    return 'grey';
}
</script>

<template>
    <v-timeline side="start" direction="horizontal">
        <v-timeline-item
            v-for="timeLinePart in timeLineParts"
            :dot-color="setCircleColor(timeLinePart.value)"
            class="custom-time-line"
        >
            <template v-slot:opposite>
                <div :style="{color: setTitleColor(timeLinePart.value)}">{{ timeLinePart.title }}</div>
            </template>
        </v-timeline-item>
    </v-timeline>
</template>

<style scoped>

</style>
