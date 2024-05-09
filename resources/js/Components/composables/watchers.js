import {watch} from "vue";

export default function useWatchers() {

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

    return {
        contractValueWatcher,
        totalWeightValueWatcher
    }
}
