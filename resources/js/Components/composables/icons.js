import {ref} from "vue";

export default function useIcons() {
    let icons = ref({
        shipment: 'mdi mdi-truck-cargo-container',
        saleOrder: 'mdi mdi-cash-plus',
        purchaseOrder: 'mdi mdi-cash-minus',
        proformaInvoice: 'mdi mdi-receipt-text-arrow-right',
        commercialInvoice: 'mdi mdi-receipt-text-check',
        create: 'mdi mdi-plus-box-outline',
        update: 'mdi mdi-text-box-edit-outline',
    })

    return {
        icons,
    }
}
