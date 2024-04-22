import {ref} from "vue";

export default function useIcons() {
    let icons = ref({
        proformaInvoice: 'mdi mdi-receipt-text-arrow-right',
        commercialInvoice: 'mdi mdi-receipt-text-check',
    })

    return {
        icons,
    }
}
