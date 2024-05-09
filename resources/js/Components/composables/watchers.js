import {watch} from "vue";

export default function useWatchers() {

    const insuredInvoiceValueWatcher = (form) => {
        watch([
            () => form.invoice_value,
            () => form.insured_percents,
        ], () => {
            form.insured_value = Math.ceil(Number(Number(form.invoice_value)  + ((form.invoice_value * form.insured_percents) / 100)));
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
                    total += Number(elem.unit_price * elem.quantity);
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
