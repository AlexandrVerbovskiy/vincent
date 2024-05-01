import {ref} from "vue";

export default function useIcons() {
    let icons = ref({
        proformaInvoice: 'mdi mdi-receipt-text-arrow-right',
        commercialInvoice: 'mdi mdi-receipt-text-check',
        create: 'mdi mdi-plus-box-outline',
        update: 'mdi mdi-text-box-edit-outline',
    })

    return {
        icons,
    }
}
