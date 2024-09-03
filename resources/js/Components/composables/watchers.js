import {watch} from "vue";
import useSearch from "@/Components/composables/search.js";
const {searchById} = useSearch();

export default function useWatchers() {

    const insuredInvoiceValueWatcher = (form) => {
        watch([
            () => form.invoice_value,
            () => form.insured_percents,
        ], () => {
            form.insured_value = Number(
                Number(form.invoice_value)  + ((form.invoice_value * form.insured_percents) / 100)
            ).toFixed(3);
        },{immediate:false});
    };

    const totalWeightValueWatcher = (form) => {
        watch(() => form.products, () => {
            let total = 0;

            if (form.products) {
                let array = Object.values(form.products);

                array.forEach((elem) => {
                    total += Number(elem.quantity);
                })
            }

            form.total_weight = total;
        }, {deep: true});
    };

    const contractValueWatcher = (form) => {
        watch(() => form.products, () => {
            let total = 0;

            if (form.products) {
                let array = Object.values(form.products);

                array.forEach((elem) => {
                    total += Number(elem.unit_price * elem.quantity);
                })
            }

            form.contract_value = Math.ceil(total);
        }, {deep: true});
    };

    const invoiceValueWatcher = (form) => {
        watch(() => form.products, () => {
            let total = 0;

            if (form.products) {
                let array = Object.values(form.products);
                array.forEach((elem) => {
                    let subtotal = Number((elem.unit_price * elem.quantity).toFixed(3));
                    total += subtotal;
                })
            }

            form.invoice_value = total.toFixed(3);
        }, {deep: true});
    }

    const invoicePortsWatcher = (form,models) =>{
        watch([
            () => form.port_loading_id,
            () => form.final_destination_id,
        ], () => {
            if (models.value.ports){
                let loadPort = searchById(form.port_loading_id, models.value.ports);
                let destinationPort = searchById(form.final_destination_id, models.value.ports);

                form.origin_country_id = loadPort ? loadPort.country_id : null;
                form.destination_country_id = destinationPort ? destinationPort.country_id : null;
            }
        }, {immediate: false})
    }

    return {
        contractValueWatcher,
        totalWeightValueWatcher,
        insuredInvoiceValueWatcher,
        invoiceValueWatcher,
        invoicePortsWatcher,
    }
}
