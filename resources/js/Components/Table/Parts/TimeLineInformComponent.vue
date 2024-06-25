<script setup>
import useHelpers from "@/Components/composables/helpers.js";

const {getStringFromKeys} = useHelpers();

const props = defineProps({
    item: {
        type: [Array, Object, null],
        required: true,
    },
    titleParts: {
        type: Array,
        required: true,
    },
    currentTimeLineKey: {
        type: [String, Boolean],
        default: false,
    }
})

// watch(() => props.item, (newVal) => {
//     console.log(newVal);
// })

const setCircleColor = (part) => {
    if (props.currentTimeLineKey === part) {
        return 'blue';
    }

    if (props.item && props.item[part]) {
        return 'green';
    }

    return 'grey';
}

const getTitle = () => {
    return getStringFromKeys(props.titleParts, props.item);
}

const timeLineParts = [
    {
        title: 'Sale Order',
        value: 'sale_order_id'
    },
    {
        title: 'Proforma Invoice',
        value: 'proforma_invoice_id'
    },
    {
        title: 'Shipment',
        value: 'shipment_id'
    },
    {
        title: 'Purchase order',
        value: 'purchase_order_id'
    },
    {
        title: 'Commercial invoice',
        value: 'commercial_invoice_id'
    },
    {
        title: 'Certificates',
        value: 'certificates_exists'
    },
    {
        title: 'Payment',
        value: 'payment'
    },
]

const setTitleColor = (part) => {
    if (props.item && props.item[part] || props.currentTimeLineKey === part) {
        return 'black';
    }

    return 'grey';
}
</script>

<template>
    <div style="padding-top: 6px;padding-right: 15px;color: black" class="d-flex align-center justify-center">
        <b>{{ getTitle() }}</b>
    </div>
   <div>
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
   </div>
</template>

<style scoped>

</style>
