import {watch} from "vue";

export default function useWatchers() {

    const insuredInvoiceValueWatcher = (form) => {
        watch([
            () => form.invoice_value,
            () => form.gst,
        ], () => {
            form.insured_value = Math.ceil(form.invoice_value  + ((form.invoice_value * form.gst) / 100));
        });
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
                    total += elem.unit_price * elem.quantity;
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
                    total += elem.unit_price * elem.quantity;
                })
            }

            form.invoice_value = Math.ceil(total);
        }, {deep: true});
    }

    return {
        contractValueWatcher,
        totalWeightValueWatcher,
        insuredInvoiceValueWatcher,
        invoiceValueWatcher,
    }
}
